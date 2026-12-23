<?php
// member_login.php - Registered Member login using the unified admin/member layout shell.
require_once __DIR__ . '/member_guard.php';
require_once __DIR__ . '/member_layout.php';
startSecureSession();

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

memberHeader('Member login', '', [], false);
?>
<div class="panel" style="max-width:440px;margin:24px auto">
  <h2>Sign in to your account</h2>
  <p class="muted" style="margin-bottom:14px">Pasar Mini Peringgit Permai</p>
  <?php if ($registered): ?><div class="flash ok" role="status">Account created. Please log in.</div><?php endif; ?>
  <?php if ($error): ?><div class="flash error" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="POST" action="member_login.php?next=<?= e(urlencode($next)) ?>">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <div style="margin-bottom:12px">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" autocomplete="username" required autofocus style="width:100%">
    </div>
    <div style="margin-bottom:12px">
      <label for="password">Password</label>
      <input id="password" name="password" type="password" maxlength="8" autocomplete="current-password" required style="width:100%">
    </div>
    <label class="check" style="display:flex;align-items:center;gap:8px;margin-bottom:14px">
      <input type="checkbox" id="showPw"> Show password
    </label>
    <button class="btn primary" type="submit" style="width:100%">Log in</button>
    <p class="muted" style="margin-top:14px;font-size:.9rem">
      No account yet? <a href="register_user.php?next=<?= e(urlencode($next)) ?>">Register</a> · <a href="index.html">Back to shop</a>
    </p>
  </form>
</div>
<?php memberFooter(['<script>
  document.getElementById("showPw").addEventListener("change", function () {
    document.getElementById("password").type = this.checked ? "text" : "password";
  });
</script>'], false);
