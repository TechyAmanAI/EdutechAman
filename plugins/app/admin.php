<?php
/* The owner's side of the store: /plugins/admin */
declare(strict_types=1);
if (!defined('STORE')) exit;

function admin_route(array $s, bool $post): void {
    private_page();
    $at = $s[0] ?? '';
    if (setting('admin_hash') === '' || reset_asked()) { if ($at !== 'setup') go('admin/setup'); admin_setup($post); return; }
    if ($at === 'setup') go('admin');
    if ($at === 'login' || !is_admin()) { admin_login($post, $at !== '' && $at !== 'login'); return; }
    if ($post) {
        check_csrf();
        match ($at) {
            'logout' => admin_logout(), 'settings' => save_settings(), 'orders' => order_action(), 'products' => save_product($s[1] ?? ''), 'upload' => upload_chunk(),
            'files' => file_action(), 'coupons' => save_coupon(), 'password' => save_password(), 'mailtest' => mail_test(), 'rzptest' => flash(rzp_check(), 'admin/settings'), default => go('admin'),
        };
    }
    match ($at) {
        '' => admin_home(), 'orders' => admin_orders(), 'products' => isset($s[1]) ? admin_product($s[1]) : admin_products(), 'coupons' => admin_coupons(),
        'settings' => admin_settings(), 'leads' => admin_leads(), default => go('admin'),
    };
}

