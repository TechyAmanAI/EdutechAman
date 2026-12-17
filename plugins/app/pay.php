<?php
/* Razorpay: create the order, check the signature, and ask Razorpay itself whether the money arrived. */
declare(strict_types=1);
if (!defined('STORE')) exit;

function rzp(string $method, string $path, ?array $body = null): array {
    return http_json($method, (getenv('STORE_RZP_BASE') ?: 'https://api.razorpay.com') . '/v1/' . $path, $body, [], setting('rzp_key') . ':' . setting('rzp_secret'));
}
function rzp_create(array $o): string {
    [$c, $r] = rzp('POST', 'orders', ['amount' => (int)$o['amount'], 'currency' => 'INR', 'receipt' => 'store-' . $o['id'], 'notes' => ['product' => $o['product'], 'plan' => $o['plan_label']]]);
    if ($c !== 200 || empty($r['id'])) throw new RuntimeException('Razorpay: ' . rzp_reason($c, $r), $c);
    q('UPDATE orders SET rzp_order=? WHERE id=?', [$r['id'], $o['id']]);
    return $r['id'];
}
/** Razorpay's own words, or why it could not be reached. Never holds a key. */
function rzp_reason(int $c, array $r): string {
    if ($c === 0) return 'could not connect (' . ($GLOBALS['http_error'] ?? '') . ')';
    return ($r['error']['description'] ?? 'no description') . " (HTTP $c)";
}
/** Settings, "Test Razorpay keys": asks Razorpay for one order, which needs a working key pair. */
function rzp_check(): string {
    if (!pay_ready()) return 'Add the key ID and key secret first.';
    [$c, $r] = rzp('GET', 'orders?count=1');
    $mode = pay_test() ? 'test' : 'live';
    if ($c === 200) return "Razorpay accepted your $mode keys.";
    if ($c === 401) return "Razorpay refused these $mode keys. The key ID and key secret must be a pair from the same mode (Test or Live) in the Razorpay dashboard.";
    return 'Razorpay check failed: ' . rzp_reason($c, $r);
}
/** True only when Razorpay confirms this payment is for this order, for the full amount, and captured. */
function rzp_confirm(array $o, string $payment): bool {
    if (!preg_match('/^pay_\w+$/', $payment)) return false;
    [$c, $p] = rzp('GET', "payments/$payment");
    if ($c !== 200 || ($p['order_id'] ?? '') !== $o['rzp_order'] || (int)($p['amount'] ?? 0) !== (int)$o['amount'] || ($p['currency'] ?? '') !== 'INR') return false;
    if (($p['status'] ?? '') === 'authorized') [, $p] = rzp('POST', "payments/$payment/capture", ['amount' => (int)$o['amount'], 'currency' => 'INR']);
    return ($p['status'] ?? '') === 'captured';
}
/** Look for a payment on an order the browser never came back for. */
function reconcile(array $o): void {
    if (!$o['rzp_order']) return;
    [$c, $r] = rzp('GET', "orders/{$o['rzp_order']}/payments");
    if ($c !== 200) return;
    foreach ($r['items'] ?? [] as $p)
        if (in_array($p['status'] ?? '', ['captured', 'authorized'], true) && rzp_confirm($o, (string)$p['id'])) { settle((int)$o['id'], $p['id']); return; }
}

