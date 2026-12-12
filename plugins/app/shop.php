<?php
/* Products, orders, licences, delivery and the regular housekeeping. */
declare(strict_types=1);
if (!defined('STORE')) exit;

/* ---------- products ---------- */
function product(string $slug, bool $hidden = false): ?array {
    $p = row('SELECT * FROM products WHERE slug=?', [$slug]);
    if (!$p || (!$hidden && $p['status'] === 'hidden')) return null;
    return full_product($p);
}
function products(bool $all = false): array {
    return array_map('full_product', rows('SELECT * FROM products' . ($all ? '' : " WHERE status<>'hidden'") . ' ORDER BY sort, created'));
}
function full_product(array $p): array {
    $p['d'] = json_decode($p['data'], true) ?: [];
    $p['plans'] = rows('SELECT * FROM plans WHERE product=? AND active=1 ORDER BY featured DESC, sort, id', [$p['slug']]);
    $p['files'] = rows('SELECT * FROM files WHERE product=? AND active=1 ORDER BY id DESC', [$p['slug']]);
    return $p;
}
function pay_ready(): bool { return setting('rzp_key') !== '' && setting('rzp_secret') !== ''; }
function pay_test(): bool { return str_starts_with(setting('rzp_key'), 'rzp_test_'); }
function driver_ready(string $d): bool {
    return match ($d) {
        'capsyfx' => setting('capsyfx_server') !== '' && setting('capsyfx_secret') !== '',
        'fable' => setting('fable_server') !== '' && setting('fable_secret') !== '',
        default => true,
    };
}
/** Money is only taken when the product can really be delivered: it has a file to download and its licence server is connected. */
function deliverable(array $p): bool { return $p['status'] === 'live' && $p['files'] && driver_ready($p['driver']); }
/** In Razorpay test mode only the signed-in owner can check out, so nobody gets a real licence with a test card. */
function can_buy(array $p): bool { return deliverable($p) && $p['plans'] && pay_ready() && (!pay_test() || is_admin()); }
function can_try(array $p): bool { return (int)$p['trial_days'] > 0 && deliverable($p); }
function term(int $days): string {
    return match (true) {
        $days === 0 => 'lifetime', $days === 30 => 'month', $days === 365 => 'year',
        default => "$days days",
    };
}

function coupon(string $code, string $product): ?array {
    if ($code === '') return null;
    $c = row('SELECT * FROM coupons WHERE code=? AND active=1', [strtoupper($code)]);
    if (!$c || ($c['product'] !== '' && $c['product'] !== $product) || ($c['expires'] && $c['expires'] < time()) || ($c['max_uses'] && $c['uses'] >= $c['max_uses'])) return null;
    return $c;
}
/** Razorpay's smallest payment is ₹1. */
function discounted(int $price, ?array $c): int { return $c ? max(100, (int)round($price * (100 - min(99, max(1, (int)$c['percent']))) / 100)) : $price; }

/* ---------- orders ---------- */
function new_order(array $p, ?array $plan, string $email, string $name, int $amount, int $days, string $status, string $coupon = ''): array {
    $t = token();
    q('INSERT INTO orders(token,product,plan,plan_label,days,email,name,amount,list_price,coupon,status,test,created) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)',
        [$t, $p['slug'], $plan['id'] ?? null, $plan['label'] ?? "$days-day trial", $days, $email, $name, $amount, $plan['price'] ?? 0, $coupon, $status, $status === 'created' && pay_test() ? 1 : 0, time()]);
    return row('SELECT * FROM orders WHERE token=?', [$t]);
}
/** Mark an order paid exactly once, give its time to the buyer's licence, then deliver. Safe to call again for the same payment. */
function settle(int $id, string $payment): array {
    $first = locked(function () use ($id, $payment) {
        $o = row('SELECT * FROM orders WHERE id=?', [$id]);
        if (!$o || $o['status'] !== 'created') return false;
        $lic = grant($o, false);
        q("UPDATE orders SET status='paid', rzp_payment=?, paid=?, licence=?, fulfil='pending' WHERE id=?", [$payment, time(), $lic, $id]);
        if ($o['coupon'] !== '') q('UPDATE coupons SET uses=uses+1 WHERE code=?', [$o['coupon']]);
        return true;
    });
    $o = row('SELECT * FROM orders WHERE id=?', [$id]);
    if ($first) {
        deliver_order($o);
        $o = row('SELECT * FROM orders WHERE id=?', [$id]);
        owner_sale_mail($o);
    }
    return $o;
}
/** Add the order's days to the buyer's licence for this product, or make one. Time already paid for is kept. Returns the licence id. */
function grant(array $o, bool $trial): int {
    $now = time();
    $l = row("SELECT * FROM licences WHERE product=? AND email=? AND status<>'revoked' ORDER BY id DESC LIMIT 1", [$o['product'], $o['email']]);
    $live = $l && $l['status'] === 'active';
    $until = $o['days'] ? max($now, $live ? (int)$l['expires'] : 0) + $o['days'] * DAY : null;
    if ($live && $l['expires'] === null) $until = null; // already a lifetime licence
    if ($l) {
        q("UPDATE licences SET status='active', trial=?, expires=?, reminded=0, name=CASE WHEN ?<>'' THEN ? ELSE name END WHERE id=?", [$trial ? 1 : 0, $until, $o['name'], $o['name'], $l['id']]);
        return (int)$l['id'];
    }
    q('INSERT INTO licences(ref,product,email,name,trial,created,expires) VALUES(?,?,?,?,?,?,?)', ['store-' . token(8), $o['product'], $o['email'], $o['name'], $trial ? 1 : 0, $now, $until]);
    return (int)db()->lastInsertId();
}

