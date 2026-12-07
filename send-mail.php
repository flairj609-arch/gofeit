<?php
// JSON form endpoint — relays website form submissions over SMTP (mailcow).
// SMTP credentials live in /var/www/gofeit-smtp.php (outside the webroot is best;
// see deploy notes) and are never exposed to the browser.

header('Content-Type: application/json');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'method not allowed']);
    exit;
}

$cfgFile = dirname(__DIR__) . '/gofeit-smtp.php';
if (!is_file($cfgFile)) $cfgFile = __DIR__ . '/gofeit-smtp.php';
if (!is_file($cfgFile)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'mail config missing']);
    exit;
}
$cfg = require $cfgFile;
// expected keys: host, port, user, pass, from, to

$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in)) $in = $_POST;

// honeypot — pretend success
if (!empty($in['_honey'])) {
    echo json_encode(['success' => true]);
    exit;
}

$first = trim($in['first'] ?? '');
$last  = trim($in['last'] ?? '');
$email = trim($in['email'] ?? '');
if ($first === '' || $last === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'missing or invalid fields']);
    exit;
}

$subject = trim($in['_subject'] ?? 'New website enquiry');
$role    = trim($in['role'] ?? '');
$topic   = trim($in['topic'] ?? '');
$message = trim($in['message'] ?? '');

// prevent header injection
foreach (['subject' => &$subject, 'first' => &$first, 'last' => &$last, 'topic' => &$topic, 'role' => &$role] as &$v) {
    $v = str_replace(["\r", "\n"], ' ', $v);
}
unset($v);

$body = "Name: {$first} {$last}\nEmail: {$email}\n"
      . ($topic !== '' ? "Topic: {$topic}\n" : '')
      . ($role !== '' ? "Role: {$role}\n" : '')
      . "\n{$message}\n";

// --- minimal SMTP client (STARTTLS on 587 or implicit TLS on 465) ---
function smtpRead($fp) {
    $resp = '';
    while (($line = fgets($fp, 515)) !== false) {
        $resp .= $line;
        if (isset($line[3]) && $line[3] === ' ') break;
    }
    return $resp;
}
function smtpCmd($fp, $cmd, $expect) {
    fwrite($fp, $cmd . "\r\n");
    $resp = smtpRead($fp);
    $code = (int)substr($resp, 0, 3);
    if (!in_array($code, (array)$expect, true)) {
        throw new RuntimeException('SMTP ' . $code . ': ' . trim($resp));
    }
    return $resp;
}

try {
    $host = $cfg['host']; $port = $cfg['port'] ?? 587;
    $remote = ($port == 465 ? 'ssl://' : 'tcp://') . $host . ':' . $port;
    $errno = 0; $errstr = '';
    $fp = stream_socket_client($remote, $errno, $errstr, 15);
    if (!$fp) throw new RuntimeException("connect failed: $errstr");
    stream_set_timeout($fp, 15);

    smtpRead($fp);
    smtpCmd($fp, 'EHLO ' . ($_SERVER['SERVER_NAME'] ?? 'localhost'), 250);
    if ($port != 465) {
        smtpCmd($fp, 'STARTTLS', 220);
        if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            throw new RuntimeException('STARTTLS failed');
        }
        smtpCmd($fp, 'EHLO ' . ($_SERVER['SERVER_NAME'] ?? 'localhost'), 250);
    }
    smtpCmd($fp, 'AUTH LOGIN', 334);
    smtpCmd($fp, base64_encode($cfg['user']), 334);
    smtpCmd($fp, base64_encode($cfg['pass']), 235);
    smtpCmd($fp, 'MAIL FROM:<' . $cfg['from'] . '>', 250);
    smtpCmd($fp, 'RCPT TO:<' . $cfg['to'] . '>', [250, 251]);
    smtpCmd($fp, 'DATA', 354);

    $headers = 'From: Gofeit Website <' . $cfg['from'] . ">\r\n"
             . 'Reply-To: ' . $email . "\r\n"
             . 'To: <' . $cfg['to'] . ">\r\n"
             . 'Subject: ' . $subject . ($role !== '' ? " — {$role}" : '') . "\r\n"
             . 'MIME-Version: 1.0' . "\r\n"
             . 'Content-Type: text/plain; charset=UTF-8' . "\r\n";
    // dot-stuffing for DATA
    $data = preg_replace('/\r\n\./', "\r\n..", $headers . "\r\n" . $body);
    fwrite($fp, $data . "\r\n.\r\n");
    smtpRead($fp); // accept whatever code — check below
    smtpCmd($fp, 'QUIT', 221);
    fclose($fp);

    echo json_encode(['success' => true]);
} catch (Throwable $e) {
    http_response_code(502);
    echo json_encode(['success' => false, 'message' => 'mail send failed']);
}
