<?php
// register_user.php - Member Registration (public users are sent here from "Checkout").
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/mailer.php';
startSecureSession();

// Where to go after logging in (whitelist: no open redirect)
$next = in_array($_GET['next'] ?? '', ['checkout.php', 'member_shop.php', 'member_dashboard.php'], true) ? $_GET['next'] : 'member_dashboard.php';

$errors = [];
$name = "";
$email = "";
$phone = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!verifyCsrfToken($_POST['csrf'] ?? null)) {
        $errors[] = "Session expired. Please try again.";
    }

    // 1. Validate Name
    if (empty($name) || !preg_match("/^[a-zA-Z\s]{2,60}$/", $name)) {
        $errors[] = "Full Name must be 2-60 letters and spaces only.";
    }

    // 2. Validate Email
    if (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    // 3. Validate Phone Number (Malaysian format)
    if (!preg_match("/^(\+?6?01)[0-9]{8,9}$/", str_replace(['-', ' '], '', $phone)) || strlen($phone) > 15) {
        $errors[] = "Please enter a valid Malaysian phone number (e.g., 0123456789).";
    }

    // 4. Validate Password (6-8 chars, 1 uppercase, 1 digit, 1 special char, no spaces)
    if (strlen($password) < 6 || strlen($password) > 8) {
        $errors[] = "Password must be between 6 and 8 characters.";
    }
    if (!preg_match("/[A-Z]/", $password)) {
        $errors[] = "Password must contain at least 1 uppercase letter.";
    }
    if (!preg_match("/[0-9]/", $password)) {
        $errors[] = "Password must contain at least 1 number.";
    }
    if (!preg_match("/[\W_]/", $password)) {
        $errors[] = "Password must contain at least 1 special character (e.g., @, #, !, $).";
    }
    if (preg_match("/\s/", $password)) {
        $errors[] = "Password must not contain spaces.";
    }
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // 5. Check Duplicate Email & Insert into `customer`
    if (empty($errors)) {
        try {
            $checkStmt = $conn->prepare("SELECT CustomerID FROM customer WHERE Email = ?");
            $checkStmt->bind_param("s", $email);
            $checkStmt->execute();
            $checkStmt->store_result();

            if ($checkStmt->num_rows > 0) {
                $errors[] = "This email is already registered.";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $insertStmt = $conn->prepare(
                    "INSERT INTO customer (CustomerName, Email, PhoneNumber, Password) VALUES (?, ?, ?, ?)"
                );
                $insertStmt->bind_param("ssss", $name, $email, $phone, $hashedPassword);

                if ($insertStmt->execute()) {
                    $insertStmt->close();
                    $checkStmt->close();
                    // Email notification: welcome message (never blocks registration)
                    try { sendWelcomeEmail($name, $email); } catch (Throwable $e) { error_log('email: ' . $e->getMessage()); }
                    header('Location: member_login.php?registered=1&next=' . urlencode($next));
                    exit;
                }
                $insertStmt->close();
            }
            $checkStmt->close();
        } catch (mysqli_sql_exception $e) {
            error_log("Registration DB Error: " . $e->getMessage());
            $errors[] = "A temporary error occurred while creating your account. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Registration | Pasar Mini Peringgit Permai</title>
    <link rel="stylesheet" href="member.css">
</head>
<body class="login-body">
  <section class="login-side" aria-hidden="true">
    <div class="brand-mark">PM</div>
    <h2>Join to check out in seconds.</h2>
    <p>One account for your cart, payments, receipts and order history. Your cart is kept while you register.</p>
  </section>
  <main class="login-main">
    <form class="login-card" id="regForm" method="POST" action="register_user.php?next=<?= e(urlencode($next)) ?>" novalidate>
        <h1>Create account</h1>
        <p class="muted">Already registered? <a href="member_login.php?next=<?= e(urlencode($next)) ?>">Log in</a></p>

        <?php if (!empty($errors)): ?>
            <div class="flash error" role="alert">
                <ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>
        <div class="flash error" id="clientErrors" role="alert" style="display:none"></div>

        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

        <label for="customer_name">Full name</label>
        <input type="text" id="customer_name" name="customer_name" maxlength="60" autocomplete="name" value="<?= e($name) ?>" required>

        <label for="email">Email address</label>
        <input type="email" id="email" name="email" maxlength="100" autocomplete="email" value="<?= e($email) ?>" required>

        <label for="phone">Phone number</label>
        <input type="text" id="phone" name="phone" maxlength="15" placeholder="e.g., 0123456789" autocomplete="tel" value="<?= e($phone) ?>" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" maxlength="8" autocomplete="new-password" required>
        <div class="hint">6-8 characters, 1 uppercase, 1 number, 1 special symbol, no spaces.</div>

        <label for="confirm_password">Confirm password</label>
        <input type="password" id="confirm_password" name="confirm_password" maxlength="8" autocomplete="new-password" required>

        <label class="check"><input type="checkbox" id="showPw"> Show passwords</label>
        <button class="btn block" type="submit">Register</button>
    </form>
  </main>

<script>
document.getElementById("showPw").addEventListener("change", function () {
    var t = this.checked ? "text" : "password";
    document.getElementById("password").type = t;
    document.getElementById("confirm_password").type = t;
});

// Quick feedback in the page (no pop-ups). The server repeats every rule.
document.getElementById("regForm").addEventListener("submit", function (e) {
    var v = function (id) { return document.getElementById(id).value; };
    var m = [], pwd = v("password");
    if (!/^[a-zA-Z\s]{2,60}$/.test(v("customer_name").trim())) m.push("Full name must be 2-60 letters and spaces only.");
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v("email").trim())) m.push("Enter a valid email address.");
    if (!/^(\+?6?01)[0-9]{8,9}$/.test(v("phone").replace(/[-\s]/g, ""))) m.push("Enter a valid Malaysian phone number.");
    if (pwd.length < 6 || pwd.length > 8) m.push("Password must be 6 to 8 characters.");
    if (!/[A-Z]/.test(pwd) || !/[0-9]/.test(pwd) || !/[\W_]/.test(pwd) || /\s/.test(pwd))
        m.push("Password needs 1 uppercase letter, 1 number, 1 special character and no spaces.");
    if (pwd !== v("confirm_password")) m.push("Passwords do not match.");
    var box = document.getElementById("clientErrors");
    if (m.length) {
        e.preventDefault();
        box.textContent = "";
        var ul = document.createElement("ul");
        m.forEach(function (t) { var li = document.createElement("li"); li.textContent = t; ul.appendChild(li); });
        box.appendChild(ul); box.style.display = "block"; box.scrollIntoView({ block: "nearest" });
    } else { box.style.display = "none"; }
});
</script>
</body>
</html>