/* ---------- calls made by the pages ---------- */
function api_order(): never {
    if (!same_origin()) json_out(['error' => 'Reload the page and try again.'], 403);
    if (too_many('order', 20, 3600)) json_out(['error' => 'Too many tries. Please wait a few minutes.'], 429);
    $plan = row('SELECT * FROM plans WHERE id=? AND active=1', [(int)post('plan')]);
    $p = $plan ? product($plan['product']) : null;
    if (!$p || !can_buy($p)) json_out(['error' => 'This plan is not on sale right now.'], 409);
    $email = norm_email(post('email', 254));
    if (!ok_email($email)) json_out(['error' => 'Enter a valid email address. Your licence is tied to it.', 'field' => 'email'], 422);
    $code = post('coupon', 40); $c = coupon($code, $p['slug']);
    if ($code !== '' && !$c) json_out(['error' => 'That code does not work for this product.', 'field' => 'coupon'], 422);
    $o = new_order($p, $plan, $email, post('name', 80), discounted((int)$plan['price'], $c), (int)$plan['days'], 'created', $c ? $c['code'] : '');
    try { $id = rzp_create($o); }
    catch (Throwable $x) {
        q("UPDATE orders SET status='failed', fulfil_error=? WHERE id=?", [$x->getMessage(), $o['id']]);
        if ($x->getCode() === 401) json_out(['error' => is_admin() ? 'Razorpay refused your keys. Check the key ID and key secret in Settings.' : 'Payments are not working right now. You have not been charged. Please contact us.'], 401);
        json_out(['error' => 'The payment service did not answer. You have not been charged. Please try again.' . (is_admin() ? ' For you, the owner: ' . $x->getMessage() : '')], 500);
    }
    json_out(['key' => setting('rzp_key'), 'order_id' => $id, 'amount' => (int)$o['amount'], 'currency' => 'INR', 'name' => $p['name'], 'description' => $plan['label'] . ' plan', 'email' => $email, 'buyer' => $o['name']]);
}
function api_coupon(): never {
    if (!same_origin() || too_many('coupon', 20, 3600)) json_out(['error' => 'Too many tries. Please wait a few minutes.'], 429);
    $plan = row('SELECT * FROM plans WHERE id=? AND active=1', [(int)post('plan')]);
    $c = $plan ? coupon(post('coupon', 40), $plan['product']) : null;
    if (!$c) json_out(['error' => 'That code does not work for this product.'], 422);
    $n = discounted((int)$plan['price'], $c);
    json_out(['code' => $c['code'], 'percent' => (int)$c['percent'], 'total' => inr($n), 'off' => inr((int)$plan['price'] - $n)]);
}
function api_verify(): never {
    $oid = post('razorpay_order_id', 60); $pid = post('razorpay_payment_id', 60);
    if (setting('rzp_secret') === '' || !hash_equals(hash_hmac('sha256', "$oid|$pid", setting('rzp_secret')), post('razorpay_signature', 200)))
        json_out(['error' => 'We could not confirm this payment. If money left your account, contact us with your payment ID.'], 400);
    $o = row('SELECT * FROM orders WHERE rzp_order=?', [$oid]);
    if (!$o) json_out(['error' => 'We could not find this order. Contact us with your payment ID.'], 404);
    if ($o['status'] === 'created' && rzp_confirm($o, $pid)) $o = settle((int)$o['id'], $pid);
    json_out(['url' => url('order/' . $o['token'])]); // when Razorpay is slow to confirm, the order page keeps checking
}
function api_webhook(): never {
    $raw = file_get_contents('php://input') ?: '';
    if (setting('rzp_webhook') === '' || !hash_equals(hash_hmac('sha256', $raw, setting('rzp_webhook')), $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '')) json_out(['error' => 'bad signature'], 400);
    $ev = json_decode($raw, true) ?: [];
    $pay = $ev['payload']['payment']['entity'] ?? [];
    $o = !empty($pay['order_id']) ? row('SELECT * FROM orders WHERE rzp_order=?', [$pay['order_id']]) : null;
    $type = $ev['event'] ?? '';
    if ($o && in_array($type, ['payment.captured', 'payment.authorized', 'order.paid'], true) && $o['status'] === 'created') {
        if (!rzp_confirm($o, (string)$pay['id'])) json_out(['error' => 'not confirmed yet'], 503); // Razorpay sends it again
        settle((int)$o['id'], $pay['id']);
    }
    if ($o && $type === 'refund.processed' && (int)($pay['amount_refunded'] ?? 0) >= (int)$o['amount']) refund_order($o);
    json_out(['ok' => true]);
}
function api_trial(): never {
    if (!same_origin()) json_out(['error' => 'Reload the page and try again.'], 403);
    if (post('website') !== '') json_out(['url' => url()]); // a bot filled in the hidden field
    if (too_many('trial', 6, 3600)) json_out(['error' => 'Too many tries. Please wait a few minutes.'], 429);
    $p = product(post('product', 60)); $email = norm_email(post('email', 254));
    if (!$p || !can_try($p)) json_out(['error' => 'The trial is not open right now.'], 409);
    if (!ok_email($email)) json_out(['error' => 'Enter a valid email address.', 'field' => 'email'], 422);
    $o = start_trial($p, $email, post('name', 80));
    if (!$o) json_out(['error' => 'This email has already had its free trial. Find your download under My purchases, or pick a plan.'], 409);
    json_out(['url' => url('order/' . $o['token'])]);
}
function api_notify(): never {
    if (!same_origin() || too_many('notify', 10, 3600)) json_out(['error' => 'Please try again in a few minutes.'], 429);
    $email = norm_email(post('email', 254)); $slug = post('product', 60);
    if (post('website') !== '') json_out(['ok' => true]);
    if (!ok_email($email)) json_out(['error' => 'Enter a valid email address.', 'field' => 'email'], 422);
    if ($slug !== 'new-tools' && !product($slug)) json_out(['error' => 'Unknown product.'], 404);
    q('INSERT OR IGNORE INTO leads(email,product,created) VALUES(?,?,?)', [$email, $slug, time()]);
    json_out(['ok' => true]);
}
