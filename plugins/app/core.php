<?php
/* Store core: paths, database, settings, sessions and small helpers.
 * Nothing secret lives in this folder. The database, keys and product files are kept in
 * a "store-data" folder next to public_html, which the web server cannot serve. */
declare(strict_types=1);
if (!defined('STORE')) exit;

define('BASE', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/'));
define('DATA', rtrim(getenv('STORE_DATA_DIR') ?: dirname(rtrim($_SERVER['DOCUMENT_ROOT'] ?? __DIR__, '/\\')) . '/store-data', '/\\'));
const DAY = 86400;

function data_ready(): bool {
    foreach (['', '/files', '/media', '/sessions', '/tmp'] as $d)
        if (!is_dir(DATA . $d) && !@mkdir(DATA . $d, 0700, true)) return false;
    return is_writable(DATA);
}

/* ---------- database ---------- */
function db(): PDO {
    static $db = null;
    if ($db) return $db;
    $file = DATA . '/store.sqlite';
    $fresh = !is_file($file);
    $db = new PDO('sqlite:' . $file, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    $db->exec('PRAGMA busy_timeout=8000; PRAGMA foreign_keys=ON;');
    if ($fresh) @chmod($file, 0600);
    if ((int)$db->query('PRAGMA user_version')->fetchColumn() < 1) migrate($db);
    return $db;
}
function migrate(PDO $db): void {
    $db->exec("
    CREATE TABLE IF NOT EXISTS settings(k TEXT PRIMARY KEY, v TEXT NOT NULL);
    CREATE TABLE IF NOT EXISTS products(slug TEXT PRIMARY KEY, name TEXT NOT NULL, status TEXT NOT NULL DEFAULT 'live', sort INTEGER NOT NULL DEFAULT 100,
        driver TEXT NOT NULL DEFAULT 'key', trial_days INTEGER NOT NULL DEFAULT 0, data TEXT NOT NULL DEFAULT '{}', created INTEGER NOT NULL);
    CREATE TABLE IF NOT EXISTS plans(id INTEGER PRIMARY KEY, product TEXT NOT NULL REFERENCES products(slug) ON DELETE CASCADE, label TEXT NOT NULL,
        price INTEGER NOT NULL, days INTEGER NOT NULL, note TEXT NOT NULL DEFAULT '', featured INTEGER NOT NULL DEFAULT 0, active INTEGER NOT NULL DEFAULT 1, sort INTEGER NOT NULL DEFAULT 0);
    CREATE TABLE IF NOT EXISTS files(id INTEGER PRIMARY KEY, product TEXT NOT NULL REFERENCES products(slug) ON DELETE CASCADE, label TEXT NOT NULL, version TEXT NOT NULL DEFAULT '',
        filename TEXT NOT NULL, stored TEXT NOT NULL, size INTEGER NOT NULL, sha256 TEXT NOT NULL, active INTEGER NOT NULL DEFAULT 1, created INTEGER NOT NULL);
    CREATE TABLE IF NOT EXISTS licences(id INTEGER PRIMARY KEY, ref TEXT NOT NULL UNIQUE, product TEXT NOT NULL, email TEXT NOT NULL, name TEXT NOT NULL DEFAULT '', key TEXT NOT NULL DEFAULT '',
        trial INTEGER NOT NULL DEFAULT 0, status TEXT NOT NULL DEFAULT 'active', created INTEGER NOT NULL, expires INTEGER, reminded INTEGER NOT NULL DEFAULT 0);
    CREATE INDEX IF NOT EXISTS lic_mail ON licences(email, product);
    CREATE TABLE IF NOT EXISTS orders(id INTEGER PRIMARY KEY, token TEXT NOT NULL UNIQUE, product TEXT NOT NULL, plan INTEGER, plan_label TEXT NOT NULL DEFAULT '', days INTEGER NOT NULL,
        email TEXT NOT NULL, name TEXT NOT NULL DEFAULT '', amount INTEGER NOT NULL, list_price INTEGER NOT NULL DEFAULT 0, coupon TEXT NOT NULL DEFAULT '',
        status TEXT NOT NULL DEFAULT 'created', rzp_order TEXT UNIQUE, rzp_payment TEXT, licence INTEGER, fulfil TEXT NOT NULL DEFAULT 'none', fulfil_error TEXT NOT NULL DEFAULT '',
        tries INTEGER NOT NULL DEFAULT 0, mailed INTEGER NOT NULL DEFAULT 0, test INTEGER NOT NULL DEFAULT 0, created INTEGER NOT NULL, paid INTEGER);
    CREATE INDEX IF NOT EXISTS ord_mail ON orders(email);
    CREATE TABLE IF NOT EXISTS coupons(code TEXT PRIMARY KEY, percent INTEGER NOT NULL, product TEXT NOT NULL DEFAULT '', max_uses INTEGER NOT NULL DEFAULT 0, uses INTEGER NOT NULL DEFAULT 0, expires INTEGER, active INTEGER NOT NULL DEFAULT 1);
    CREATE TABLE IF NOT EXISTS trials(product TEXT NOT NULL, person TEXT NOT NULL, created INTEGER NOT NULL, PRIMARY KEY(product, person));
    CREATE TABLE IF NOT EXISTS leads(email TEXT NOT NULL, product TEXT NOT NULL, created INTEGER NOT NULL, PRIMARY KEY(email, product));
    CREATE TABLE IF NOT EXISTS links(hash TEXT PRIMARY KEY, email TEXT NOT NULL, expires INTEGER NOT NULL);
    CREATE TABLE IF NOT EXISTS hits(k TEXT PRIMARY KEY, n INTEGER NOT NULL, since INTEGER NOT NULL);
    CREATE TABLE IF NOT EXISTS mails(id INTEGER PRIMARY KEY, at INTEGER NOT NULL, dest TEXT NOT NULL, subject TEXT NOT NULL, ok INTEGER NOT NULL, error TEXT NOT NULL DEFAULT '');
    ");
    require __DIR__ . '/catalog.php';
    foreach (store_catalog() as $i => $p) {
        q('INSERT OR IGNORE INTO products(slug,name,status,sort,driver,trial_days,data,created) VALUES(?,?,?,?,?,?,?,?)',
            [$p['slug'], $p['name'], 'live', $i, $p['driver'], $p['trial_days'], json_encode($p['data'], JSON_UNESCAPED_UNICODE), time()], $db);
        foreach ($p['plans'] as $j => $pl)
            q('INSERT INTO plans(product,label,price,days,note,featured,sort) VALUES(?,?,?,?,?,?,?)', [$p['slug'], $pl['label'], $pl['price'], $pl['days'], $pl['note'], $pl['featured'] ? 1 : 0, $j], $db);
    }
    $db->exec('PRAGMA user_version=1');
}
function q(string $sql, array $a = [], ?PDO $db = null): PDOStatement { $s = ($db ?? db())->prepare($sql); $s->execute($a); return $s; }
function row(string $sql, array $a = []): ?array { $r = q($sql, $a)->fetch(); return $r === false ? null : $r; }
function rows(string $sql, array $a = []): array { return q($sql, $a)->fetchAll(); }
function val(string $sql, array $a = []) { $v = q($sql, $a)->fetchColumn(); return $v === false ? null : $v; }
/** Run $fn while holding the write lock, so two requests can never both act on the same payment. */
function locked(callable $fn) {
    $db = db();
    $db->exec('BEGIN IMMEDIATE');
    try { $r = $fn(); $db->exec('COMMIT'); return $r; }
    catch (Throwable $e) { $db->exec('ROLLBACK'); throw $e; }
}

/* ---------- settings ---------- */
const DEFAULTS = [
    'store_name' => 'Aman Khan Tools', 'business_name' => 'Amanulla Khan', 'support_email' => 'contact.edutechaman@gmail.com', 'whatsapp' => '918337858923',
    'address' => '', 'city' => '', 'notify_email' => 'contact.edutechaman@gmail.com',
    'rzp_key' => '', 'rzp_secret' => '', 'rzp_webhook' => '',
    'smtp_host' => '', 'smtp_port' => '465', 'smtp_user' => '', 'smtp_pass' => '', 'mail_from' => '',
    'capsyfx_server' => 'https://capsyfx-licence.techytricksyt786.workers.dev', 'capsyfx_secret' => '',
    'fable_server' => 'https://fable-cloud.techytricksyt786.workers.dev', 'fable_secret' => '', 'fable_trial_minutes' => '60',
    'admin_hash' => '', 'last_cron' => '0',
];
const SECRET_SETTINGS = ['rzp_secret', 'rzp_webhook', 'smtp_pass', 'capsyfx_secret', 'fable_secret'];
function setting(string $k): string {
    static $c = null;
    if ($c === null || !empty($GLOBALS['settings_dirty'])) { $c = array_column(rows('SELECT k,v FROM settings'), 'v', 'k'); $GLOBALS['settings_dirty'] = false; }
    return $c[$k] ?? (DEFAULTS[$k] ?? '');
}
function set_setting(string $k, string $v): void { q('INSERT INTO settings(k,v) VALUES(?,?) ON CONFLICT(k) DO UPDATE SET v=excluded.v', [$k, $v]); $GLOBALS['settings_dirty'] = true; }

/* ---------- helpers ---------- */
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $p = ''): string { return BASE . '/' . ltrim($p, '/'); }
function is_https(): bool { return (($_SERVER['HTTPS'] ?? '') && strtolower($_SERVER['HTTPS']) !== 'off') || strtolower($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'; }
/** Full address, for emails. The host is fixed the first time the owner signs in, so a forged Host header cannot change links in emails. */
function abs_url(string $p = ''): string {
    $origin = setting('origin') ?: ((is_https() ? 'https' : 'http') . '://' . preg_replace('/[^a-z0-9.:\-\[\]]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost'));
    return $origin . url($p);
}
function asset(string $p): string { $f = dirname(__DIR__) . '/assets/' . $p; return url('assets/' . $p) . '?v=' . (is_file($f) ? substr(md5((string)filemtime($f)), 0, 8) : '1'); }
function inr(int $paise): string {
    $n = intdiv($paise, 100); $d = $paise % 100; $s = (string)$n;
    if (strlen($s) > 3) $s = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', substr($s, 0, -3)) . ',' . substr($s, -3);
    return '₹' . $s . ($d ? '.' . str_pad((string)$d, 2, '0', STR_PAD_LEFT) : '');
}
function norm_email(string $m): string { return strtolower(trim($m)); }
function ok_email(string $m): bool { return strlen($m) <= 254 && filter_var($m, FILTER_VALIDATE_EMAIL) !== false; }
/** One person per trial: Gmail ignores dots and +tags. */
function person(string $email): string {
    [$u, $d] = explode('@', $email, 2); $u = explode('+', $u)[0];
    if (in_array($d, ['gmail.com', 'googlemail.com'], true)) { $u = str_replace('.', '', $u); $d = 'gmail.com'; }
    return $u . '@' . $d;
}
function token(int $bytes = 20): string { return bin2hex(random_bytes($bytes)); }
function when(?int $t): string { return $t ? gmdate('j M Y', $t + 19800) : 'Never'; } // shown in Indian time
function client_ip(): string { return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'; }
function hit(string $k, int $secs): int {
    $t = time();
    q('INSERT INTO hits(k,n,since) VALUES(?,1,?) ON CONFLICT(k) DO UPDATE SET n=CASE WHEN ?-since>? THEN 1 ELSE n+1 END, since=CASE WHEN ?-since>? THEN ? ELSE since END', [$k, $t, $t, $secs, $t, $secs, $t]);
    return (int)val('SELECT n FROM hits WHERE k=?', [$k]);
}
/** True when $k has been used more than $max times in $secs seconds by one visitor.
 *  Behind a CDN many visitors can share one address, so they are told apart by the forwarded address too. That header
 *  can be faked, so the shared address has its own, looser limit. */
function too_many(string $k, int $max, int $secs): bool {
    $via = trim(($_SERVER['HTTP_X_FORWARDED_FOR'] ?? '') . ($_SERVER['HTTP_X_REAL_IP'] ?? ''));
    $one = hit("$k|" . client_ip() . '|' . substr(hash('sha256', $via), 0, 16), $secs) > $max;
    return hit("$k|" . client_ip(), $secs) > $max * 20 || $one;
}
function post(string $k, int $max = 2000): string { $v = $_POST[$k] ?? ''; return is_string($v) ? mb_substr(trim($v), 0, $max) : ''; }
function go(string $p): never { header('Location: ' . url($p), true, 303); exit; }
function json_out(array $d, int $code = 200): never {
    http_response_code($code); header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
    echo json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); exit;
}
function private_page(): void { header('Cache-Control: no-store, private'); header('X-Robots-Tag: noindex, nofollow'); header('Referrer-Policy: same-origin'); }
/** Forms and API calls must come from our own pages. */
function same_origin(): bool {
    $o = $_SERVER['HTTP_ORIGIN'] ?? '';
    if ($o === '') return in_array($_SERVER['HTTP_SEC_FETCH_SITE'] ?? 'same-origin', ['same-origin', 'none'], true);
    $h = parse_url($o, PHP_URL_HOST); $p = parse_url($o, PHP_URL_PORT);
    return $h !== null && strcasecmp($h . ($p ? ":$p" : ''), $_SERVER['HTTP_HOST'] ?? '') === 0;
}

/* ---------- sessions ---------- */
function start_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_name('edtools'); session_save_path(DATA . '/sessions');
    ini_set('session.gc_maxlifetime', (string)(30 * DAY)); ini_set('session.use_strict_mode', '1');
    session_set_cookie_params(['lifetime' => 30 * DAY, 'path' => (BASE ?: '') . '/', 'secure' => is_https(), 'httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
function has_session(): bool { return isset($_COOKIE['edtools']); }
function is_admin(): bool { if (!has_session()) return false; start_session(); return !empty($_SESSION['admin']) && hash_equals($_SESSION['admin'], substr(hash('sha256', setting('admin_hash')), 0, 32)); }
function account_email(): string { if (!has_session()) return ''; start_session(); return (string)($_SESSION['email'] ?? ''); }
function csrf(): string { start_session(); return $_SESSION['csrf'] ??= token(16); }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf()) . '">'; }
function check_csrf(): void { start_session(); if (!same_origin() || !hash_equals($_SESSION['csrf'] ?? '-', post('csrf', 100))) { http_response_code(403); exit('This form has expired. Go back, reload the page and try again.'); } }

/* ---------- outgoing calls ---------- */
/** @return array{0:int,1:array} status and decoded JSON (status 0 = could not connect) */
function http_json(string $method, string $url, ?array $body, array $headers = [], ?string $basic = null): array {
    $c = curl_init($url);
    $h = array_merge(['Accept: application/json'], $headers);
    if ($body !== null) { $h[] = 'Content-Type: application/json'; curl_setopt($c, CURLOPT_POSTFIELDS, json_encode($body)); }
    curl_setopt_array($c, [CURLOPT_CUSTOMREQUEST => $method, CURLOPT_HTTPHEADER => $h, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20, CURLOPT_CONNECTTIMEOUT => 8, CURLOPT_FOLLOWLOCATION => false]);
    if ($basic !== null) curl_setopt($c, CURLOPT_USERPWD, $basic);
    $r = curl_exec($c); $code = (int)curl_getinfo($c, CURLINFO_RESPONSE_CODE);
    $GLOBALS['http_error'] = $r === false ? curl_error($c) : '';
    if ($r === false) error_log('[store] no answer from ' . parse_url($url, PHP_URL_HOST) . ': ' . curl_error($c));
    $j = is_string($r) ? json_decode($r, true) : null;
    return [$r === false ? 0 : $code, is_array($j) ? $j : []];
}
