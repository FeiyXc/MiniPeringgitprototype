<?php
// member_login.php - Registered Member login (after success: ?next= page, default dashboard).
require_once __DIR__ . '/member_guard.php';
startSecureSession();

// Only allow redirects to these pages (no open redirect).
$allowedNext = ['checkout.php', 'member_dashboard.php', 'member_shop.php', 'history.php', 'profile.php'];
$next = in_array($_GET['next'] ?? '', $allowedNext, true) ? $_GET['next'] : 'member_dashboard.php';

$error = '';
if (($_GET['error'] ?? '') === 'timeout') $error = 'You were logged out after 30 minutes of inactivity.';
$registered = ($_GET['registered'] ?? '') === '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if (!verifyCsrfToken($_POST['csrf'] ?? null)) {
        $error = 'Session expired. Please try again.';
    } else {
        $row = memOne($conn, "SELECT CustomerID, CustomerName, Password FROM customer WHERE Email = ?", 's', [$email]);
        if ($row && password_verify($pass, $row['Password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']       = (int)$row['CustomerID'];
            $_SESSION['role']          = 'member';
            $_SESSION['member_name']   = $row['CustomerName'];
            $_SESSION['last_activity'] = time();
            header('Location: ' . $next);
            exit;
        }
        usleep(600000);
        $error = 'Wrong email or password.';
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Member login | Pasar Mini Peringgit Permai</title>
  <link rel="stylesheet" href="member.css">
</head>
<body class="login-body">
  <section class="login-side" aria-hidden="true">
    <div class="brand-mark">PM</div>
    <h2>Fresh from the market, to your door.</h2>
    <p>Log in to shop, pay, and keep every receipt and order in one place.</p>
  </section>
  <main class="login-main">
    <form class="login-card" method="POST" action="member_login.php?next=<?= e(urlencode($next)) ?>">
      <h1>Member login</h1>
      <p class="muted">Pasar Mini Peringgit Permai</p>
      <?php if ($registered): ?><div class="flash ok" role="status">Account created. Please log in.</div><?php endif; ?>
      <?php if ($error): ?><div class="flash error" role="alert"><?= e($error) ?></div><?php endif; ?>
      <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" autocomplete="username" required autofocus>
      <label for="password">Password</label>
      <input id="password" name="password" type="password" maxlength="8" autocomplete="current-password" required>
      <label class="check"><input type="checkbox" id="showPw"> Show password</label>
      <button class="btn block" type="submit">Log in</button>
      <p class="hint" style="margin-top:14px">No account yet? <a href="register_user.php?next=<?= e(urlencode($next)) ?>">Register</a> · <a href="index.html">Back to shop</a></p>
    </form>
  </main>
  <script>
    document.getElementById('showPw').addEventListener('change', function () {
      document.getElementById('password').type = this.checked ? 'text' : 'password';
    });
  </script>
</body>
</html>
