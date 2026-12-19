<?php
// Returns all available products as JSON for the public storefront (index.html).
// Output: [{ "id", "name", "price", "unit", "image", "category_name" }, ...]
require_once __DIR__ . '/db_connect.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $sql = "SELECT p.ProductID     AS id,
                   p.ProductName   AS name,
                   p.SellingPrice  AS price,
                   p.Unit          AS unit,
                   p.ImageURL      AS image,
                   c.CategoryName  AS category_name
            FROM product p
            JOIN category c ON c.CategoryID = p.CategoryID
            WHERE p.IsAvailable = 1
            ORDER BY c.CategoryName, p.ProductName";

    $result = $conn->query($sql);
    echo json_encode($result->fetch_all(MYSQLI_ASSOC), JSON_UNESCAPED_UNICODE);
} catch (mysqli_sql_exception $e) {
    error_log('get_products.php error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Could not load products.']);
}