/* ---------- licence servers ---------- */
function bearer(string $k): array { return ['Authorization: Bearer ' . setting($k)]; }
function random_key(): string {
    $a = '23456789ABCDEFGHJKMNPQRSTVWXYZ'; $s = '';
    for ($i = 0; $i < 20; $i++) $s .= ($i && $i % 5 === 0 ? '-' : '') . $a[random_int(0, strlen($a) - 1)];
    return $s;
}
/** Switch the licence on at the product's own server. Returns the key ('' when the product has none). Throws when it did not work. */
function driver_on(array $l, array $o, string $driver): string {
    if ($driver === 'capsyfx') {
        $base = rtrim(setting('capsyfx_server'), '/');
        [$c, $r] = http_json('POST', "$base/v1/issue", ['email' => $l['email'], 'order_id' => $l['ref'], 'name' => $l['name']], bearer('capsyfx_secret'));
        if ($c !== 200 || empty($r['key'])) throw new RuntimeException('CapsyFX licence server: ' . ($r['message'] ?? "no answer ($c)"));
        if (($r['status'] ?? 'active') !== 'active') { // it lapsed earlier and has been renewed
            [$c2, $r2] = http_json('POST', "$base/v1/admin/restore", ['order_id' => $l['ref']], bearer('capsyfx_secret'));
            if ($c2 !== 200 || empty($r2['licences'])) throw new RuntimeException('CapsyFX licence server could not switch the licence back on.');
        }
        return $r['key'];
    }
    if ($driver === 'fable') {
        [$c, $r] = http_json('POST', rtrim(setting('fable_server'), '/') . '/store/grant', [
            'email' => $l['email'], 'name' => $l['name'], 'plan' => 'creator',
            'until' => $l['expires'] ? $l['expires'] * 1000 : null,
            'order_id' => $l['ref'] . '-' . $o['id'],
            'credits' => $l['trial'] ? (int)setting('fable_trial_minutes') : null,
        ], bearer('fable_secret'));
        if ($c !== 200 || empty($r['ok'])) throw new RuntimeException('Fable account server: ' . ($r['error'] ?? "no answer ($c)"));
        return '';
    }
    return $driver === 'key' ? ($l['key'] ?: random_key()) : '';
}
function driver_off(array $l): void {
    $d = (string)val('SELECT driver FROM products WHERE slug=?', [$l['product']]);
    if ($d === 'capsyfx') {
        [$c] = http_json('POST', rtrim(setting('capsyfx_server'), '/') . '/v1/admin/revoke', ['order_id' => $l['ref']], bearer('capsyfx_secret'));
        if ($c !== 200) throw new RuntimeException("CapsyFX licence server did not answer ($c)");
    }
    if ($d === 'fable') {
        [$c] = http_json('POST', rtrim(setting('fable_server'), '/') . '/store/grant', ['email' => $l['email'], 'plan' => 'free', 'order_id' => $l['ref'] . '-off-' . (int)$l['expires']], bearer('fable_secret'));
        if ($c !== 200) throw new RuntimeException("Fable account server did not answer ($c)");
    }
}
/** Switch the licence on and send the receipt. When it fails the order stays "pending" and cron() tries again. */
function deliver_order(array $o): bool {
    $p = product($o['product'], true);
    $l = row('SELECT * FROM licences WHERE id=?', [$o['licence']]);
    if (!$p || !$l) return false;
    try {
        $key = driver_on($l, $o, $p['driver']);
    } catch (Throwable $x) {
        q("UPDATE orders SET fulfil='pending', fulfil_error=?, tries=tries+1 WHERE id=?", [mb_substr($x->getMessage(), 0, 300), $o['id']]);
        if ((int)$o['tries'] === 0) {
            notify_owner('An order is waiting: ' . $p['name'], ["The licence for {$o['email']} could not be switched on. The store keeps trying, and the buyer has been told.", 'Reason: ' . $x->getMessage(), ['text' => 'Open orders', 'url' => abs_url('admin/orders')]]);
            send_mail($o['email'], "We got your {$p['name']} order", 'We got your order', ["Your {$p['name']} licence is taking longer than usual to switch on. We keep trying, and will email you as soon as it is ready.", ['text' => 'See your order', 'url' => abs_url('order/' . $o['token'])]]);
        }
        return false;
    }
    q('UPDATE licences SET key=? WHERE id=?', [$key, $l['id']]);
    $l['key'] = $key;
    q("UPDATE orders SET fulfil='done', fulfil_error='', tries=tries+1 WHERE id=?", [$o['id']]);
    if (q('UPDATE orders SET mailed=1 WHERE id=? AND mailed=0', [$o['id']])->rowCount()) order_mail(row('SELECT * FROM orders WHERE id=?', [$o['id']]), $p, $l);
    return true;
}
function order_mail(array $o, array $p, array $l): void {
    $trial = $o['status'] === 'trial';
    $b = [$trial
        ? "Your {$o['days']}-day free trial of {$p['name']} has started. It ends on " . when((int)$l['expires']) . ', and nothing is charged.'
        : "Thanks for buying {$p['name']}. " . ($l['expires'] ? 'Your licence runs until ' . when((int)$l['expires']) . '.' : 'Your licence does not expire.')];
    if ($l['key'] !== '') { $b[] = ['label' => 'Sign in with this email', 'key' => $l['email']]; $b[] = ['label' => 'Licence key', 'key' => $l['key']]; }
    $b[] = ['text' => 'Download ' . $p['name'], 'url' => abs_url('order/' . $o['token'])];
    if (!empty($p['d']['steps'])) $b[] = ['list' => $p['d']['steps']];
    if (!$trial) $b[] = 'Paid: ' . inr((int)$o['amount']) . "\nPlan: " . $o['plan_label'] . "\nPayment ID: " . $o['rzp_payment'];
    send_mail($o['email'], $trial ? "Your {$p['name']} trial has started" : "Your {$p['name']} licence and download", $trial ? 'Your trial has started' : 'You are all set', $b);
}
function owner_sale_mail(array $o): void {
    notify_owner('New sale: ' . inr((int)$o['amount']) . ' for ' . $o['product'], [
        $o['email'] . ($o['name'] ? " ({$o['name']})" : '') . "\nPlan: {$o['plan_label']}" . ($o['coupon'] ? "\nCoupon: {$o['coupon']}" : ''),
        ['text' => 'Open orders', 'url' => abs_url('admin/orders')]]);
}

