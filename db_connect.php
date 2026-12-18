<?php
require_once __DIR__ . '/config.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('DB Connection Error: ' . $e->getMessage());
    http_response_code(500);
    if (defined('APP_ENV') && APP_ENV === 'local') {
        die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
    }
    die('Sorry, a temporary server error occurred. Please try again later.');
}
