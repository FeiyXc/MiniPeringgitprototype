<?php
// Copy this file and name the copy config.php, then edit config.php.
// NEVER upload config.php to GitHub (it will hold your email password).
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');                      // XAMPP default: empty
define('DB_NAME', 'mini_peringgit_db');
define('APP_ENV', 'local');                 // 'production' on live hosting

date_default_timezone_set('Asia/Kuala_Lumpur');

// Email (Gmail). Fill in USER and PASS to send real email.
// MAIL_SMTP_PASS is a Google "App password", NOT your normal Gmail password.
define('MAIL_SMTP_HOST', 'smtp.gmail.com');
define('MAIL_SMTP_PORT', 587);
define('MAIL_SMTP_SECURE', 'tls');
define('MAIL_SMTP_USER', '');               // e.g. 'yourshop@gmail.com'
define('MAIL_SMTP_PASS', '');
define('MAIL_FROM_NAME', 'Pasar Mini Peringgit Permai');
