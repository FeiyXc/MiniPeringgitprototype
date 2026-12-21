<?php
// member_guard.php - shared setup for every Registered Member page (Member 3).
// Uses the team's security.php (session, e(), CSRF) and db_connect.php ($conn).
//
// CONTRACT WITH MEMBER 2 (login): after a successful member login, set
//   $_SESSION['user_id']     = (int)CustomerID
//   $_SESSION['role']        = 'member'
//   $_SESSION['member_name'] = CustomerName
//   $_SESSION['last_activity'] = time();
// (member_login.php below is a stop-gap that does exactly that.)
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/mailer.php';          // email notifications (sendPaymentEmail, ...)

// Safe fallbacks: some hosts ship PHP without the mbstring extension.
if (!function_exists('mb_strtoupper')) { function mb_strtoupper(string $s): string { return strtoupper($s); } }
if (!function_exists('mb_substr'))     { function mb_substr(string $s, int $start, ?int $len = null): string { return $len === null ? substr($s, $start) : substr($s, $start, $len); } }
if (!function_exists('mb_strlen'))     { function mb_strlen(string $s): int { return strlen($s); } }

/** Run a prepared SELECT and return all rows. */
function memAll(mysqli $conn, string $sql, string $types = '', array $params = []): array {
    $st = $conn->prepare($sql);
    if ($types !== '') { $st->bind_param($types, ...$params); }
    $st->execute();
    $rows = $st->get_result()->fetch_all(MYSQLI_ASSOC);
    $st->close();
    return $rows;
}

/** First row or null. */
function memOne(mysqli $conn, string $sql, string $types = '', array $params = []): ?array {
    return memAll($conn, $sql, $types, $params)[0] ?? null;
}

/** Only logged-in Registered Members get past this line. Returns the CustomerID. */
function requireMember(): int {
    startSecureSession();
    $timeout = 1800; // 30 minutes idle
    $next = 'member_login.php?next=' . urlencode(basename($_SERVER['SCRIPT_NAME'] ?? ''));

    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
        session_unset();
        session_destroy();
        header('Location: member_login.php?error=timeout');
        exit;
    }
    if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'member') {
        header('Location: ' . $next);
        exit;
    }
    $_SESSION['last_activity'] = time();
    return (int)$_SESSION['user_id'];
}

/** Same password rules as register_user.php. Returns a list of problems (empty = OK). */
function passwordProblems(string $pwd): array {
    $p = [];
    if (strlen($pwd) < 6 || strlen($pwd) > 8) $p[] = 'Password must be 6 to 8 characters.';
    if (!preg_match('/[A-Z]/', $pwd))         $p[] = 'Password needs at least 1 uppercase letter.';
    if (!preg_match('/[0-9]/', $pwd))         $p[] = 'Password needs at least 1 number.';
    if (!preg_match('/[\W_]/', $pwd))         $p[] = 'Password needs at least 1 special character.';
    if (preg_match('/\s/', $pwd))             $p[] = 'Password must not contain spaces.';
    return $p;
}

/** Money helpers: do the arithmetic in whole cents, never in floats. */
function toCents($decimal): int { return (int)round(((float)$decimal) * 100); }
function rm(int $cents): string { return number_format($cents / 100, 2, '.', ','); }

/** DECIMAL(10,3) quantity -> "2" or "0.5". */
function qtyFmt($q): string {
    $s = rtrim(rtrim((string)$q, '0'), '.');
    return $s === '' ? '0' : $s;
}

function receiptNo(int $orderId): string { return 'PMP-' . str_pad((string)$orderId, 6, '0', STR_PAD_LEFT); }