/* ---------- signing in ---------- */
const RESET_FILE = DATA . '/reset-password.txt';
/** Forgot the password: the owner makes this file on the host, next to the database, then needs the setup code too. It counts for one day. */
function reset_asked(): bool { clearstatcache(); return is_file(RESET_FILE) && filemtime(RESET_FILE) > time() - DAY; }
/** The setup code proves you own the store. Only its scrambled form is in this folder (setup.hash). */
function admin_setup(bool $post): void {
    $msg = ''; $again = setting('admin_hash') !== '';
    if ($post) {
        $hash = trim((string)@file_get_contents(__DIR__ . '/setup.hash')); $pw = (string)($_POST['password'] ?? '');
        if (!same_origin() || too_many('setup', 10, 3600)) $msg = 'Too many tries. Wait an hour and try again.';
        elseif ($hash === '' || !hash_equals($hash, hash('sha256', preg_replace('/\s+/', '', post('code', 100))))) $msg = 'That setup code is not right. It is in SETUP-CODE.txt on your computer.';
        elseif (strlen($pw) < 10) $msg = 'Use at least 10 characters for the password.';
        elseif ($again && !@unlink(RESET_FILE)) $msg = 'The store could not remove reset-password.txt. Delete it on Hostinger, make it again, then retry.';
        else {
            set_setting('admin_hash', password_hash($pw, PASSWORD_DEFAULT));
            set_setting('origin', (is_https() ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST']);
            sign_in(); go('admin');
        }
    }
    admin_page($again ? 'Choose a new password' : 'Set up your store', '<p class="lead">Enter the setup code, then choose the password you will use from now on.' . ($again ? ' Your settings, products and orders stay as they are.' : '') . '</p><form method="post" class="ad-form small"><label>Setup code<input name="code" autocomplete="off" required></label><label>New password<input type="password" name="password" autocomplete="new-password" minlength="10" required></label><p class="formmsg" role="alert">' . e($msg) . '</p><button class="btn">' . ($again ? 'Save password' : 'Create my store') . '</button></form>', false);
}
function sign_in(): void { start_session(); session_regenerate_id(true); $_SESSION['admin'] = substr(hash('sha256', setting('admin_hash')), 0, 32); }
function admin_login(bool $post, bool $expired): void {
    $msg = $expired ? 'Please sign in.' : '';
    if ($post && isset($_POST['password'])) {
        if (!same_origin() || too_many('login', 8, 900)) $msg = 'Too many tries. Wait 15 minutes and try again.';
        elseif (password_verify((string)$_POST['password'], setting('admin_hash'))) { sign_in(); go('admin'); }
        else $msg = 'Wrong password.';
    }
    admin_page('Store admin', '<form method="post" action="' . e(url('admin/login')) . '" class="ad-form small"><label>Password<input type="password" name="password" autocomplete="current-password" required autofocus></label><p class="formmsg" role="alert">' . e($msg) . '</p><button class="btn">Sign in</button></form><p class="tiny">Forgot it? Follow "Forgot the admin password" in START-HERE.md on your computer.</p>', false);
}
function admin_logout(): never { unset($_SESSION['admin']); go('admin/login'); }
function save_password(): never {
    $pw = (string)($_POST['password'] ?? '');
    if (!password_verify((string)($_POST['old'] ?? ''), setting('admin_hash'))) flash('The current password is not right.', 'admin/settings');
    if (strlen($pw) < 10) flash('Use at least 10 characters.', 'admin/settings');
    set_setting('admin_hash', password_hash($pw, PASSWORD_DEFAULT)); sign_in(); flash('Password changed.', 'admin/settings');
}
function flash(string $m, string $to): never { start_session(); $_SESSION['flash'] = $m; go($to); }

/* ---------- pages ---------- */
function admin_page(string $title, string $html, bool $nav = true): void {
    $fl = ''; if ($nav) { $fl = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']); }
    $links = ['' => 'Overview', 'orders' => 'Orders', 'products' => 'Products', 'coupons' => 'Discount codes', 'leads' => 'Emails', 'settings' => 'Settings'];
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>' . e($title) . ' | Store admin</title><link rel="icon" href="' . e(asset('img/favicon.svg')) . '"><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500;700&display=swap"><link rel="stylesheet" href="' . e(asset('css/store.css')) . '"><link rel="stylesheet" href="' . e(asset('css/admin.css')) . '"></head><body class="w-plain admin"><div class="ad-wrap">';
    if ($nav) {
        $here = explode('/', $GLOBALS['path'])[1] ?? '';
        echo '<header class="ad-nav"><a class="logo" href="' . e(url()) . '"><i></i>' . e(setting('store_name')) . '</a><nav>';
        foreach ($links as $k => $v) echo '<a href="' . e(url('admin' . ($k ? "/$k" : ''))) . '"' . ($here === $k ? ' aria-current="page"' : '') . '>' . $v . '</a>';
        echo '</nav><form method="post" action="' . e(url('admin/logout')) . '">' . csrf_field() . '<button class="linkbtn">Sign out</button></form></header>';
    }
    echo '<main><h1>' . e($title) . '</h1>' . ($fl ? '<p class="ad-flash" role="status">' . e($fl) . '</p>' : '') . $html . '</main></div>' . ($nav ? '<script src="' . e(asset('js/admin.js')) . '" defer></script>' : '') . '</body></html>';
}
function admin_home(): void {
    $t = time(); $sum = fn(int $since) => (int)val("SELECT COALESCE(SUM(amount),0) FROM orders WHERE status='paid' AND test=0 AND paid>=?", [$since]);
    $h = '<div class="ad-stats"><p><b>' . inr($sum($t - 30 * DAY)) . '</b>last 30 days</p><p><b>' . inr($sum(0)) . '</b>all time</p><p><b>' . (int)val("SELECT COUNT(*) FROM licences WHERE status='active' AND trial=0") . '</b>paying customers</p><p><b>' . (int)val("SELECT COUNT(*) FROM licences WHERE status='active' AND trial=1") . '</b>trials running</p></div>';
    $todo = [
        [pay_ready() && !pay_test(), 'Take payments', pay_ready() ? 'Razorpay is in test mode: only you can check out. Switch to live keys when you are ready.' : 'Add your Razorpay key ID and secret.', 'settings#razorpay'],
        [setting('rzp_webhook') !== '', 'Connect the Razorpay webhook', 'So a sale still goes through when the buyer closes the page too early.', 'settings#razorpay'],
        [setting('smtp_host') !== '', 'Set up email', 'So receipts and sign-in links reach the inbox and not spam.', 'settings#email'],
        [setting('address') !== '', 'Add your business address', 'Razorpay checks for it on the Contact page.', 'settings#business'],
    ];
    foreach (products(true) as $p) {
        if ($p['status'] !== 'live') continue;
        $todo[] = [(bool)$p['files'], "Upload the {$p['name']} installer", 'Buyers download it after paying. The product is not sold until there is one.', 'products/' . $p['slug'] . '#files'];
        if (!driver_ready($p['driver'])) $todo[] = [false, "Connect the {$p['name']} licence server", 'The store needs its secret to switch licences on.', 'settings#licences'];
    }
    $left = count(array_filter($todo, fn($x) => !$x[0]));
    $h .= '<h2>' . ($left ? 'Before you can sell' : 'Everything is ready to sell') . '</h2><ul class="ad-todo">';
    foreach ($todo as [$ok, $a, $b, $l]) $h .= '<li class="' . ($ok ? 'ok' : '') . '">' . ($ok ? icon('check') . '<span><b>' . e($a) . '</b></span>' : '<i></i><span><b>' . e($a) . '</b>' . e($b) . '</span><a class="btn quiet" href="' . e(url("admin/$l")) . '">Do it</a>') . '</li>';
    $h .= '</ul>';
    $w = rows("SELECT * FROM orders WHERE fulfil='pending' AND status IN('paid','trial')");
    if ($w) $h .= '<p class="ad-flash bad">' . count($w) . ' order(s) are waiting for a licence. <a href="' . e(url('admin/orders')) . '">See orders</a></p>';
    $bad = row('SELECT * FROM mails ORDER BY id DESC LIMIT 1');
    if ($bad && !$bad['ok']) $h .= '<p class="ad-flash bad">The last email could not be sent: ' . e($bad['error']) . '</p>';
    admin_page('Overview', $h);
}
function admin_orders(): void {
    $find = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 100);
    $os = rows("SELECT o.*, l.status AS lst, l.expires, l.key AS lkey FROM orders o LEFT JOIN licences l ON l.id=o.licence WHERE o.status IN('paid','trial','refunded') AND (?='' OR o.email LIKE ? OR o.rzp_payment=?) ORDER BY o.id DESC LIMIT 200", [$find, "%$find%", $find]);
    $h = '<form class="ad-find"><label class="sr" for="q">Search</label><input id="q" name="q" placeholder="Email or payment ID" value="' . e($find) . '"><button class="btn quiet">Search</button></form>';
    if (!$os) $h .= '<p class="lead">' . ($find ? 'No orders match.' : 'Your first sale will show up here.') . '</p>';
    else {
        $h .= '<div class="ad-scroll"><table><thead><tr><th>Order</th><th>Buyer</th><th>Plan</th><th>Amount</th><th>Licence</th><th></th></tr></thead><tbody>';
        foreach ($os as $o) {
            $b = fn(string $do, string $t, string $ask = '') => '<button class="linkbtn" name="do" value="' . $do . '"' . ($ask ? ' data-ask="' . e($ask) . '"' : '') . '>' . $t . '</button>';
            $lic = $o['fulfil'] === 'pending' ? '<em>Waiting</em><small>' . e($o['fulfil_error']) . '</small>' : e(ucfirst((string)$o['lst'])) . ($o['expires'] ? ' to ' . e(when((int)$o['expires'])) : '') . ($o['lkey'] ? '<small class="key">' . e($o['lkey']) . '</small>' : '') . ($o['fulfil_error'] ? '<small>' . e($o['fulfil_error']) . '</small>' : '');
            $h .= '<tr><td>#' . $o['id'] . '<small>' . e(when((int)$o['created'])) . ($o['test'] ? ' · test' : '') . '</small></td><td>' . e($o['email']) . '<small>' . e($o['name']) . '</small></td><td>' . e($o['product']) . '<small>' . e($o['plan_label']) . ($o['coupon'] ? ' · ' . e($o['coupon']) : '') . '</small></td><td>' . ($o['status'] === 'refunded' ? 'Refunded ' : '') . e(inr((int)$o['amount'])) . '<small>' . e($o['rzp_payment']) . '</small></td><td>' . $lic . '</td><td><form method="post" action="' . e(url('admin/orders')) . '">' . csrf_field() . '<input type="hidden" name="id" value="' . $o['id'] . '"><a class="linkbtn" href="' . e(url('order/' . $o['token'])) . '">Open</a>'
                . ($o['fulfil'] === 'pending' ? $b('retry', 'Try again') : $b('mail', 'Resend email')) . ($o['status'] === 'paid' ? $b('refund', 'Mark refunded', 'Take back the time from this order? This does not send any money. Refund the payment in Razorpay as well.') : '') . '</form></td></tr>';
        }
        $h .= '</tbody></table></div>';
    }
    $ps = ''; foreach (products(true) as $p) foreach ($p['plans'] as $pl) $ps .= '<option value="' . $pl['id'] . '">' . e("{$p['name']}: {$pl['label']}") . '</option>';
    $h .= '<h2>Give a licence</h2><p>For a gift, a reviewer, or someone who paid you another way.</p><form method="post" class="ad-form row">' . csrf_field() . '<input type="hidden" name="do" value="gift"><label>Email<input type="email" name="email" required></label><label>Plan<select name="plan">' . $ps . '</select></label><button class="btn">Give licence</button></form>';
    admin_page('Orders', $h);
}
function order_action(): never {
    if (post('do') === 'gift') {
        $pl = row('SELECT * FROM plans WHERE id=?', [(int)post('plan')]); $email = norm_email(post('email', 254));
        if (!$pl || !ok_email($email)) flash('Check the email address and plan.', 'admin/orders');
        $p = product($pl['product'], true); $o = new_order($p, $pl, $email, '', 0, (int)$pl['days'], 'created');
        locked(function () use ($o) { q("UPDATE orders SET status='paid', paid=?, licence=?, rzp_payment='gift', fulfil='pending' WHERE id=?", [time(), grant($o, false), $o['id']]); });
        flash(deliver_order(row('SELECT * FROM orders WHERE id=?', [$o['id']])) ? "Licence given to $email." : 'Saved, but the licence server did not answer. The store keeps trying.', 'admin/orders');
    }
    $o = row('SELECT * FROM orders WHERE id=?', [(int)post('id')]); if (!$o) go('admin/orders');
    if (post('do') === 'retry') flash(deliver_order($o) ? 'Done. The buyer has been emailed.' : 'Still not working. The reason is in the list.', 'admin/orders');
    if (post('do') === 'mail' && ($p = product($o['product'], true)) && ($l = row('SELECT * FROM licences WHERE id=?', [$o['licence']]))) { order_mail($o, $p, $l); flash('Email sent again.', 'admin/orders'); }
    if (post('do') === 'refund') { refund_order($o); flash('Marked as refunded.', 'admin/orders'); }
    go('admin/orders');
}

/* ---------- products ---------- */
function admin_products(): void {
    $h = '<div class="ad-list">';
    foreach (products(true) as $p) $h .= '<a href="' . e(url('admin/products/' . $p['slug'])) . '">' . mark($p) . '<span><b>' . e($p['name']) . '</b>' . e(price_line($p) ?: 'No plans yet') . '</span><em>' . e(['live' => 'On the store', 'soon' => 'Coming soon', 'hidden' => 'Hidden'][$p['status']]) . '</em></a>';
    admin_page('Products', $h . '</div><p style="margin-top:28px"><a class="btn" href="' . e(url('admin/products/new')) . '">Add a product</a></p>');
}
/** "Title | text" lines <-> [[title, text]] */
function pairs(string $t): array { $o = []; foreach (preg_split('/\R/', $t) as $l) if (trim($l) !== '') { $x = array_map('trim', explode('|', $l, 2)); $o[] = [$x[0], $x[1] ?? '']; } return $o; }
function lines(array $a): string { return implode("\n", array_map(fn($x) => $x[0] . ' | ' . $x[1], $a)); }
function admin_product(string $slug): void {
    $new = $slug === 'new'; $p = $new ? ['slug' => '', 'name' => '', 'status' => 'hidden', 'driver' => 'key', 'trial_days' => 0, 'sort' => 50, 'd' => []] : product($slug, true);
    if (!$p) go('admin/products');
    $d = $p['d']; $own = in_array($d['view'] ?? '', ['capsyfx', 'fable'], true);
    $opt = fn(array $o, $cur) => implode('', array_map(fn($k, $v) => '<option value="' . e($k) . '"' . ((string)$k === (string)$cur ? ' selected' : '') . '>' . e($v) . '</option>', array_keys($o), $o));
    $h = '<form method="post" enctype="multipart/form-data" class="ad-form" action="' . e(url('admin/products/' . ($new ? 'new' : $slug))) . '">' . csrf_field();
    $h .= '<div class="two"><label>Name<input name="name" required maxlength="60" value="' . e($p['name']) . '"></label>' . ($new ? '<label>Web address<input name="slug" required pattern="[a-z0-9\-]{2,40}" placeholder="my-new-tool"><small>Small letters, numbers and dashes. It cannot be changed later.</small></label>' : '<label>On the store<select name="status">' . $opt(['live' => 'On sale', 'soon' => 'Coming soon (collects emails)', 'hidden' => 'Hidden'], $p['status']) . '</select></label>') . '</div>';
    $h .= '<div class="two"><label>What it is<input name="kind" maxlength="90" value="' . e($d['kind'] ?? '') . '" placeholder="Script for After Effects"></label><label>Free trial, in days<input type="number" name="trial_days" min="0" max="90" value="' . (int)$p['trial_days'] . '"><small>0 means no trial.</small></label></div>';
    $h .= '<label>One-line description<input name="tagline" maxlength="200" value="' . e($d['tagline'] ?? '') . '"></label>';
    if (!$own) $h .= '<div class="two"><label>Colour<input type="color" name="accent" value="' . e($d['accent'] ?? '#2b3bff') . '"></label><label>Panel colour on the home page<input type="color" name="bg" value="' . e($d['bg'] ?? '#15153a') . '"></label></div><label>Picture<input type="file" name="image" accept="image/png,image/jpeg,image/webp"><small>' . (!empty($d['image']) ? 'There is one already. Choose a file to replace it.' : 'PNG, JPG or WebP, up to 5 MB.') . '</small></label><label>What it does<textarea name="features" rows="5" placeholder="Batch renaming | Rename 500 layers in one go">' . e(lines($d['features'] ?? [])) . '</textarea><small>One per line: a title, then | and a sentence.</small></label><label>What buyers need<textarea name="needs" rows="3" placeholder="After Effects | 2022 or newer">' . e(lines($d['needs'] ?? [])) . '</textarea></label><label>Licence<select name="driver">' . $opt(['key' => 'Show a licence key', 'none' => 'Just the download, no key'], $p['driver']) . '</select></label>';
    $h .= '<label>Install steps<textarea name="steps" rows="4">' . e(implode("\n", $d['steps'] ?? [])) . '</textarea><small>One per line. Shown after buying and in the email.</small></label>';
    $h .= '<fieldset><legend>Plans</legend><div class="plansed"><div class="hd"><span>Name</span><span>Price in ₹</span><span>Days (0 = lifetime)</span><span>Note</span></div>';
    $pl = $new ? [] : rows('SELECT * FROM plans WHERE product=? AND active=1 ORDER BY sort,id', [$slug]);
    foreach (array_merge($pl, [['id' => 0, 'label' => '', 'price' => '', 'days' => '', 'note' => '']]) as $i => $x) $h .= '<div><input type="hidden" name="pid[]" value="' . $x['id'] . '"><input name="plabel[]" aria-label="Plan name" maxlength="40" value="' . e($x['label']) . '" placeholder="' . ($x['id'] ? '' : 'Add a plan') . '"><input name="pprice[]" aria-label="Price in rupees" inputmode="decimal" value="' . e($x['price'] === '' ? '' : $x['price'] / 100) . '"><input name="pdays[]" aria-label="Days" inputmode="numeric" value="' . e($x['days']) . '"><input name="pnote[]" aria-label="Note" maxlength="90" value="' . e($x['note']) . '"></div>';
    $h .= '</div><small>Clear a plan\'s name to remove it. People who already bought it keep their time.</small></fieldset><button class="btn">' . ($new ? 'Add product' : 'Save') . '</button></form>';
    if (!$new) {
        $h .= '<h2 id="files">Downloads</h2>';
        foreach ($p['files'] as $f) $h .= '<form method="post" class="ad-file" action="' . e(url('admin/files')) . '">' . csrf_field() . '<input type="hidden" name="id" value="' . $f['id'] . '"><span><b>' . e($f['label']) . '</b> ' . e($f['version']) . '<small>' . e($f['filename']) . ' · ' . round($f['size'] / 1e6, 1) . ' MB · added ' . e(when((int)$f['created'])) . '</small></span><button class="linkbtn" data-ask="Remove this download? Buyers will not be able to get it any more.">Remove</button></form>';
        if (!$p['files']) $h .= '<p>No file yet. Buyers get whatever you upload here.</p>';
        $h .= '<form class="ad-form row" data-upload="' . e(url('admin/upload')) . '" data-product="' . e($slug) . '">' . csrf_field() . '<label>File<input type="file" name="file" required></label><label>Button text<input name="label" value="for Windows" maxlength="40" required></label><label>Version<input name="version" maxlength="20" placeholder="0.7.1"></label><label class="chk"><input type="checkbox" name="replace" checked>Replace the current download</label><button class="btn">Upload</button><progress max="1" value="0" hidden></progress><p class="formmsg" role="status"></p></form>';
    }
    admin_page($new ? 'Add a product' : $p['name'], $h);
}
function save_product(string $slug): never {
    $new = $slug === 'new';
    if ($new) {
        $slug = strtolower(post('slug', 40));
        if (!preg_match('/^[a-z0-9][a-z0-9-]{1,39}$/', $slug) || in_array($slug, ['admin', 'api', 'app', 'assets', 'account', 'order', 'checkout', 'download', 'media', 'terms', 'privacy', 'refunds', 'contact', 'new', 'new-tools'], true) || product($slug, true)) flash('That web address is taken or not allowed. Try another.', 'admin/products/new');
        q("INSERT INTO products(slug,name,status,sort,driver,created) VALUES(?,?,'hidden',50,'key',?)", [$slug, post('name', 60) ?: $slug, time()]);
    }
    $p = product($slug, true); if (!$p) go('admin/products');
    $d = $p['d']; $own = in_array($d['view'] ?? '', ['capsyfx', 'fable'], true);
    $d['kind'] = post('kind', 90); $d['tagline'] = post('tagline', 200); $d['steps'] = array_values(array_filter(array_map('trim', preg_split('/\R/', post('steps', 2000)))));
    $driver = $p['driver'];
    if (!$own) {
        foreach (['accent', 'bg'] as $k) if (preg_match('/^#[0-9a-f]{6}$/i', post($k))) $d[$k] = post($k);
        $d['features'] = pairs(post('features', 6000)); $d['needs'] = pairs(post('needs', 3000));
        $driver = post('driver') === 'none' ? 'none' : 'key';
        $up = $_FILES['image'] ?? null;
        if ($up && $up['error'] === UPLOAD_ERR_OK && $up['size'] <= 5e6 && is_uploaded_file($up['tmp_name'])) {
            $ext = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'][(string)(@getimagesize($up['tmp_name'])['mime'] ?? '')] ?? null;
            if ($ext) { $n = $slug . '-' . token(5) . ".$ext"; if (move_uploaded_file($up['tmp_name'], DATA . "/media/$n")) { if (!empty($d['image'])) @unlink(DATA . '/media/' . basename($d['image'])); $d['image'] = $n; } }
        }
    }
    $st = in_array(post('status'), ['live', 'soon', 'hidden'], true) ? post('status') : $p['status'];
    q('UPDATE products SET name=?, status=?, driver=?, trial_days=?, data=? WHERE slug=?', [post('name', 60) ?: $p['name'], $st, $driver, max(0, min(90, (int)post('trial_days'))), json_encode($d, JSON_UNESCAPED_UNICODE), $slug]);
    foreach ((array)($_POST['pid'] ?? []) as $i => $id) {
        $g = fn(string $k) => trim((string)($_POST[$k][$i] ?? '')); $id = (int)$id; $label = mb_substr($g('plabel'), 0, 40);
        $price = (int)round((float)str_replace([',', '₹', ' '], '', $g('pprice')) * 100); $days = max(0, (int)$g('pdays'));
        if ($label === '') { if ($id) q('UPDATE plans SET active=0 WHERE id=? AND product=?', [$id, $slug]); continue; }
        if ($price < 100) flash("\"$label\" was not saved. The smallest price Razorpay takes is ₹1.", "admin/products/$slug");
        if ($id) q('UPDATE plans SET label=?, price=?, days=?, note=? WHERE id=? AND product=?', [$label, $price, $days, mb_substr($g('pnote'), 0, 90), $id, $slug]);
        else q('INSERT INTO plans(product,label,price,days,note,featured,sort) VALUES(?,?,?,?,?,?,?)', [$slug, $label, $price, $days, mb_substr($g('pnote'), 0, 90), val('SELECT 1 FROM plans WHERE product=? AND active=1', [$slug]) ? 0 : 1, $i]);
    }
    flash($new ? 'Added. It stays hidden until you upload a file and switch it on.' : 'Saved.', "admin/products/$slug");
}
/** Large installers arrive in pieces, so the host's upload limit does not matter. */
function upload_chunk(): never {
    $p = product(post('product', 60), true); $id = post('upload', 40); $i = (int)post('i'); $n = (int)post('n'); $c = $_FILES['chunk'] ?? null;
    if (!$p || !preg_match('/^[a-f0-9]{32}$/', $id) || !$c || $c['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($c['tmp_name']) || $n < 1 || $n > 2000) json_out(['error' => 'The upload was refused. Try again.'], 400);
    $tmp = DATA . "/tmp/$id"; $at = is_file($tmp) ? filesize($tmp) : 0;
    if ($i === 0) $at = 0;
    if ($at !== (int)post('at')) json_out(['error' => 'The upload lost its place. Start it again.'], 409);
    $o = fopen($tmp, $i === 0 ? 'wb' : 'ab'); $in = fopen($c['tmp_name'], 'rb'); $w = stream_copy_to_stream($in, $o); fclose($in); fclose($o); clearstatcache();
    if ($w !== $c['size']) { @unlink($tmp); json_out(['error' => 'The server ran out of space.'], 507); }
    if ($i < $n - 1) json_out(['ok' => true]);
    if (filesize($tmp) !== (int)post('size')) { @unlink($tmp); json_out(['error' => 'Some of the file went missing. Try again.'], 400); }
    $stored = token(12) . '.bin'; $sha = hash_file('sha256', $tmp);
    if (!rename($tmp, DATA . "/files/$stored")) json_out(['error' => 'The file could not be saved.'], 500);
    if (post('replace') === '1') q('UPDATE files SET active=0 WHERE product=?', [$p['slug']]);
    q('INSERT INTO files(product,label,version,filename,stored,size,sha256,created) VALUES(?,?,?,?,?,?,?,?)', [$p['slug'], post('label', 40) ?: 'file', post('version', 20), basename(post('filename', 120)) ?: 'download', $stored, (int)post('size'), $sha, time()]);
    foreach (rows('SELECT * FROM files WHERE product=? AND active=0 ORDER BY id DESC LIMIT 50 OFFSET 2', [$p['slug']]) as $old) { @unlink(DATA . '/files/' . $old['stored']); q('DELETE FROM files WHERE id=?', [$old['id']]); } // keep two old versions
    json_out(['ok' => true, 'done' => true, 'sha256' => $sha]);
}
function file_action(): never { $f = row('SELECT * FROM files WHERE id=?', [(int)post('id')]); if ($f) q('UPDATE files SET active=0 WHERE id=?', [$f['id']]); flash('Removed.', 'admin/products/' . ($f['product'] ?? '') . '#files'); }

/* ---------- coupons, emails, settings ---------- */
function admin_coupons(): void {
    $ps = '<option value="">Every product</option>'; foreach (products(true) as $p) $ps .= '<option value="' . e($p['slug']) . '">' . e($p['name']) . '</option>';
    $h = '<form method="post" class="ad-form row">' . csrf_field() . '<label>Code<input name="code" required pattern="[A-Za-z0-9\-]{3,30}" placeholder="LAUNCH20"></label><label>% off<input type="number" name="percent" min="1" max="99" required></label><label>For<select name="product">' . $ps . '</select></label><label>Uses<input type="number" name="max_uses" min="0" value="0"><small>0 = no limit</small></label><label>Last day<input type="date" name="expires"></label><button class="btn">Add code</button></form>';
    $cs = rows('SELECT * FROM coupons WHERE active=1 ORDER BY code');
    if ($cs) { $h .= '<div class="ad-scroll"><table><thead><tr><th>Code</th><th>Discount</th><th>For</th><th>Used</th><th>Last day</th><th></th></tr></thead><tbody>'; foreach ($cs as $c) $h .= '<tr><td><b>' . e($c['code']) . '</b></td><td>' . $c['percent'] . '%</td><td>' . e($c['product'] ?: 'Every product') . '</td><td>' . $c['uses'] . ($c['max_uses'] ? ' of ' . $c['max_uses'] : '') . '</td><td>' . ($c['expires'] ? e(when((int)$c['expires'] - 1)) : 'None') . '</td><td><form method="post">' . csrf_field() . '<button class="linkbtn" name="off" value="' . e($c['code']) . '">Switch off</button></form></td></tr>'; $h .= '</tbody></table></div>'; }
    admin_page('Discount codes', $h);
}
function save_coupon(): never {
    if (post('off') !== '') { q('UPDATE coupons SET active=0 WHERE code=?', [post('off', 30)]); flash('Switched off.', 'admin/coupons'); }
    $c = strtoupper(post('code', 30)); $pc = (int)post('percent'); $day = post('expires');
    if (!preg_match('/^[A-Z0-9-]{3,30}$/', $c) || $pc < 1 || $pc > 99) flash('Use 3 to 30 letters or numbers, and 1 to 99 percent.', 'admin/coupons');
    q('INSERT OR REPLACE INTO coupons(code,percent,product,max_uses,uses,expires,active) VALUES(?,?,?,?,0,?,1)', [$c, $pc, post('product', 60), max(0, (int)post('max_uses')), $day ? strtotime($day . ' 23:59:59 +0530') : null]);
    flash("$c is ready.", 'admin/coupons');
}
function admin_leads(): void {
    $ls = rows('SELECT * FROM leads ORDER BY created DESC LIMIT 2000');
    if (($_GET['csv'] ?? '') === '1') { header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename="emails.csv"'); $o = fopen('php://output', 'w'); fputcsv($o, ['email', 'waiting for', 'date'], ',', '"', ''); foreach ($ls as $l) fputcsv($o, [preg_replace('/^[=+\-@]/', "'$0", $l['email']), $l['product'], when((int)$l['created'])], ',', '"', ''); return; }
    $h = $ls ? '<p><a class="btn quiet" href="?csv=1">Download as CSV</a></p><div class="ad-scroll"><table><thead><tr><th>Email</th><th>Waiting for</th><th>Date</th></tr></thead><tbody>' . implode('', array_map(fn($l) => '<tr><td>' . e($l['email']) . '</td><td>' . e($l['product']) . '</td><td>' . e(when((int)$l['created'])) . '</td></tr>', $ls)) . '</tbody></table></div>' : '<p class="lead">People who ask to hear about a tool show up here.</p>';
    admin_page('Emails', $h);
}
function admin_settings(): void {
    $f = function (string $k, string $label, string $help = '', string $type = 'text') {
        $sec = in_array($k, SECRET_SETTINGS, true); $has = setting($k) !== '';
        return '<label>' . e($label) . '<input name="' . $k . '" type="' . ($sec ? 'password' : $type) . '" autocomplete="' . ($sec ? 'new-password' : 'off') . '" value="' . ($sec ? '' : e(setting($k))) . '" placeholder="' . ($sec && $has ? 'Saved. Type to replace it' : '') . '">' . ($help ? '<small>' . $help . '</small>' : '') . '</label>';
    };
    $h = '<form method="post" class="ad-form">' . csrf_field()
        . '<h2 id="razorpay">Razorpay</h2><p>In the Razorpay dashboard, open Account &amp; Settings, then API keys.</p><div class="two">' . $f('rzp_key', 'Key ID', 'Starts with rzp_live_ or rzp_test_') . $f('rzp_secret', 'Key secret') . '</div>'
        . $f('rzp_webhook', 'Webhook secret', 'In Webhooks, add <b>' . e(abs_url('api/webhook')) . '</b> with the events payment.captured, order.paid and refund.processed. Make up a secret there and paste the same one here.')
        . '<h2 id="email">Email</h2><p>With a Hostinger mailbox: smtp.hostinger.com, port 465, and the mailbox address and password. With Gmail: smtp.gmail.com, port 465, and an app password.</p><div class="two">' . $f('smtp_host', 'Mail server') . $f('smtp_port', 'Port') . $f('smtp_user', 'User name') . $f('smtp_pass', 'Password') . $f('mail_from', 'Send from', 'Leave empty to use the user name') . $f('notify_email', 'Tell me about sales at') . '</div>'
        . '<h2 id="business">Business details</h2><p>Shown on the Contact page and in the legal pages.</p><div class="two">' . $f('store_name', 'Store name') . $f('business_name', 'Business or legal name') . $f('support_email', 'Support email', '', 'email') . $f('whatsapp', 'WhatsApp number', 'With country code, digits only') . $f('address', 'Address') . $f('city', 'City, for legal disputes') . '</div>'
        . '<h2 id="licences">Licence servers</h2><p>The store asks these to switch licences on and off.</p><div class="two">' . $f('capsyfx_server', 'CapsyFX server') . $f('capsyfx_secret', 'CapsyFX admin secret', 'In your CapsyFX folder: tools/licence-server/admin.config.json') . $f('fable_server', 'Fable Clips server') . $f('fable_secret', 'Fable Clips store secret', 'The STORE_SECRET of the Fable account server') . $f('fable_trial_minutes', 'Minutes in the Fable trial') . '</div>'
        . '<button class="btn">Save settings</button></form>'
        . '<h2>Check Razorpay</h2><form method="post" action="' . e(url('admin/rzptest')) . '">' . csrf_field() . '<button class="btn quiet">Test Razorpay keys</button></form>'
        . '<h2>Check email</h2><form method="post" action="' . e(url('admin/mailtest')) . '">' . csrf_field() . '<button class="btn quiet">Send a test to ' . e(setting('notify_email')) . '</button></form>'
        . '<h2>Change password</h2><form method="post" action="' . e(url('admin/password')) . '" class="ad-form row">' . csrf_field() . '<label>Current<input type="password" name="old" autocomplete="current-password" required></label><label>New<input type="password" name="password" autocomplete="new-password" minlength="10" required></label><button class="btn quiet">Change</button></form>';
    admin_page('Settings', $h);
}
function save_settings(): never {
    foreach (['rzp_key', 'rzp_secret', 'rzp_webhook', 'smtp_host', 'smtp_port', 'smtp_user', 'smtp_pass', 'mail_from', 'notify_email', 'store_name', 'business_name', 'support_email', 'whatsapp', 'address', 'city', 'capsyfx_server', 'capsyfx_secret', 'fable_server', 'fable_secret', 'fable_trial_minutes'] as $k) {
        if (!isset($_POST[$k])) continue;
        $v = post($k, 500);
        if ($v === '' && in_array($k, SECRET_SETTINGS, true)) continue; // an empty box keeps the saved one
        if ($k === 'whatsapp') $v = preg_replace('/\D/', '', $v);
        if (str_ends_with($k, '_server') && $v !== '' && !preg_match('#^https://#', $v) && !getenv('STORE_DATA_DIR')) flash('Licence server addresses must start with https://', 'admin/settings');
        set_setting($k, $v);
    }
    flash('Saved.', 'admin/settings');
}
function mail_test(): never {
    $ok = send_mail(setting('notify_email'), 'Test from your store', 'Email works', ['If you can read this, receipts will reach your buyers.']);
    flash($ok ? 'Sent. Check your inbox, and the spam folder.' : 'It did not work: ' . val('SELECT error FROM mails ORDER BY id DESC LIMIT 1'), 'admin/settings');
}
