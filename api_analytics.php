<?php
// JSON feed for the dashboard charts. Params: period=daily|weekly|monthly, from=YYYY-MM-DD, to=YYYY-MM-DD
ob_start();
require_once __DIR__ . '/_bootstrap.php';
startSecureSession();
header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(401);
    echo json_encode(['error' => 'Please log in again.']);
    exit;
}

try {
    $period = cleanPeriod($_GET['period'] ?? 'daily');
    $r      = parseRange();
    $expr   = periodExpr($period);
    $live   = "o.OrderStatus <> 'Cancelled' AND o.OrderDate >= ? AND o.OrderDate < ?";   // what counts as a sale
    $t = 'ss'; $p = [$r['start'], $r['end']];

    $k = dbOne($conn, "SELECT COALESCE(SUM(o.TotalAmount),0) AS revenue, COUNT(*) AS orders
                       FROM customerorder o WHERE $live", $t, $p);
    $items = dbOne($conn, "SELECT COALESCE(SUM(oi.Quantity),0) AS qty
                           FROM orderitem oi JOIN customerorder o ON o.OrderID = oi.OrderID WHERE $live", $t, $p);
    $cancelled = dbOne($conn, "SELECT COUNT(*) AS n FROM customerorder o
                               WHERE o.OrderStatus = 'Cancelled' AND o.OrderDate >= ? AND o.OrderDate < ?", $t, $p);
    $prod = dbOne($conn, "SELECT COUNT(*) AS n FROM product WHERE IsAvailable = 1");
    $members = dbOne($conn, "SELECT COUNT(*) AS n FROM customer");
    $lowCount = dbOne($conn, "SELECT COUNT(*) AS n FROM inventory i JOIN product p ON p.ProductID = i.ProductID
                              WHERE i.StockQuantity <= i.LowStockThreshold AND p.IsAvailable = 1");
    $low  = dbAll($conn, "SELECT p.ProductName AS name, p.Unit AS unit, i.StockQuantity AS stock, i.LowStockThreshold AS threshold
                          FROM inventory i JOIN product p ON p.ProductID = i.ProductID
                          WHERE i.StockQuantity <= i.LowStockThreshold AND p.IsAvailable = 1
                          ORDER BY (i.StockQuantity / NULLIF(i.LowStockThreshold,0)) ASC LIMIT 8");

    $trendRows = dbAll($conn, "SELECT $expr AS label, SUM(o.TotalAmount) AS revenue, COUNT(*) AS orders
                               FROM customerorder o WHERE $live GROUP BY label ORDER BY label", $t, $p);

    $cats = dbAll($conn, "SELECT c.CategoryName AS name, SUM(oi.Subtotal) AS revenue
                          FROM orderitem oi
                          JOIN customerorder o ON o.OrderID = oi.OrderID
                          JOIN product p  ON p.ProductID  = oi.ProductID
                          JOIN category c ON c.CategoryID = p.CategoryID
                          WHERE $live GROUP BY c.CategoryID, c.CategoryName ORDER BY revenue DESC", $t, $p);

    $top = dbAll($conn, "SELECT p.ProductName AS name, SUM(oi.Quantity) AS qty, SUM(oi.Subtotal) AS revenue
                         FROM orderitem oi
                         JOIN customerorder o ON o.OrderID = oi.OrderID
                         JOIN product p ON p.ProductID = oi.ProductID
                         WHERE $live GROUP BY p.ProductID, p.ProductName ORDER BY revenue DESC LIMIT 8", $t, $p);

    $status = dbAll($conn, "SELECT o.OrderStatus AS status, COUNT(*) AS n
                            FROM customerorder o WHERE o.OrderDate >= ? AND o.OrderDate < ?
                            GROUP BY o.OrderStatus ORDER BY n DESC", $t, $p);

    $recent = dbAll($conn, "SELECT o.OrderID AS id, o.OrderDate AS date, c.CustomerName AS customer, o.OrderStatus AS status, o.TotalAmount AS total
                            FROM customerorder o JOIN customer c ON c.CustomerID = o.CustomerID
                            ORDER BY o.OrderDate DESC, o.OrderID DESC LIMIT 6");

    $orders = (int)$k['orders'];
$orders = (int)$k['orders'];
    $payload = json_encode([
        'range'  => ['from' => $r['from'], 'to' => $r['to'], 'period' => $period],
        'kpi'    => [
            'revenue'   => round((float)$k['revenue'], 2),
            'orders'    => $orders,
            'avg_order' => $orders ? round((float)$k['revenue'] / $orders, 2) : 0,
            'items'     => round((float)$items['qty'], 3),
            'cancelled' => (int)$cancelled['n'],
            'products'  => (int)$prod['n'],
            'members'   => (int)$members['n'],
            'low_stock' => (int)$lowCount['n'],
        ],
        'trend'      => array_map(fn($x) => ['label' => $x['label'], 'revenue' => (float)$x['revenue'], 'orders' => (int)$x['orders']], $trendRows),
        'categories' => array_map(fn($x) => ['name' => $x['name'], 'revenue' => (float)$x['revenue']], $cats),
        'top'        => array_map(fn($x) => ['name' => $x['name'], 'qty' => (float)$x['qty'], 'revenue' => (float)$x['revenue']], $top),
        'status'     => array_map(fn($x) => ['status' => $x['status'], 'n' => (int)$x['n']], $status),
        'recent'     => array_map(fn($x) => ['id' => (int)$x['id'], 'date' => $x['date'], 'customer' => $x['customer'], 'status' => $x['status'], 'total' => (float)$x['total']], $recent),
        'low_stock'  => array_map(fn($x) => ['name' => $x['name'], 'unit' => $x['unit'], 'stock' => (float)$x['stock'], 'threshold' => (float)$x['threshold']], $low),
    ], JSON_UNESCAPED_UNICODE);
    ob_end_clean();
    echo $payload;
} catch (mysqli_sql_exception $ex) {
    error_log('api_analytics error: ' . $ex->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Could not load analytics. Check that 01_admin_schema.sql has been run.']);
}
