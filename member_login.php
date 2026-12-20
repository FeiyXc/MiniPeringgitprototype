<?php
// member_login.php - STOP-GAP so Member 3 pages can be tested.
// Member 2 owns the real member login: keep their file if you prefer, as long as it
// sets the same session keys (see member_guard.php) and redirects to ?next= after login.
require_once __DIR__ . '/member_guard.php';
startSecureSession();

// Only allow redirects to these pages (no open redirect).
$allowedNext = ['checkout.php', 'member_dashboard.php', 'history.php', 'profile.php'];
$next = in_array($_GET['next'] ?? '', $allowedNext, true) ? $_GET['next'] : 'member_dashboard.php';

$error = '';
if (($_GET['error'] ?? '') === 'timeout') $error = 'You were logged out after 30 minutes of inactivity.';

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
<body>
<main class="m-main">
  <form class="card narrow" method="POST" action="member_login.php?next=<?= e(urlencode($next)) ?>">
    <h1>Member login</h1>
    <?php if ($error): ?><div class="flash error"><?= e($error) ?></div><?php endif; ?>
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <label for="email">Email</label>
    <input id="email" name="email" type="email" autocomplete="username" required autofocus>
    <label for="password">Password</label>
    <input id="password" name="password" type="password" maxlength="8" autocomplete="current-password" required>
    <button class="btn" type="submit">Log in</button>
    <p class="hint" style="margin-top:14px">No account yet? <a href="register_user.php">Register</a></p>
  </form>
</main>
</body>
</html>
