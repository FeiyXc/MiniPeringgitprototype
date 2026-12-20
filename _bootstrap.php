<<?php
// Shared setup for every admin page: DB, security helpers, small utilities.
require_once __DIR__ . '/../security.php';
require_once __DIR__ . '/../db_connect.php';   // gives us $conn (mysqli)

/** Run a prepared SELECT and return all rows. */
function dbAll(mysqli $conn, string $sql, string $types = '', array $params = []): array {
    $st = $conn->prepare($sql);
    if ($types !== '') { $st->bind_param($types, ...$params); }
    $st->execute();
    $rows = $st->get_result()->fetch_all(MYSQLI_ASSOC);
    $st->close();
    return $rows;
}

/** First row (or null). */
function dbOne(mysqli $conn, string $sql, string $types = '', array $params = []): ?array {
    $rows = dbAll($conn, $sql, $types, $params);
    return $rows[0] ?? null;
}

function validDate(?string $d): ?string {
    if ($d === null) return null;
    $dt = DateTime::createFromFormat('Y-m-d', $d);
    return ($dt && $dt->format('Y-m-d') === $d) ? $d : null;
}

/** Date range from ?from=&to= (defaults: last 30 days). Returns raw dates + SQL bounds [start, end). */
function parseRange(): array {
    $to   = validDate($_GET['to'] ?? null)   ?? date('Y-m-d');
    $from = validDate($_GET['from'] ?? null) ?? date('Y-m-d', strtotime('-29 days'));
    if ($from > $to) { [$from, $to] = [$to, $from]; }
    return [
        'from'  => $from,
        'to'    => $to,
        'start' => $from . ' 00:00:00',
        'end'   => date('Y-m-d 00:00:00', strtotime($to . ' +1 day')),
    ];
}

/** Whitelisted period → SQL expression (safe to interpolate: only these 3 strings ever reach SQL). */
function periodExpr(string $period, string $col = 'o.OrderDate'): string {
    switch ($period) {
        case 'weekly':  return "DATE_SUB(DATE($col), INTERVAL WEEKDAY($col) DAY)";   // Monday of that week
        case 'monthly': return "DATE_FORMAT($col, '%Y-%m')";
        default:        return "DATE($col)";
    }
}
function cleanPeriod(?string $p): string {
    return in_array($p, ['daily', 'weekly', 'monthly'], true) ? $p : 'daily';
}

/** One-time flash messages (shown after a redirect). */
function flash(string $type, string $msg): void {
    startSecureSession();
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}
function takeFlash(): ?array {
    startSecureSession();
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function money($n): string { return number_format((float)$n, 2); }
