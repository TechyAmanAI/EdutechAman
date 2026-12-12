<?php
/* Which address shows which page, and the layout they share. */
declare(strict_types=1);
if (!defined('STORE')) exit;

function shop_route(string $path, array $seg, bool $post): void {
    if ($path === '') { view('home', ['title' => 'Plugins and apps for video editors', 'desc' => 'CapsyFX puts animated captions and silence cuts inside After Effects and Premiere Pro. Fable Clips turns long videos into shorts. Made by motion designer Aman Khan.']); return; }
    if ($path === 'sitemap.xml') { sitemap(); return; }
    if ($seg[0] === 'checkout' && isset($seg[1])) {
        $plan = row('SELECT * FROM plans WHERE id=? AND active=1', [(int)$seg[1]]);
        $p = $plan ? product($plan['product']) : null;
        if ($p) { private_page(); view('checkout', ['title' => "Buy {$p['name']}", 'p' => $p, 'plan' => $plan, 'bare' => true]); return; }
    }
    if ($seg[0] === 'order' && isset($seg[1])) {
        $o = row("SELECT * FROM orders WHERE token=?", [$seg[1]]);
        if ($o) {
            private_page();
            if (!too_many('orderpage', 60, 600)) { // a slow payment or licence server: look again now
                if ($o['status'] === 'created' && $o['rzp_order']) reconcile($o);
                elseif ($o['fulfil'] === 'pending' && in_array($o['status'], ['paid', 'trial'], true)) deliver_order($o);
            }
            $o = row('SELECT * FROM orders WHERE id=?', [$o['id']]);
            view('order', ['title' => 'Your order', 'o' => $o, 'p' => product($o['product'], true), 'l' => row('SELECT * FROM licences WHERE id=?', [$o['licence']])]);
            return;
        }
    }
    if ($seg[0] === 'download' && isset($seg[2])) {
        $o = row("SELECT * FROM orders WHERE token=? AND status IN('paid','trial')", [$seg[1]]);
        $f = $o ? row('SELECT * FROM files WHERE id=? AND product=? AND active=1', [(int)$seg[2], $o['product']]) : null;
        $l = $o ? row('SELECT * FROM licences WHERE id=?', [$o['licence']]) : null;
        if ($f && $l && $l['status'] === 'active') send_file($f);
        if ($o) go('order/' . $o['token']);
    }
    if ($seg[0] === 'media' && isset($seg[1])) { media($seg[1]); return; }
    if ($seg[0] === 'account') { account_route($seg[1] ?? '', $seg[2] ?? '', $post); return; }
    if (in_array($path, ['terms', 'privacy', 'refunds', 'contact'], true)) {
        $t = ['terms' => 'Terms', 'privacy' => 'Privacy', 'refunds' => 'Refunds and delivery', 'contact' => 'Contact'][$path];
        view('legal', ['title' => $t, 'which' => $path]); return;
    }
    if (count($seg) === 1 && ($p = product($seg[0]))) {
        $v = in_array($p['d']['view'] ?? '', ['capsyfx', 'fable'], true) ? $p['d']['view'] : 'product';
        view($v, ['title' => $p['name'], 'desc' => $p['d']['tagline'] ?? '', 'p' => $p, 'world' => $p['d']['view'] ?? 'plain']); return;
    }
    http_response_code(404);
    view('missing', ['title' => 'Page not found']);
}

function account_route(string $act, string $tok, bool $post): void {
    private_page();
    if ($act === 'out' && $post) { check_csrf(); unset($_SESSION['email']); go('account'); }
    if ($act === 'in' && $tok !== '') {
        $l = row('SELECT * FROM links WHERE hash=? AND expires>?', [hash('sha256', $tok), time()]);
        if (!$l) { view('account', ['title' => 'My purchases', 'email' => '', 'msg' => 'That link has expired. Ask for a new one below.']); return; }
        start_session(); session_regenerate_id(true); $_SESSION['email'] = $l['email'];
        go('account');
    }
    $msg = '';
    if ($post && $act === '') {
        $email = norm_email(post('email', 254));
        if (!same_origin() || !ok_email($email)) $msg = 'Enter the email address you used to buy.';
        elseif (too_many('link', 6, 3600)) $msg = 'Too many tries. Please wait an hour, or write to us.';
        else {
            if (val("SELECT 1 FROM orders WHERE email=? AND status IN('paid','trial')", [$email])) {
                $t = token(24);
                q('INSERT INTO links(hash,email,expires) VALUES(?,?,?)', [hash('sha256', $t), $email, time() + 3600]);
                send_mail($email, 'Your sign-in link', 'Open your purchases', ['This link works for one hour.', ['text' => 'See my purchases', 'url' => abs_url("account/in/$t")], 'If you did not ask for it, you can ignore this email.']);
            }
            view('account', ['title' => 'My purchases', 'email' => '', 'sent' => $email]); return;
        }
    }
    view('account', ['title' => 'My purchases', 'email' => account_email(), 'msg' => $msg]);
}

