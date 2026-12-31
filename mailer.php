<?php
// mailer.php - email notifications to members (rubric: "send email notification to user").
//
// How it sends (first one that is configured wins):
//   1. SMTP  - set MAIL_SMTP_HOST / MAIL_SMTP_PORT / MAIL_SMTP_USER / MAIL_SMTP_PASS / MAIL_SMTP_SECURE in config.php
//              (Gmail: host smtp.gmail.com, port 587, secure 'tls', password = an "App password").
//   2. PHP mail() - works on most live hosts, needs sendmail set up on XAMPP.
// When APP_ENV is 'local' a copy of every email is also saved in mail_outbox/ so you can
// show the email in the demo even without internet or an SMTP account.
//
// Every function returns ['sent' => bool, 'saved' => bool] and NEVER throws, so an email
// problem can never stop a payment or a registration.
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/db_connect.php';

function mailCfg(string $name, $default = '') { return defined($name) ? constant($name) : $default; }
function mailClean(string $s): string { return trim(preg_replace('/[\r\n]+/', ' ', $s)); }   // blocks header injection
function mailH(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function mailEnc(string $s): string { return '=?UTF-8?B?' . base64_encode($s) . '?='; }

/** Why the last email was not sent (empty string if there was no problem). */
function mailLastError(): string { return (string)($GLOBALS['mailError'] ?? ''); }

/** Low-level send. $html and $text are the two versions of the same message. */
function sendMail(string $toEmail, string $toName, string $subject, string $html, string $text): array {
    $result = ['sent' => false, 'saved' => false];
    $GLOBALS['mailError'] = '';
    try {
        $toEmail = mailClean($toEmail);
        if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) return $result;
        $toName   = mailClean($toName);
        $subject  = mailClean($subject);
        $fromAddr = mailClean((string)mailCfg('MAIL_FROM', '') ?: mailCfg('MAIL_SMTP_USER', '') ?: 'no-reply@pasarmini.local');
        $fromName = mailClean((string)mailCfg('MAIL_FROM_NAME', 'Pasar Mini Peringgit Permai'));

        $b  = 'pmpp_' . bin2hex(random_bytes(8));
        $common = [
            'From: ' . mailEnc($fromName) . ' <' . $fromAddr . '>',
            'MIME-Version: 1.0',
            'Content-Type: multipart/alternative; boundary="' . $b . '"',
        ];
        $body = "--$b\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: quoted-printable\r\n\r\n"
              . quoted_printable_encode($text) . "\r\n"
              . "--$b\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: quoted-printable\r\n\r\n"
              . quoted_printable_encode($html) . "\r\n--$b--\r\n";
        $toHeader = ($toName !== '' ? mailEnc($toName) . ' ' : '') . '<' . $toEmail . '>';

        // Save a local copy for demos / evidence
        if (mailCfg('APP_ENV', 'production') === 'local') {
            $dir = __DIR__ . '/mail_outbox';
            if (is_dir($dir) || @mkdir($dir, 0755, true)) {
                $raw = implode("\r\n", array_merge($common, ['To: ' . $toHeader, 'Subject: ' . mailEnc($subject), 'Date: ' . date('r')])) . "\r\n\r\n" . $body;
                $file = $dir . '/' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.eml';
                $result['saved'] = @file_put_contents($file, $raw) !== false;
            }
        }

        $host = (string)mailCfg('MAIL_SMTP_HOST', '');
        $user = trim((string)mailCfg('MAIL_SMTP_USER', ''));
        $pass = (string)mailCfg('MAIL_SMTP_PASS', '');
        if (stripos($host, 'gmail') !== false) {
            $pass = str_replace(' ', '', $pass);   // Google shows app passwords with spaces
        }
        if ($host !== '' && stripos($host, 'gmail') !== false && ($user === '' || $pass === '')) {
            $GLOBALS['mailError'] = 'Fill in MAIL_SMTP_USER and MAIL_SMTP_PASS in config.php.';
        } elseif ($host !== '') {
            $raw = implode("\r\n", array_merge($common, ['To: ' . $toHeader, 'Subject: ' . mailEnc($subject), 'Date: ' . date('r')])) . "\r\n\r\n" . $body;
            $result['sent'] = smtpSend($host, (int)mailCfg('MAIL_SMTP_PORT', 587), (string)mailCfg('MAIL_SMTP_SECURE', 'tls'),
                $user, $pass, $fromAddr, $toEmail, $raw);
        } else {
            $result['sent'] = @mail($toHeader, mailEnc($subject), $body, implode("\r\n", $common));
            if (!$result['sent']) $GLOBALS['mailError'] = 'No mail server is set up (MAIL_SMTP_HOST in config.php).';
        }
    } catch (Throwable $e) {
        error_log('sendMail: ' . $e->getMessage());
    }
    return $result;
}

