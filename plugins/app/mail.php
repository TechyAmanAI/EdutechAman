<?php
/* Email: SMTP when it is set up in the admin, otherwise PHP mail(). */
declare(strict_types=1);
if (!defined('STORE')) exit;

function send_mail(string $to, string $subject, string $title, array $blocks): bool {
    $from = setting('mail_from') ?: (setting('smtp_user') ?: 'store@' . preg_replace('/^www\.|:\d+$/', '', parse_url(abs_url(), PHP_URL_HOST) ?: 'localhost'));
    $text = $title . "\n\n"; $html = '';
    foreach ($blocks as $b) {
        if (is_string($b)) { $text .= $b . "\n\n"; $html .= '<p style="margin:0 0 16px">' . nl2br(e($b)) . '</p>'; }
        elseif (isset($b['key'])) { $text .= ($b['label'] ?? 'Licence key') . ': ' . $b['key'] . "\n\n"; $html .= '<p style="margin:0 0 6px;color:#6d6d72;font-size:14px">' . e($b['label'] ?? 'Licence key') . '</p><p style="margin:0 0 20px;padding:14px 16px;background:#f1f1ef;border-radius:10px;font:600 17px Consolas,Menlo,monospace;letter-spacing:.5px">' . e($b['key']) . '</p>'; }
        elseif (isset($b['url'])) { $text .= $b['text'] . ': ' . $b['url'] . "\n\n"; $html .= '<p style="margin:4px 0 24px"><a href="' . e($b['url']) . '" style="display:inline-block;background:#0e0e10;color:#fff;text-decoration:none;padding:13px 24px;border-radius:99px;font-weight:600">' . e($b['text']) . '</a></p>'; }
        elseif (isset($b['list'])) { foreach ($b['list'] as $i => $l) $text .= ($i + 1) . '. ' . $l . "\n"; $text .= "\n"; $html .= '<ol style="margin:0 0 18px;padding-left:20px">' . implode('', array_map(fn($l) => '<li style="margin:0 0 8px">' . e($l) . '</li>', $b['list'])) . '</ol>'; }
    }
    $sup = setting('support_email');
    $text .= "--\n" . setting('store_name') . "\nQuestions? Reply or write to $sup";
    $html = '<!doctype html><html><body style="margin:0;background:#fafaf9"><div style="max-width:520px;margin:0 auto;padding:36px 24px;font:16px/1.6 Segoe UI,Helvetica,Arial,sans-serif;color:#0e0e10"><p style="font-weight:700;margin:0 0 28px"><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#2b3bff;margin-right:8px"></span>' . e(setting('store_name')) . '</p><h1 style="font-size:26px;line-height:1.2;margin:0 0 18px">' . e($title) . '</h1>' . $html . '<p style="margin:28px 0 0;padding-top:18px;border-top:1px solid #e4e4e2;color:#6d6d72;font-size:14px">Questions? Reply to this email or write to ' . e($sup) . '.</p></div></body></html>';
    $err = '';
    try {
        if (getenv('STORE_MAIL_DIR')) file_put_contents(getenv('STORE_MAIL_DIR') . '/' . microtime(true) . '.txt', "To: $to\nSubject: $subject\n\n$text"); // tests
        else deliver($to, $from, $subject, $text, $html);
    } catch (Throwable $x) { $err = $x->getMessage(); }
    q('INSERT INTO mails(at,dest,subject,ok,error) VALUES(?,?,?,?,?)', [time(), $to, $subject, $err === '' ? 1 : 0, mb_substr($err, 0, 300)]);
    return $err === '';
}
function deliver(string $to, string $from, string $subject, string $text, string $html): void {
    foreach ([$to, $from] as $a) if (!ok_email($a)) throw new RuntimeException("Bad address: $a");
    $b = 'b' . token(12); $enc = fn(string $s) => '=?UTF-8?B?' . base64_encode(str_replace(["\r", "\n"], ' ', $s)) . '?=';
    $reply = ok_email(setting('support_email')) ? setting('support_email') : $from;
    $head = ['From: ' . $enc(setting('store_name')) . " <$from>", "Reply-To: $reply", 'MIME-Version: 1.0', "Content-Type: multipart/alternative; boundary=\"$b\""];
    $body = "--$b\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($text)) . "--$b\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($html)) . "--$b--\r\n";
    if (setting('smtp_host') === '') {
        if (!@mail($to, $enc($subject), $body, implode("\r\n", $head), "-f$from")) throw new RuntimeException('PHP mail() refused the message. Set up SMTP in the store settings.');
        return;
    }
    $host = setting('smtp_host'); $port = (int)setting('smtp_port') ?: 465;
    $s = @stream_socket_client(($port === 465 ? 'ssl://' : 'tcp://') . "$host:$port", $no, $msg, 15);
    if (!$s) throw new RuntimeException("Could not reach $host:$port ($msg)");
    stream_set_timeout($s, 20);
    $say = function (?string $cmd, array $want) use ($s): string {
        if ($cmd !== null) fwrite($s, $cmd . "\r\n");
        $r = ''; do { $l = fgets($s, 2048); if ($l === false) throw new RuntimeException('The mail server closed the connection.'); $r .= $l; } while (isset($l[3]) && $l[3] === '-');
        if (!in_array((int)substr($r, 0, 3), $want, true)) throw new RuntimeException('Mail server said: ' . trim($r));
        return $r;
    };
    $me = parse_url(abs_url(), PHP_URL_HOST) ?: 'localhost';
    $say(null, [220]); $say("EHLO $me", [250]);
    if ($port !== 465) {
        $say('STARTTLS', [220]);
        if (!stream_socket_enable_crypto($s, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) throw new RuntimeException('Could not start a secure connection to the mail server.');
        $say("EHLO $me", [250]);
    }
    $say('AUTH LOGIN', [334]); $say(base64_encode(setting('smtp_user')), [334]); $say(base64_encode(setting('smtp_pass')), [235]);
    $say("MAIL FROM:<$from>", [250]); $say("RCPT TO:<$to>", [250, 251]); $say('DATA', [354]);
    $say(implode("\r\n", array_merge(["To: <$to>", 'Subject: ' . $enc($subject), 'Date: ' . date(DATE_RFC2822), 'Message-ID: <' . token(12) . "@$me>"], $head)) . "\r\n\r\n" . preg_replace('/^\./m', '..', $body) . '.', [250]);
    @fwrite($s, "QUIT\r\n"); fclose($s);
}
function notify_owner(string $subject, array $blocks): void { if (ok_email(setting('notify_email'))) send_mail(setting('notify_email'), $subject, $subject, $blocks); }

