<?php
// Admin-only: send a test email so you can confirm real email sending works before the demo.
require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/_layout.php';
require_once __DIR__ . '/../mailer.php';
requireRole(['admin']);

if (!function_exists('appUrl')) {
    function appUrl(string $path = ''): string {
        $base = defined('APP_URL') ? rtrim((string)APP_URL, '/') : 'http://localhost/MiniPeringgitprototype';
        return $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('mailLastError')) {
    function mailLastError(): string {
        $err = error_get_last();
        return $err['message'] ?? '';
    }
}

$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf'] ?? null)) {
        flash('error', 'Session expired. Please try again.');
        header('Location: test_email.php'); exit;
    }
    $to = trim($_POST['to'] ?? '');
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        $result = ['error', 'Enter a valid email address.'];
    } else {
        $html = mailFrame('Test email', '<p style="line-height:1.7">If you can read this, email sending from Pasar Mini Peringgit Permai works.<br>Sent ' . mailH(date('d M Y, H:i:s')) . '.</p>');
        $r = sendMail($to, '', 'Test email - Pasar Mini Peringgit Permai', $html, "If you can read this, email sending works.\nSent " . date('d M Y, H:i:s') . "\n");
        if ($r['sent'])      $result = ['success', 'Sent to ' . $to . '. Check the inbox (and spam folder).'];
        elseif ($r['saved']) $result = ['info', 'Not sent: ' . (mailLastError() ?: 'no mail server is set up') . ' A test copy was saved in mail_outbox/ (local mode).'];
        else                 $result = ['error', 'Not sent: ' . (mailLastError() ?: 'unknown problem. Check the PHP error log.')];
    }
}

$host = (string)mailCfg('MAIL_SMTP_HOST', '');
$transport = $host !== '' ? 'SMTP: ' . $host . ':' . (int)mailCfg('MAIL_SMTP_PORT', 587) . ' (' . ((string)mailCfg('MAIL_SMTP_SECURE', 'tls') ?: 'no encryption') . ')' : "PHP mail() (no SMTP host set)";

adminHeader('Email test', 'email');
?>
<?php if ($result): ?><div class="flash <?= e($result[0]) ?>" role="status"><?= e($result[1]) ?></div><?php endif; ?>
<div class="panel" style="max-width:640px">
  <div class="panel-head"><h2>Current email settings</h2></div>
  <table>
    <tr><th>Sending method</th><td><?= e($transport) ?></td></tr>
    <tr><th>SMTP login</th><td><?= (string)mailCfg('MAIL_SMTP_USER', '') !== '' ? e((string)mailCfg('MAIL_SMTP_USER')) . ' (password hidden)' : '<span class="muted">not set</span>' ?></td></tr>
    <tr><th>Sender address</th><td><?= e((string)mailCfg('MAIL_FROM', 'no-reply@pasarmini.local')) ?></td></tr>
    <tr><th>Links in emails point to</th><td><?= e(appUrl()) ?></td></tr>
    <tr><th>Save copies to mail_outbox/</th><td><?= mailCfg('APP_ENV', 'production') === 'local' ? 'Yes (local mode)' : 'No' ?></td></tr>
  </table>
  <form method="POST" action="test_email.php" style="margin-top:18px">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <label for="to" style="display:block;font-weight:600;font-size:.88rem;margin-bottom:4px">Send a test email to</label>
    <input id="to" name="to" type="email" required placeholder="your.real.email@gmail.com">
    <div class="toolbar" style="margin:14px 0 0"><button class="btn primary" type="submit">Send test email</button></div>
  </form>
</div>
<?php adminFooter();
