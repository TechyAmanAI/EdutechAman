<?php
/* Every address under /plugins that is not a real file arrives here. */
declare(strict_types=1);
define('STORE', 1);
ini_set('display_errors', '0');
require __DIR__ . '/app/core.php';
require __DIR__ . '/app/shop.php';
require __DIR__ . '/app/pay.php';
require __DIR__ . '/app/mail.php';
require __DIR__ . '/app/page.php';

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

$path = trim(substr(rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'), strlen(BASE)), '/');
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
$seg = explode('/', $path);

try {
    if (!data_ready()) { http_response_code(500); error_log('[store] cannot write to ' . DATA); exit('The store is being set up. Please come back soon.'); }
    db();

    if ($seg[0] === 'api') {
        if (!$post) json_out(['error' => 'Not found'], 404);
        match ($path) {
            'api/order' => api_order(), 'api/coupon' => api_coupon(), 'api/verify' => api_verify(), 'api/webhook' => api_webhook(),
            'api/trial' => api_trial(), 'api/notify' => api_notify(), 'api/fable-code' => api_fable_code(), default => json_out(['error' => 'Not found'], 404),
        };
    }
    if ($seg[0] === 'admin') { require __DIR__ . '/app/admin.php'; admin_route(array_slice($seg, 1), $post); }
    else shop_route($path, $seg, $post);

    // housekeeping runs after the visitor has the page
    if (time() - (int)setting('last_cron') >= 600) {
        if (session_status() === PHP_SESSION_ACTIVE) session_write_close();
        if (function_exists('fastcgi_finish_request')) fastcgi_finish_request();
        elseif (function_exists('litespeed_finish_request')) litespeed_finish_request();
        ignore_user_abort(true);
        cron();
    }
} catch (Throwable $x) {
    error_log('[store] ' . $x->getMessage() . ' at ' . $x->getFile() . ':' . $x->getLine());
    if (headers_sent()) exit;
    if ($seg[0] === 'api') json_out(['error' => 'Something went wrong on our side. Please try again.'], 500);
    http_response_code(500);
    exit('<!doctype html><meta name="viewport" content="width=device-width"><title>Something went wrong</title><body style="font:17px/1.6 system-ui;max-width:32rem;margin:20vh auto;padding:0 20px"><h1>Something went wrong</h1><p>Please try again in a minute. If you were paying, your order is safe and we will email you.</p>');
}
