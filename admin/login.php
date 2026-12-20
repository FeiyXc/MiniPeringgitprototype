<?php
require_once __DIR__ . '/_bootstrap.php';
startSecureSession();

$error = '';
if (($_GET['error'] ?? '') === 'timeout')      $error = 'You were logged out after 15 minutes of inactivity.';
if (($_GET['error'] ?? '') === 'unauthorized') $error = 'Please log in to continue.';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!verifyCsrfToken($_POST['csrf'] ?? null)) {
        $error = 'Session expired. Please try again.';
    } else {
        $row = dbOne($conn, "SELECT AdminID, PasswordHash, FullName FROM admin WHERE Username = ?", 's', [$username]);
        if ($row && password_verify($password, $row['PasswordHash'])) {
            session_regenerate_id(true);            // stop session fixation
            $_SESSION['user_id']       = (int)$row['AdminID'];
            $_SESSION['role']          = 'admin';
            $_SESSION['admin_name']    = $row['FullName'];
            $_SESSION['last_activity'] = time();
            header('Location: index.php');
            exit;
        }
        usleep(600000);                             // slow down password guessing
        $error = 'Wrong username or password.';
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin login | Pasar Mini Peringgit Permai</title>
  <link rel="stylesheet" href="assets/admin.css">
</head>
<body class="login-body">
  <section class="login-side" aria-hidden="true">
    <div class="brand-mark">PM</div>
    <h2>Run the shop from one screen.</h2>
    <p>Manage products and prices, see who has registered, and check daily, weekly and monthly sales.</p>
  </section>
  <main class="login-main">
    <form class="login-card" method="POST" action="login.php">
      <h1>Admin login</h1>
      <p class="muted">Pasar Mini Peringgit Permai</p>
      <?php if ($error): ?><div class="flash error" role="alert"><?= e($error) ?></div><?php endif; ?>
      <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
      <label for="username">Username</label>
      <input id="username" name="username" type="text" autocomplete="username" required autofocus>
      <label for="password">Password</label>
      <input id="password" name="password" type="password" autocomplete="current-password" required>
      <label class="check"><input type="checkbox" id="showPw"> Show password</label>
      <button class="btn primary block" type="submit">Log in</button>
    </form>
  </main>
  <script>
    document.getElementById('showPw').addEventListener('change', function () {
      document.getElementById('password').type = this.checked ? 'text' : 'password';
    });
  </script>
</body>
</html>