/** Minimal SMTP client (AUTH LOGIN, optional STARTTLS / SSL). Returns true on success. */
function smtpSend(string $host, int $port, string $secure, string $user, string $pass, string $from, string $to, string $raw): bool {
    $fp = null;
    try {
        $fp = @stream_socket_client(($secure === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port, $errno, $errstr, 10);
        if (!$fp) throw new RuntimeException("connect failed: $errstr");
        stream_set_timeout($fp, 10);
        $read = function () use ($fp): string {
            $out = '';
            while (($line = fgets($fp, 515)) !== false) { $out .= $line; if (strlen($line) < 4 || $line[3] === ' ') break; }
            return $out;
        };
        $cmd = function (string $c, array $ok) use ($fp, $read): string {
            if ($c !== '') fwrite($fp, $c . "\r\n");
            $r = $read();
            if (!in_array(substr($r, 0, 3), $ok, true)) throw new RuntimeException('SMTP said: ' . trim($r));
            return $r;
        };
        $cmd('', ['220']);
        $cmd('EHLO localhost', ['250']);
        if ($secure === 'tls') {
            $cmd('STARTTLS', ['220']);
            if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) throw new RuntimeException('TLS failed');
            $cmd('EHLO localhost', ['250']);
        }
        if ($user !== '') {
            $cmd('AUTH LOGIN', ['334']);
            $cmd(base64_encode($user), ['334']);
            $cmd(base64_encode($pass), ['235']);
        }
        $cmd('MAIL FROM:<' . $from . '>', ['250']);
        $cmd('RCPT TO:<' . $to . '>', ['250', '251']);
        $cmd('DATA', ['354']);
        $data = preg_replace('/^\./m', '..', str_replace(["\r\n", "\r"], "\n", $raw));   // dot-stuffing
        fwrite($fp, str_replace("\n", "\r\n", $data) . "\r\n.\r\n");
        $r = $read();
        if (substr($r, 0, 3) !== '250') throw new RuntimeException('SMTP said: ' . trim($r));
        @fwrite($fp, "QUIT\r\n");
        fclose($fp);
        return true;
    } catch (Throwable $e) {
        $GLOBALS['mailError'] = $e->getMessage();
        error_log('smtpSend: ' . $e->getMessage());
        if (is_resource($fp)) @fclose($fp);
        return false;
    }
}

/** Shared HTML frame for every email. */
function mailFrame(string $heading, string $inner): string {
    return '<div style="font-family:Segoe UI,Arial,sans-serif;max-width:560px;margin:0 auto;color:#1b2420">'
         . '<div style="background:#12302a;color:#fff;padding:16px 20px;border-radius:8px 8px 0 0"><b>Pasar Mini Peringgit Permai</b></div>'
         . '<div style="border:1px solid #dde4e0;border-top:0;padding:20px;border-radius:0 0 8px 8px">'
         . '<h2 style="margin:0 0 12px;font-size:1.2rem">' . mailH($heading) . '</h2>' . $inner
         . '<p style="color:#5b6964;font-size:.85rem;margin-top:20px">This is an automated message. Please do not reply.</p></div></div>';
}

