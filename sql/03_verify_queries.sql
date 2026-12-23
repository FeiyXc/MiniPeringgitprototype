-- 03_verify_queries.sql  — for the 18 Dec "verify chart data" task.
-- Run these in phpMyAdmin, then compare with the dashboard / report for the SAME dates.
-- Change the two dates in every query (or run SET first).
SET @from = '2026-11-19', @to = '2026-12-18';    -- inclusive dates
SET @start = CONCAT(@from, ' 00:00:00'), @end = DATE_ADD(@to, INTERVAL 1 DAY);

-- A. KPI cards: Revenue + Orders (cancelled orders are excluded from revenue)
SELECT COALESCE(SUM(TotalAmount),0) AS revenue, COUNT(*) AS orders, ROUND(AVG(TotalAmount),2) AS avg_order
FROM customerorder WHERE OrderStatus <> 'Cancelled' AND OrderDate >= @start AND OrderDate < @end;

-- B. Daily trend chart (one row per bar)
SELECT DATE(OrderDate) AS day, SUM(TotalAmount) AS revenue, COUNT(*) AS orders
FROM customerorder WHERE OrderStatus <> 'Cancelled' AND OrderDate >= @start AND OrderDate < @end
GROUP BY day ORDER BY day;

-- C. Revenue by category (doughnut)
SELECT c.CategoryName, SUM(oi.Subtotal) AS revenue
FROM orderitem oi JOIN customerorder o ON o.OrderID = oi.OrderID
JOIN product p ON p.ProductID = oi.ProductID JOIN category c ON c.CategoryID = p.CategoryID
WHERE o.OrderStatus <> 'Cancelled' AND o.OrderDate >= @start AND o.OrderDate < @end
GROUP BY c.CategoryID, c.CategoryName ORDER BY revenue DESC;

-- D. Top products (horizontal bars)
SELECT p.ProductName, SUM(oi.Quantity) AS qty, SUM(oi.Subtotal) AS revenue
FROM orderitem oi JOIN customerorder o ON o.OrderID = oi.OrderID JOIN product p ON p.ProductID = oi.ProductID
WHERE o.OrderStatus <> 'Cancelled' AND o.OrderDate >= @start AND o.OrderDate < @end
GROUP BY p.ProductID, p.ProductName ORDER BY revenue DESC LIMIT 8;

-- E. Orders by status (pie)
SELECT OrderStatus, COUNT(*) AS n FROM customerorder
WHERE OrderDate >= @start AND OrderDate < @end GROUP BY OrderStatus;

-- F. Data-integrity checks: every query below should return ZERO rows
-- F1. Order total differs from the sum of its items
SELECT o.OrderID, o.TotalAmount, SUM(oi.Subtotal) AS items_total
FROM customerorder o JOIN orderitem oi ON oi.OrderID = o.OrderID
GROUP BY o.OrderID, o.TotalAmount HAVING ABS(o.TotalAmount - SUM(oi.Subtotal)) > 0.01;
-- F2. Item subtotal differs from quantity x unit price
SELECT OrderItemID, Quantity, UnitPrice, Subtotal FROM orderitem WHERE ABS(Subtotal - ROUND(Quantity * UnitPrice, 2)) > 0.01;
-- F3. Selling price differs from cost x (1 + markup)
SELECT ProductID, ProductName, CostPrice, MarkupPercentage, SellingPrice FROM product
WHERE ABS(SellingPrice - ROUND(CostPrice * (1 + MarkupPercentage/100), 2)) > 0.01;
-- F4. Orders with no items
SELECT o.OrderID FROM customerorder o LEFT JOIN orderitem oi ON oi.OrderID = o.OrderID WHERE oi.OrderID IS NULL;