/** A refund takes back the time this order added. When nothing is left, the licence is switched off. */
function refund_order(array $o): void {
    $l = locked(function () use ($o) {
        if (!q("UPDATE orders SET status='refunded' WHERE id=? AND status='paid'", [$o['id']])->rowCount()) return null;
        $l = row('SELECT * FROM licences WHERE id=?', [$o['licence']]);
        if (!$l) return null;
        $until = $o['days'] && $l['expires'] ? $l['expires'] - $o['days'] * DAY : 0;
        if ($until > time() + 3600) { q('UPDATE licences SET expires=? WHERE id=?', [$until, $l['id']]); return null; }
        q("UPDATE licences SET status='revoked', expires=? WHERE id=?", [time(), $l['id']]);
        return $l;
    });
    if (!$l) return;
    try { driver_off($l); }
    catch (Throwable $x) {
        q('UPDATE orders SET fulfil_error=? WHERE id=?', ['Switch this licence off by hand: ' . $x->getMessage(), $o['id']]);
        notify_owner('Switch off a refunded licence by hand', [$l['email'] . ' · ' . $l['product'], $x->getMessage()]);
    }
}

/** Returns null when this person already had a trial or a licence. */
function start_trial(array $p, string $email, string $name): ?array {
    $o = locked(function () use ($p, $email, $name) {
        if (val('SELECT 1 FROM trials WHERE product=? AND person=?', [$p['slug'], person($email)])) return null;
        if (val('SELECT 1 FROM licences WHERE product=? AND email=?', [$p['slug'], $email])) return null;
        q('INSERT INTO trials(product,person,created) VALUES(?,?,?)', [$p['slug'], person($email), time()]);
        $o = new_order($p, null, $email, $name, 0, (int)$p['trial_days'], 'trial');
        q("UPDATE orders SET licence=?, fulfil='pending' WHERE id=?", [grant($o, true), $o['id']]);
        return row('SELECT * FROM orders WHERE id=?', [$o['id']]);
    });
    if ($o) deliver_order($o);
    return $o;
}

