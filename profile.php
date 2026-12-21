<?php
// profile.php - Registered Member edits their own details (and optionally password).
// Validation rules mirror register_user.php.
require_once __DIR__ . '/member_guard.php';
require_once __DIR__ . '/member_layout.php';
$customerId = requireMember();

$errors = [];
$ok = false;

$me = memOne($conn, "SELECT CustomerName, Email, PhoneNumber FROM customer WHERE CustomerID = ?", 'i', [$customerId]);
if (!$me) { header('Location: member_logout.php'); exit; }

$name  = $me['CustomerName'];
$email = $me['Email'];
$phone = $me['PhoneNumber'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf'] ?? null)) {
        $errors[] = 'Session expired. Please try again.';
    }

    $name    = trim($_POST['customer_name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!preg_match('/^[a-zA-Z\s]{2,60}$/', $name)) {
        $errors[] = 'Full name must be 2-60 letters and spaces only.';
    }
    if (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (!preg_match('/^(\+?6?01)[0-9]{8,9}$/', str_replace(['-', ' '], '', $phone)) || strlen($phone) > 15) {
        $errors[] = 'Please enter a valid Malaysian phone number (e.g., 0123456789).';
    }

    $changePassword = ($new !== '' || $confirm !== '');
    if ($changePassword) {
        $row = memOne($conn, "SELECT Password FROM customer WHERE CustomerID = ?", 'i', [$customerId]);
        if (!$row || !password_verify($current, $row['Password'])) {
            $errors[] = 'Current password is incorrect.';
        }
        $errors = array_merge($errors, passwordProblems($new));
        if ($new !== $confirm) $errors[] = 'New passwords do not match.';
    }

    if (!$errors) {
        $dup = memOne($conn, "SELECT CustomerID FROM customer WHERE Email = ? AND CustomerID <> ?", 'si', [$email, $customerId]);
        if ($dup) $errors[] = 'That email is already registered to another account.';
    }

    if (!$errors) {
        try {
            if ($changePassword) {
                $hash = password_hash($new, PASSWORD_DEFAULT);
                $st = $conn->prepare("UPDATE customer SET CustomerName=?, Email=?, PhoneNumber=?, Password=? WHERE CustomerID=?");
                $st->bind_param('ssssi', $name, $email, $phone, $hash, $customerId);
            } else {
                $st = $conn->prepare("UPDATE customer SET CustomerName=?, Email=?, PhoneNumber=? WHERE CustomerID=?");
                $st->bind_param('sssi', $name, $email, $phone, $customerId);
            }
            $st->execute();
            $st->close();
            $_SESSION['member_name'] = $name;
            if ($changePassword) session_regenerate_id(true);
            $ok = true;
            try { sendProfileChangedEmail($name, $email, $changePassword); } catch (Throwable $e) { error_log('email: ' . $e->getMessage()); }
        } catch (mysqli_sql_exception $e) {
            error_log('profile.php: ' . $e->getMessage());
            $errors[] = 'Could not save your changes. Please try again.';
        }
    }
}

memberHeader('Edit profile', 'profile');
?>
<h1>Edit profile</h1>
<div class="card" style="max-width:520px">
  <?php if ($ok): ?><div class="flash ok">Profile updated.</div><?php endif; ?>
  <?php if ($errors): ?>
    <div class="flash error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>

  <form method="POST" action="profile.php" id="profileForm" novalidate>
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

    <label for="customer_name">Full name</label>
    <input id="customer_name" name="customer_name" value="<?= e($name) ?>" maxlength="60" required>

    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?= e($email) ?>" maxlength="100" required>

    <label for="phone">Phone number</label>
    <input id="phone" name="phone" value="<?= e($phone) ?>" maxlength="15" required>

    <h2>Change password <span class="muted" style="font-weight:normal">(optional)</span></h2>
    <label for="current_password">Current password</label>
    <input id="current_password" name="current_password" type="password" maxlength="8" autocomplete="current-password">
    <label for="new_password">New password</label>
    <input id="new_password" name="new_password" type="password" maxlength="8" autocomplete="new-password">
    <div class="hint">6-8 chars, 1 uppercase, 1 number, 1 special symbol, no spaces.</div>
    <label for="confirm_password">Confirm new password</label>
    <input id="confirm_password" name="confirm_password" type="password" maxlength="8" autocomplete="new-password">

    <button class="btn" type="submit">Save changes</button>
  </form>
</div>

<script>
// Client-side check for quick feedback; the server repeats every rule.
document.getElementById('profileForm').addEventListener('submit', function (e) {
  const msgs = [];
  const v = id => document.getElementById(id).value;
  if (!/^[a-zA-Z\s]{2,60}$/.test(v('customer_name').trim())) msgs.push('Full name must be 2-60 letters and spaces only.');
  if (!/^(\+?6?01)[0-9]{8,9}$/.test(v('phone').replace(/[-\s]/g, ''))) msgs.push('Enter a valid Malaysian phone number.');
  const np = v('new_password'), cp = v('confirm_password');
  if (np || cp) {
    if (!v('current_password')) msgs.push('Enter your current password to change it.');
    if (np.length < 6 || np.length > 8) msgs.push('New password must be 6 to 8 characters.');
    if (!/[A-Z]/.test(np) || !/[0-9]/.test(np) || !/[\W_]/.test(np) || /\s/.test(np))
      msgs.push('New password needs 1 uppercase, 1 number, 1 special character and no spaces.');
    if (np !== cp) msgs.push('New passwords do not match.');
  }
  if (msgs.length) { e.preventDefault(); alert(msgs.join('\n')); }
});
</script>
<?php memberFooter();