/** The Fable Clips account server cannot reach Hostinger's mail server itself, so it asks the store to send sign-in codes.
 *  It proves who it is with the same secret the store uses to switch licences on. Only this one message can be sent. */
function api_fable_code(): never {
    $secret = setting('fable_secret'); $given = (string)($_SERVER['HTTP_X_STORE_SECRET'] ?? '');
    if (strlen($secret) < 24 || !hash_equals(hash('sha256', $secret), hash('sha256', $given))) json_out(['error' => 'Not allowed.'], 401);
    $b = json_decode((string)file_get_contents('php://input', false, null, 0, 4000), true);
    $email = is_array($b) && is_string($b['email'] ?? null) ? strtolower(trim($b['email'])) : ''; $code = is_array($b) && is_string($b['code'] ?? null) ? $b['code'] : '';
    if (!ok_email($email) || !preg_match('/^\d{6}$/', $code)) json_out(['error' => 'Bad request.'], 400);
    if (hit('fable-code|' . hash('sha256', $email), 3600) > 8) json_out(['error' => 'Too many codes for this address.'], 429);
    $ok = send_mail($email, 'Your Fable Clips sign-in code', 'Your sign-in code', [['label' => 'Type this in Fable Clips', 'key' => $code], 'It works for 10 minutes. If you did not ask for it, you can ignore this email.']);
    json_out($ok ? ['ok' => true] : ['error' => 'The email could not be sent.'], $ok ? 200 : 502);
}