/** Payment confirmation + receipt. Hook name matches what checkout.php already calls. */
function sendPaymentEmail(int $orderId): array {
    global $conn;
    try {
        $st = $conn->prepare("SELECT o.OrderID, o.OrderDate, o.OrderType, o.DeliveryAddress, o.OrderStatus, o.TotalAmount,
                                     c.CustomerName, c.Email, p.PaymentMethod, p.PaymentStatus, p.PaymentReference
                              FROM customerorder o JOIN customer c ON c.CustomerID = o.CustomerID
                              LEFT JOIN payment p ON p.OrderID = o.OrderID WHERE o.OrderID = ? LIMIT 1");
        $st->bind_param('i', $orderId); $st->execute();
        $o = $st->get_result()->fetch_assoc(); $st->close();
        if (!$o) return ['sent' => false, 'saved' => false];

        $st = $conn->prepare("SELECT pr.ProductName, i.Quantity, i.UnitPrice, i.Subtotal FROM orderitem i
                              JOIN product pr ON pr.ProductID = i.ProductID WHERE i.OrderID = ? ORDER BY i.OrderItemID");
        $st->bind_param('i', $orderId); $st->execute();
        $items = $st->get_result()->fetch_all(MYSQLI_ASSOC); $st->close();

        $no = 'PMP-' . str_pad((string)$orderId, 6, '0', STR_PAD_LEFT);
        $ts = strtotime($o['OrderDate']);
        $q  = fn($v) => ($s = rtrim(rtrim((string)$v, '0'), '.')) === '' ? '0' : $s;

        $rowsHtml = ''; $rowsText = '';
        foreach ($items as $i) {
            $rowsHtml .= '<tr><td style="padding:6px 8px;border-bottom:1px solid #eee">' . mailH($i['ProductName']) . '</td>'
                . '<td style="padding:6px 8px;border-bottom:1px solid #eee;text-align:right">' . number_format((float)$i['UnitPrice'], 2) . '</td>'
                . '<td style="padding:6px 8px;border-bottom:1px solid #eee;text-align:right">' . $q($i['Quantity']) . '</td>'
                . '<td style="padding:6px 8px;border-bottom:1px solid #eee;text-align:right">' . number_format((float)$i['Subtotal'], 2) . '</td></tr>';
            $rowsText .= sprintf("- %s  x%s  RM %s\n", $i['ProductName'], $q($i['Quantity']), number_format((float)$i['Subtotal'], 2));
        }
        $total = number_format((float)$o['TotalAmount'], 2);
        $meta  = 'Receipt no: ' . $no . "\nDate: " . date('d M Y', $ts) . '  Time: ' . date('H:i:s', $ts)
               . "\nOrder type: " . $o['OrderType'] . ($o['DeliveryAddress'] ? ' - ' . $o['DeliveryAddress'] : '')
               . "\nPayment: " . ($o['PaymentMethod'] ?? 'N/A') . ' (dummy) - ' . ($o['PaymentStatus'] ?? 'N/A')
               . "\nReference: " . ($o['PaymentReference'] ?? '-');

        $html = mailFrame('Payment received. Thank you, ' . $o['CustomerName'] . '!',
            '<p style="line-height:1.7">' . nl2br(mailH($meta)) . '</p>'
          . '<table style="width:100%;border-collapse:collapse;font-size:.92rem"><tr style="background:#f0f3f1"><th style="text-align:left;padding:6px 8px">Item</th>'
          . '<th style="text-align:right;padding:6px 8px">Price</th><th style="text-align:right;padding:6px 8px">Qty</th><th style="text-align:right;padding:6px 8px">Subtotal</th></tr>'
          . $rowsHtml . '<tr><td colspan="3" style="text-align:right;padding:8px;font-weight:bold">Total (RM)</td><td style="text-align:right;padding:8px;font-weight:bold">' . $total . '</td></tr></table>');
        $text = "Payment received. Thank you, {$o['CustomerName']}!\n\n$meta\n\n$rowsText\nTotal: RM $total\n";

        return sendMail($o['Email'], $o['CustomerName'], 'Your receipt ' . $no . ' - Pasar Mini Peringgit Permai', $html, $text);
    } catch (Throwable $e) {
        error_log('sendPaymentEmail: ' . $e->getMessage());
        return ['sent' => false, 'saved' => false];
    }
}

/** Sent right after a new member registers. */
function sendWelcomeEmail(string $name, string $email): array {
    $html = mailFrame('Welcome, ' . $name . '!', '<p style="line-height:1.7">Your member account is ready. You can now log in to shop, pay, and view your receipts.</p>');
    return sendMail($email, $name, 'Welcome to Pasar Mini Peringgit Permai', $html, "Welcome, $name!\n\nYour member account is ready. You can now log in to shop, pay, and view your receipts.\n");
}

/** Security notice after profile or password changes. */
function sendProfileChangedEmail(string $name, string $email, bool $passwordChanged): array {
    $what = $passwordChanged ? 'profile details and password were' : 'profile details were';
    $html = mailFrame('Your account was updated', '<p style="line-height:1.7">Hi ' . mailH($name) . ', your ' . $what . ' changed on ' . date('d M Y, H:i') . '. If this was not you, please contact the shop right away.</p>');
    return sendMail($email, $name, 'Your account was updated', $html, "Hi $name,\n\nYour $what changed on " . date('d M Y, H:i') . ". If this was not you, please contact the shop right away.\n");
}
