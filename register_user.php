<?php
require_once __DIR__ . '/db_connect.php';

$errors = [];
$success = "";
$name = "";
$email = "";
$phone = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // 1. Validate Name
    if (empty($name) || !preg_match("/^[a-zA-Z\s]{2,60}$/", $name)) {
        $errors[] = "Full Name must be 2-60 letters and spaces only.";
    }

    // 2. Validate Email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    // 3. Validate Phone Number (Malaysian format)
    if (!preg_match("/^(\+?6?01)[0-9]{8,9}$/", str_replace(['-', ' '], '', $phone))) {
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
                    $success = "Registration successful! You can now log in.";
                    $name = $email = $phone = "";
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
    <title>Member Registration - Pasar Mini Peringgit Permai</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f8; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h2 { margin-top: 0; color: #2c3e50; text-align: center; }
        label { display: block; margin-top: 12px; font-weight: bold; font-size: 14px; }
        input { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .hint { font-size: 12px; color: #666; margin-top: 4px; }
        button { width: 100%; padding: 12px; background-color: #27ae60; color: white; border: none; border-radius: 4px; font-size: 16px; margin-top: 20px; cursor: pointer; }
        button:hover { background-color: #219150; }
        .error-box { background: #fdecea; color: #b71c1c; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px; }
        .success-box { background: #e8f5e9; color: #1b5e20; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px; }
    </style>
</head>
<body>

<div class="card">
    <h2>Create Account</h2>

    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <ul style="margin: 0; padding-left: 20px;">
                <?php foreach ($errors as $err): ?>
                    <li><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success-box"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form id="regForm" method="POST" action="register_user.php" onsubmit="return validateForm()">
        <label for="customer_name">Full Name</label>
        <input type="text" id="customer_name" name="customer_name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>" required>

        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" required>

        <label for="phone">Phone Number</label>
        <input type="text" id="phone" name="phone" placeholder="e.g., 0123456789" value="<?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?>" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" maxlength="8" required>
        <div class="hint">6-8 chars, 1 uppercase, 1 number, 1 special symbol, no spaces.</div>

        <label for="confirm_password">Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password" maxlength="8" required>

        <button type="submit">Register</button>
    </form>
</div>

<script>
function validateForm() {
    const pwd = document.getElementById("password").value;
    const confirmPwd = document.getElementById("confirm_password").value;

    if (pwd.length < 6 || pwd.length > 8) {
        alert("Password must be 6 to 8 characters long.");
        return false;
    }
    if (!/[A-Z]/.test(pwd) || !/[0-9]/.test(pwd) || !/[\W_]/.test(pwd) || /\s/.test(pwd)) {
        alert("Password must include 1 uppercase letter, 1 number, 1 special character, and no spaces.");
        return false;
    }
    if (pwd !== confirmPwd) {
        alert("Passwords do not match.");
        return false;
    }
    return true;
}
</script>

</body>
</html>