/** Pictures uploaded in the admin for new products. */
function media(string $name): void {
    $f = DATA . '/media/' . basename($name);
    $type = ['webp' => 'image/webp', 'png' => 'image/png', 'jpg' => 'image/jpeg'][pathinfo($f, PATHINFO_EXTENSION)] ?? null;
    if (!$type || !is_file($f)) { http_response_code(404); return; }
    header("Content-Type: $type"); header('Cache-Control: public, max-age=2592000'); header('Content-Length: ' . filesize($f));
    readfile($f);
}
function sitemap(): void {
    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach (array_merge([''], array_column(products(), 'slug'), ['terms', 'privacy', 'refunds', 'contact']) as $u) echo '<url><loc>' . e(abs_url($u)) . '</loc></url>';
    echo '</urlset>';
}

function view(string $name, array $v = []): void {
    extract($v, EXTR_SKIP);
    ob_start(); require __DIR__ . "/views/$name.php"; $body = ob_get_clean();
    ob_start(); require __DIR__ . '/views/layout.php'; ob_end_flush(); // built in full first: the header may still need the session
}
function icon(string $n): string {
    $d = [
        'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>', 'check' => '<path d="M5 12.5l4.5 4.5L19 7.5"/>', 'down' => '<path d="M12 4v11M7 10.5l5 5 5-5M5 20h14"/>',
        'copy' => '<rect x="9" y="9" width="11" height="11" rx="2.5"/><path d="M15 9V6.5A2.5 2.5 0 0012.500 4h-6A2.500 2.500 0 004 6.500v6A2.500 2.500 0 006.500 15H9"/>',
        'wave' => '<path d="M3 12h2M7 8v8M11 5v14M15 9v6M19 11v2"/>', 'play' => '<path d="M8 5.500v13l11-6.500z" fill="currentColor" stroke="none"/>',
    ][$n];
    return '<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
}
/** The small square mark of a product. */
function mark(array $p): string {
    if (($p['d']['view'] ?? '') === 'capsyfx') return '<span class="mark mk-capsy">' . icon('wave') . '</span>';
    if (($p['d']['view'] ?? '') === 'fable') return '<img class="mark" src="' . e(asset('img/fable.svg')) . '" alt="" width="44" height="44">';
    return '<span class="mark" style="background:' . e($p['d']['accent'] ?? '#2b3bff') . '">' . e(mb_strtoupper(mb_substr($p['name'], 0, 1))) . '</span>';
}
function price_line(array $p): string {
    if (!$p['plans']) return '';
    $b = $p['plans'][0];
    foreach ($p['plans'] as $x) if ($x['days'] === 30 || $x['days'] === '30') $b = $x;
    return inr((int)$b['price']) . ((int)$b['days'] === 0 ? ', once' : ((int)$b['days'] === 30 ? ' a month' : ((int)$b['days'] === 365 ? ' a year' : ' for ' . term((int)$b['days']))));
}
/** A one-field email form: the free trial, or "tell me when it is ready". */
function email_form(string $kind, string $product, string $button, string $done = ''): string {
    static $n = 0; $id = 'em' . ++$n;
    return '<form class="mailform" data-mail="' . e($kind) . '" data-done="' . e($done) . '" novalidate><input type="hidden" name="product" value="' . e($product) . '"><input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">'
        . '<label class="sr" for="' . $id . '">Email address</label><input id="' . $id . '" type="email" name="email" placeholder="you@email.com" autocomplete="email" required><button class="btn" type="submit">' . e($button) . '</button><p class="formmsg" role="status"></p></form>';
}
/** The plans of a product with a buy button, or an email form while it cannot be sold yet. */
function plans_block(array $p): string {
    $buy = can_buy($p); $h = '<div class="plans' . (count($p['plans']) === 1 ? ' one' : '') . '">';
    foreach ($p['plans'] as $pl) {
        $days = (int)$pl['days']; $year = $days === 365;
        $big = $year ? inr((int)round($pl['price'] / 12)) : inr((int)$pl['price']);
        $unit = $days === 0 ? 'once' : ($year || $days === 30 ? 'a month' : 'for ' . term($days));
        $h .= '<div class="plan' . ($pl['featured'] ? ' best' : '') . '"><h3>' . e($pl['label']) . '</h3><p class="price"><b>' . $big . '</b> ' . e($unit) . '</p>'
            . '<p class="note">' . ($year ? e(inr((int)$pl['price'])) . ' paid once for 365 days' : e($pl['note'])) . '</p>'
            . ($buy ? '<a class="btn' . ($pl['featured'] ? '' : ' quiet') . '" href="' . e(url('checkout/' . $pl['id'])) . '">Buy ' . e(strtolower($pl['label'])) . '</a>' : '') . '</div>';
    }
    $h .= '</div>';
    if (!$buy) $h .= '<div class="soon"><p>Checkout opens soon. Leave your email and you will hear first.</p>' . email_form('notify', $p['slug'], 'Tell me', 'Thanks. We will email you when it opens.') . '</div>';
    return $h;
}