/* ---------- housekeeping: at most every 10 minutes, after a page has been sent ---------- */
function cron(): void {
    $t = time();
    if ($t - (int)setting('last_cron') < 600) return;
    set_setting('last_cron', (string)$t);
    foreach (rows("SELECT * FROM orders WHERE fulfil='pending' AND status IN('paid','trial') AND tries<500 ORDER BY id LIMIT 10") as $o) deliver_order($o);
    // payments whose browser closed before it could tell us (a backup for the webhook)
    if (pay_ready()) foreach (rows("SELECT * FROM orders WHERE status='created' AND rzp_order IS NOT NULL AND created BETWEEN ? AND ? ORDER BY id DESC LIMIT 10", [$t - 2 * DAY, $t - 600]) as $o) reconcile($o);
    // licences that ran out, with one day of grace
    foreach (rows("SELECT * FROM licences WHERE status='active' AND expires IS NOT NULL AND expires<? LIMIT 20", [$t - DAY]) as $l) {
        $p = product($l['product'], true);
        if (!$p) continue;
        try { driver_off($l); } catch (Throwable $x) { continue; } // tried again next time
        q("UPDATE licences SET status='expired' WHERE id=?", [$l['id']]);
        $w = $l['trial'] ? 'trial' : 'plan';
        send_mail($l['email'], "Your {$p['name']} $w has ended", "Your $w has ended", ['Your projects and files stay on your computer. To carry on, pick a plan and use the same email.', ['text' => 'See plans', 'url' => abs_url($l['product'] . '#pricing')]]);
    }
    foreach (rows("SELECT * FROM licences WHERE status='active' AND reminded=0 AND expires>? AND expires<?+(CASE WHEN trial=1 THEN 2 ELSE 5 END)*86400 LIMIT 20", [$t, $t]) as $l) {
        $p = product($l['product'], true);
        if (!$p) continue;
        q('UPDATE licences SET reminded=1 WHERE id=?', [$l['id']]);
        $d = when((int)$l['expires']); $w = $l['trial'] ? 'trial' : 'plan';
        send_mail($l['email'], "Your {$p['name']} $w ends on $d", "Your $w ends on $d", ['We never charge you automatically. To carry on without a break, pick a plan before then. New time is added to what you have left.', ['text' => 'See plans', 'url' => abs_url($l['product'] . '#pricing')]]);
    }
    q('DELETE FROM links WHERE expires<?', [$t]);
    q('DELETE FROM hits WHERE since<?', [$t - 2 * DAY]);
    q("DELETE FROM orders WHERE status IN('created','failed') AND created<?", [$t - 60 * DAY]);
    q('DELETE FROM mails WHERE at<?', [$t - 90 * DAY]);
    foreach (glob(DATA . '/tmp/*') ?: [] as $f) if (filemtime($f) < $t - DAY) @unlink($f);
}

/* ---------- downloads ---------- */
/** Sends a product file. Supports resuming, because some files are large. */
function send_file(array $f): never {
    $path = DATA . '/files/' . basename($f['stored']);
    if (!is_file($path)) { http_response_code(404); exit('This file is missing. Please contact support.'); }
    $size = filesize($path); $from = 0; $to = $size - 1;
    if (session_status() === PHP_SESSION_ACTIVE) session_write_close();
    while (ob_get_level()) ob_end_clean();
    if (preg_match('/^bytes=(\d*)-(\d*)$/', $_SERVER['HTTP_RANGE'] ?? '', $m) && ($m[1] !== '' || $m[2] !== '')) {
        if ($m[1] === '') $from = max(0, $size - (int)$m[2]);
        else { $from = (int)$m[1]; if ($m[2] !== '') $to = min($to, (int)$m[2]); }
        if ($from > $to) { http_response_code(416); header("Content-Range: bytes */$size"); exit; }
        http_response_code(206);
        header("Content-Range: bytes $from-$to/$size");
    }
    header('Content-Type: application/octet-stream');
    header('Accept-Ranges: bytes');
    header('Content-Length: ' . ($to - $from + 1));
    header('Cache-Control: no-store, private');
    header('Content-Disposition: attachment; filename="' . preg_replace('/[^\w.\- ]/', '_', $f['filename']) . '"');
    if ($_SERVER['REQUEST_METHOD'] === 'HEAD') exit;
    @set_time_limit(0);
    $h = fopen($path, 'rb'); fseek($h, $from); $left = $to - $from + 1;
    while ($left > 0 && !feof($h) && !connection_aborted()) { $b = fread($h, (int)min(1 << 20, $left)); echo $b; $left -= strlen($b); flush(); }
    exit;
}
