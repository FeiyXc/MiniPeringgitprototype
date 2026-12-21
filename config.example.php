<?php
// Copy this file to config.php on your laptop (XAMPP) or live host File Manager.
// NEVER upload config.php to GitHub!
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'mini_peringgit_db');
define('APP_ENV', 'local'); // Change to 'production' on live hosting

// ---- Email notifications (mailer.php) ----
// 'local' mode also saves a copy of every email in mail_outbox/ for demos.
define('MAIL_FROM', 'no-reply@pasarmini.local');
define('MAIL_FROM_NAME', 'Pasar Mini Peringgit Permai');
// To really send mail, fill these in. Gmail example: smtp.gmail.com, 587, 'tls',
// your Gmail address, and an App Password (Google Account > Security > App passwords).
// Leave MAIL_SMTP_HOST empty to use PHP's mail() instead.
define('MAIL_SMTP_HOST', '');
define('MAIL_SMTP_PORT', 587);
define('MAIL_SMTP_SECURE', 'tls');   // 'tls' (port 587), 'ssl' (port 465) or ''
define('MAIL_SMTP_USER', '');
define('MAIL_SMTP_PASS', '');
