-- 02_demo_data.sql  (OPTIONAL: sample data so the charts have something to show)
-- Run AFTER 01_admin_schema.sql, on an empty product/order set. RUN ONCE (re-running would duplicate order items and payments).
-- Demo members (log in with email + password Demo@123): aisyah@example.com, weiming@example.com, kumar@example.com, nurul@example.com, meiling@example.com
-- Order dates are relative to NOW(), so the last 90 days always look populated.

INSERT IGNORE INTO `category` (`CategoryID`,`CategoryName`,`Description`) VALUES (1,'Fresh Fish & Poultry','Daily wet-market fish, chicken, and organic chicken');
INSERT IGNORE INTO `category` (`CategoryID`,`CategoryName`,`Description`) VALUES (2,'Vegetables','Fresh local greens and produce');
INSERT IGNORE INTO `category` (`CategoryID`,`CategoryName`,`Description`) VALUES (3,'Kuih-Muih & Ready Meals','Unbarcoded daily snacks and ready meals');
INSERT IGNORE INTO `category` (`CategoryID`,`CategoryName`,`Description`) VALUES (4,'Daily Essentials','Household and dry grocery items');
INSERT IGNORE INTO `product` (`ProductID`,`CategoryID`,`AdminID`,`ProductName`,`CostPrice`,`MarkupPercentage`,`SellingPrice`,`Unit`,`IsAvailable`) VALUES (1,1,1,'Ikan Kembung',11.00,25.00,13.75,'kg',1);
INSERT IGNORE INTO `inventory` (`ProductID`,`StockQuantity`,`LowStockThreshold`) VALUES (1,40.000,8.000);
INSERT IGNORE INTO `product` (`ProductID`,`CategoryID`,`AdminID`,`ProductName`,`CostPrice`,`MarkupPercentage`,`SellingPrice`,`Unit`,`IsAvailable`) VALUES (2,1,1,'Whole Chicken',8.50,20.00,10.20,'kg',1);
INSERT IGNORE INTO `inventory` (`ProductID`,`StockQuantity`,`LowStockThreshold`) VALUES (2,60.000,10.000);
INSERT IGNORE INTO `product` (`ProductID`,`CategoryID`,`AdminID`,`ProductName`,`CostPrice`,`MarkupPercentage`,`SellingPrice`,`Unit`,`IsAvailable`) VALUES (3,1,1,'Organic Chicken',14.00,25.00,17.50,'kg',1);
INSERT IGNORE INTO `inventory` (`ProductID`,`StockQuantity`,`LowStockThreshold`) VALUES (3,25.000,6.000);
INSERT IGNORE INTO `product` (`ProductID`,`CategoryID`,`AdminID`,`ProductName`,`CostPrice`,`MarkupPercentage`,`SellingPrice`,`Unit`,`IsAvailable`) VALUES (4,1,1,'Udang Putih',22.00,25.00,27.50,'kg',1);
INSERT IGNORE INTO `inventory` (`ProductID`,`StockQuantity`,`LowStockThreshold`) VALUES (4,4.000,6.000);
INSERT IGNORE INTO `product` (`ProductID`,`CategoryID`,`AdminID`,`ProductName`,`CostPrice`,`MarkupPercentage`,`SellingPrice`,`Unit`,`IsAvailable`) VALUES (5,2,1,'Kangkung',1.20,40.00,1.68,'bundle',1);
INSERT IGNORE INTO `inventory` (`ProductID`,`StockQuantity`,`LowStockThreshold`) VALUES (5,80.000,15.000);
INSERT IGNORE INTO `product` (`ProductID`,`CategoryID`,`AdminID`,`ProductName`,`CostPrice`,`MarkupPercentage`,`SellingPrice`,`Unit`,`IsAvailable`) VALUES (6,2,1,'Sawi',1.50,40.00,2.10,'bundle',1);
INSERT IGNORE INTO `inventory` (`ProductID`,`StockQuantity`,`LowStockThreshold`) VALUES (6,70.000,15.000);
INSERT IGNORE INTO `product` (`ProductID`,`CategoryID`,`AdminID`,`ProductName`,`CostPrice`,`MarkupPercentage`,`SellingPrice`,`Unit`,`IsAvailable`) VALUES (7,2,1,'Tomato',4.50,30.00,5.85,'kg',1);
INSERT IGNORE INTO `inventory` (`ProductID`,`StockQuantity`,`LowStockThreshold`) VALUES (7,30.000,8.000);
INSERT IGNORE INTO `product` (`ProductID`,`CategoryID`,`AdminID`,`ProductName`,`CostPrice`,`MarkupPercentage`,`SellingPrice`,`Unit`,`IsAvailable`) VALUES (8,2,1,'Cili Merah',9.00,30.00,11.70,'kg',1);
INSERT IGNORE INTO `inventory` (`ProductID`,`StockQuantity`,`LowStockThreshold`) VALUES (8,3.000,5.000);
INSERT IGNORE INTO `product` (`ProductID`,`CategoryID`,`AdminID`,`ProductName`,`CostPrice`,`MarkupPercentage`,`SellingPrice`,`Unit`,`IsAvailable`) VALUES (9,3,1,'Kuih Lapis',2.50,40.00,3.50,'pack',1);
INSERT IGNORE INTO `inventory` (`ProductID`,`StockQuantity`,`LowStockThreshold`) VALUES (9,45.000,10.000);
INSERT IGNORE INTO `product` (`ProductID`,`CategoryID`,`AdminID`,`ProductName`,`CostPrice`,`MarkupPercentage`,`SellingPrice`,`Unit`,`IsAvailable`) VALUES (10,3,1,'Karipap',3.00,40.00,4.20,'pack',1);
INSERT IGNORE INTO `inventory` (`ProductID`,`StockQuantity`,`LowStockThreshold`) VALUES (10,50.000,10.000);
INSERT IGNORE INTO `product` (`ProductID`,`CategoryID`,`AdminID`,`ProductName`,`CostPrice`,`MarkupPercentage`,`SellingPrice`,`Unit`,`IsAvailable`) VALUES (11,3,1,'Nasi Lemak Bungkus',1.80,50.00,2.70,'pcs',1);
INSERT IGNORE INTO `inventory` (`ProductID`,`StockQuantity`,`LowStockThreshold`) VALUES (11,100.000,20.000);
INSERT IGNORE INTO `product` (`ProductID`,`CategoryID`,`AdminID`,`ProductName`,`CostPrice`,`MarkupPercentage`,`SellingPrice`,`Unit`,`IsAvailable`) VALUES (12,4,1,'Cooking Oil 1kg',5.00,20.00,6.00,'pack',1);
INSERT IGNORE INTO `inventory` (`ProductID`,`StockQuantity`,`LowStockThreshold`) VALUES (12,35.000,10.000);
INSERT IGNORE INTO `product` (`ProductID`,`CategoryID`,`AdminID`,`ProductName`,`CostPrice`,`MarkupPercentage`,`SellingPrice`,`Unit`,`IsAvailable`) VALUES (13,4,1,'Rice 5kg',18.00,15.00,20.70,'bag',1);
INSERT IGNORE INTO `inventory` (`ProductID`,`StockQuantity`,`LowStockThreshold`) VALUES (13,20.000,5.000);
INSERT IGNORE INTO `product` (`ProductID`,`CategoryID`,`AdminID`,`ProductName`,`CostPrice`,`MarkupPercentage`,`SellingPrice`,`Unit`,`IsAvailable`) VALUES (14,4,1,'Eggs Grade A',10.50,15.00,12.08,'tray',1);
INSERT IGNORE INTO `inventory` (`ProductID`,`StockQuantity`,`LowStockThreshold`) VALUES (14,9.000,10.000);
INSERT IGNORE INTO `customer` (`CustomerID`,`CustomerName`,`Email`,`PhoneNumber`,`Password`) VALUES (1,'Aisyah Rahman','aisyah@example.com','0123456781','$2y$10$eKp4oVPljux9PGU9W3KJKuKq31t94GX4ggfR7.rCxx0yhns9bTpRO');
INSERT IGNORE INTO `customer` (`CustomerID`,`CustomerName`,`Email`,`PhoneNumber`,`Password`) VALUES (2,'Tan Wei Ming','weiming@example.com','0123456782','$2y$10$eKp4oVPljux9PGU9W3KJKuKq31t94GX4ggfR7.rCxx0yhns9bTpRO');
INSERT IGNORE INTO `customer` (`CustomerID`,`CustomerName`,`Email`,`PhoneNumber`,`Password`) VALUES (3,'Kumar Selvam','kumar@example.com','0123456783','$2y$10$eKp4oVPljux9PGU9W3KJKuKq31t94GX4ggfR7.rCxx0yhns9bTpRO');
INSERT IGNORE INTO `customer` (`CustomerID`,`CustomerName`,`Email`,`PhoneNumber`,`Password`) VALUES (4,'Nurul Huda','nurul@example.com','0123456784','$2y$10$eKp4oVPljux9PGU9W3KJKuKq31t94GX4ggfR7.rCxx0yhns9bTpRO');
INSERT IGNORE INTO `customer` (`CustomerID`,`CustomerName`,`Email`,`PhoneNumber`,`Password`) VALUES (5,'Lim Mei Ling','meiling@example.com','0123456785','$2y$10$eKp4oVPljux9PGU9W3KJKuKq31t94GX4ggfR7.rCxx0yhns9bTpRO');
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (1,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 89 DAY), '15:32:00'),'Self-Pickup',NULL,'Completed',100.30) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (2,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 88 DAY), '14:15:00'),'Delivery','No. 19, Jalan Peringgit Permai','Completed',11.70) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (3,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 88 DAY), '10:25:00'),'Self-Pickup',NULL,'Completed',44.79) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (4,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 88 DAY), '11:18:00'),'Self-Pickup',NULL,'Completed',38.42) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (5,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 87 DAY), '13:32:00'),'Self-Pickup',NULL,'Completed',77.00) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (6,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 87 DAY), '19:08:00'),'Self-Pickup',NULL,'Completed',10.80) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (7,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 87 DAY), '14:56:00'),'Self-Pickup',NULL,'Completed',73.00) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (8,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 86 DAY), '19:41:00'),'Self-Pickup',NULL,'Completed',127.22) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (9,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 86 DAY), '11:44:00'),'Self-Pickup',NULL,'Completed',42.80) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (10,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 85 DAY), '09:27:00'),'Self-Pickup',NULL,'Completed',16.80) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (11,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 85 DAY), '10:47:00'),'Delivery','No. 59, Jalan Peringgit Permai','Completed',20.40) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (12,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 85 DAY), '20:05:00'),'Delivery','No. 8, Jalan Peringgit Permai','Completed',8.10) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (13,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 84 DAY), '07:20:00'),'Self-Pickup',NULL,'Completed',112.68) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (14,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 84 DAY), '17:10:00'),'Self-Pickup',NULL,'Cancelled',19.35) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (15,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 84 DAY), '08:03:00'),'Self-Pickup',NULL,'Completed',27.50) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (16,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 83 DAY), '12:58:00'),'Self-Pickup',NULL,'Completed',55.50) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (17,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 83 DAY), '16:14:00'),'Delivery','No. 26, Jalan Peringgit Permai','Completed',17.50) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (18,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 82 DAY), '20:48:00'),'Self-Pickup',NULL,'Completed',30.60) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (19,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 81 DAY), '17:54:00'),'Delivery','No. 35, Jalan Peringgit Permai','Completed',52.80) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (20,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 80 DAY), '12:33:00'),'Delivery','No. 51, Jalan Peringgit Permai','Completed',67.95) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (21,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 80 DAY), '19:53:00'),'Self-Pickup',NULL,'Completed',3.36) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (22,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 80 DAY), '17:36:00'),'Delivery','No. 40, Jalan Peringgit Permai','Completed',63.00) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (23,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 79 DAY), '19:16:00'),'Self-Pickup',NULL,'Completed',12.60) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (24,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 78 DAY), '15:20:00'),'Self-Pickup',NULL,'Completed',82.35) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (25,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 78 DAY), '07:06:00'),'Self-Pickup',NULL,'Completed',21.00) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (26,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 77 DAY), '16:40:00'),'Self-Pickup',NULL,'Completed',81.72) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (27,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 77 DAY), '20:22:00'),'Self-Pickup',NULL,'Completed',5.04) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (28,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 77 DAY), '11:49:00'),'Self-Pickup',NULL,'Completed',17.55) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (29,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 76 DAY), '09:39:00'),'Delivery','No. 34, Jalan Peringgit Permai','Completed',77.76) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (30,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 75 DAY), '13:15:00'),'Self-Pickup',NULL,'Completed',71.85) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (31,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 75 DAY), '19:09:00'),'Delivery','No. 35, Jalan Peringgit Permai','Completed',60.36) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (32,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 75 DAY), '20:16:00'),'Self-Pickup',NULL,'Completed',41.25) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (33,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 74 DAY), '18:23:00'),'Delivery','No. 54, Jalan Peringgit Permai','Cancelled',59.22) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (34,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 73 DAY), '09:40:00'),'Self-Pickup',NULL,'Completed',60.40) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (35,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 73 DAY), '19:02:00'),'Delivery','No. 24, Jalan Peringgit Permai','Completed',42.76) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (36,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 72 DAY), '07:25:00'),'Self-Pickup',NULL,'Completed',44.56) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (37,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 72 DAY), '11:19:00'),'Self-Pickup',NULL,'Completed',35.64) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (38,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 71 DAY), '10:47:00'),'Self-Pickup',NULL,'Completed',77.26) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (39,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 71 DAY), '12:34:00'),'Delivery','No. 8, Jalan Peringgit Permai','Completed',6.00) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (40,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 70 DAY), '15:09:00'),'Delivery','No. 7, Jalan Peringgit Permai','Completed',43.20) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (41,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 70 DAY), '12:30:00'),'Delivery','No. 34, Jalan Peringgit Permai','Completed',31.80) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (42,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 70 DAY), '08:49:00'),'Self-Pickup',NULL,'Cancelled',106.60) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (43,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 69 DAY), '13:20:00'),'Self-Pickup',NULL,'Completed',100.80) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (44,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 69 DAY), '10:09:00'),'Self-Pickup',NULL,'Completed',7.14) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (45,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 68 DAY), '09:34:00'),'Delivery','No. 10, Jalan Peringgit Permai','Completed',82.50) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (46,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 68 DAY), '13:01:00'),'Self-Pickup',NULL,'Completed',70.80) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (47,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 68 DAY), '17:21:00'),'Self-Pickup',NULL,'Completed',27.63) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (48,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 67 DAY), '20:56:00'),'Delivery','No. 49, Jalan Peringgit Permai','Completed',12.60) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (49,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 67 DAY), '19:13:00'),'Self-Pickup',NULL,'Completed',22.78) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (50,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 67 DAY), '14:13:00'),'Delivery','No. 20, Jalan Peringgit Permai','Completed',17.50) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (51,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 66 DAY), '07:17:00'),'Delivery','No. 36, Jalan Peringgit Permai','Cancelled',98.34) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (52,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 65 DAY), '14:16:00'),'Self-Pickup',NULL,'Completed',29.41) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (53,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 65 DAY), '12:17:00'),'Self-Pickup',NULL,'Completed',60.50) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (54,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 64 DAY), '08:54:00'),'Self-Pickup',NULL,'Completed',27.29) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (55,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 64 DAY), '15:55:00'),'Delivery','No. 39, Jalan Peringgit Permai','Completed',110.00) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (56,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 64 DAY), '15:13:00'),'Delivery','No. 56, Jalan Peringgit Permai','Completed',79.80) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (57,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 64 DAY), '16:35:00'),'Delivery','No. 10, Jalan Peringgit Permai','Completed',13.50) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (58,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 63 DAY), '19:19:00'),'Delivery','No. 18, Jalan Peringgit Permai','Cancelled',18.60) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (59,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 62 DAY), '07:19:00'),'Self-Pickup',NULL,'Completed',11.70) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (60,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 62 DAY), '09:45:00'),'Self-Pickup',NULL,'Completed',30.60) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (61,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 62 DAY), '12:48:00'),'Self-Pickup',NULL,'Completed',8.40) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (62,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 61 DAY), '10:42:00'),'Delivery','No. 11, Jalan Peringgit Permai','Cancelled',80.70) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (63,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 59 DAY), '08:48:00'),'Self-Pickup',NULL,'Completed',37.90) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (64,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 58 DAY), '09:41:00'),'Self-Pickup',NULL,'Completed',37.43) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (65,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 57 DAY), '08:50:00'),'Delivery','No. 23, Jalan Peringgit Permai','Completed',45.83) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (66,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 57 DAY), '12:34:00'),'Self-Pickup',NULL,'Completed',8.10) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (67,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 57 DAY), '16:02:00'),'Self-Pickup',NULL,'Completed',10.50) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (68,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 57 DAY), '14:34:00'),'Self-Pickup',NULL,'Completed',24.25) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (69,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 56 DAY), '18:04:00'),'Self-Pickup',NULL,'Completed',20.67) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (70,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 55 DAY), '20:54:00'),'Delivery','No. 16, Jalan Peringgit Permai','Completed',21.30) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (71,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 54 DAY), '15:01:00'),'Delivery','No. 47, Jalan Peringgit Permai','Completed',11.70) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (72,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 54 DAY), '20:33:00'),'Self-Pickup',NULL,'Completed',8.40) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (73,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 54 DAY), '08:36:00'),'Delivery','No. 5, Jalan Peringgit Permai','Completed',13.73) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (74,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 53 DAY), '10:03:00'),'Self-Pickup',NULL,'Completed',30.90) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (75,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 52 DAY), '15:42:00'),'Self-Pickup',NULL,'Completed',47.48) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (76,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 50 DAY), '11:13:00'),'Self-Pickup',NULL,'Completed',8.78) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (77,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 50 DAY), '09:35:00'),'Self-Pickup',NULL,'Completed',22.53) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (78,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 49 DAY), '08:15:00'),'Self-Pickup',NULL,'Completed',10.50) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (79,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 49 DAY), '10:10:00'),'Self-Pickup',NULL,'Completed',24.68) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (80,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 49 DAY), '18:48:00'),'Self-Pickup',NULL,'Completed',14.18) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (81,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 49 DAY), '15:07:00'),'Self-Pickup',NULL,'Completed',48.32) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (82,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 48 DAY), '12:32:00'),'Delivery','No. 44, Jalan Peringgit Permai','Cancelled',8.40) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (83,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 48 DAY), '10:19:00'),'Self-Pickup',NULL,'Completed',19.23) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (84,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 48 DAY), '18:29:00'),'Delivery','No. 31, Jalan Peringgit Permai','Completed',16.93) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (85,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 47 DAY), '16:33:00'),'Self-Pickup',NULL,'Completed',79.32) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (86,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 46 DAY), '10:53:00'),'Self-Pickup',NULL,'Completed',42.54) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (87,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 45 DAY), '11:55:00'),'Delivery','No. 40, Jalan Peringgit Permai','Completed',26.25) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (88,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 45 DAY), '10:55:00'),'Self-Pickup',NULL,'Completed',27.50) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (89,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 45 DAY), '17:34:00'),'Self-Pickup',NULL,'Completed',88.05) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (90,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 44 DAY), '11:02:00'),'Self-Pickup',NULL,'Completed',42.80) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (91,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 43 DAY), '11:47:00'),'Self-Pickup',NULL,'Completed',57.25) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (92,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 42 DAY), '19:24:00'),'Delivery','No. 34, Jalan Peringgit Permai','Completed',164.42) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (93,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 42 DAY), '08:15:00'),'Self-Pickup',NULL,'Completed',27.28) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (94,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 42 DAY), '13:07:00'),'Self-Pickup',NULL,'Completed',6.30) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (95,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 41 DAY), '08:48:00'),'Delivery','No. 41, Jalan Peringgit Permai','Completed',59.40) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (96,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 40 DAY), '08:22:00'),'Self-Pickup',NULL,'Completed',103.50) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (97,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 39 DAY), '07:43:00'),'Self-Pickup',NULL,'Completed',2.10) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (98,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 38 DAY), '18:06:00'),'Self-Pickup',NULL,'Cancelled',57.15) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (99,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 38 DAY), '16:38:00'),'Delivery','No. 52, Jalan Peringgit Permai','Completed',25.50) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (100,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 38 DAY), '12:27:00'),'Self-Pickup',NULL,'Completed',110.85) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (101,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 37 DAY), '14:18:00'),'Self-Pickup',NULL,'Completed',84.50) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (102,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 37 DAY), '11:19:00'),'Self-Pickup',NULL,'Completed',103.50) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (103,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 36 DAY), '18:58:00'),'Delivery','No. 22, Jalan Peringgit Permai','Cancelled',26.60) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (104,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 36 DAY), '16:20:00'),'Self-Pickup',NULL,'Completed',51.33) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (105,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 36 DAY), '07:38:00'),'Self-Pickup',NULL,'Completed',15.30) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (106,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 35 DAY), '11:58:00'),'Self-Pickup',NULL,'Completed',8.75) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (107,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 35 DAY), '09:03:00'),'Self-Pickup',NULL,'Completed',28.15) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (108,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 35 DAY), '08:44:00'),'Self-Pickup',NULL,'Cancelled',48.32) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (109,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 34 DAY), '20:35:00'),'Self-Pickup',NULL,'Completed',16.80) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (110,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 33 DAY), '09:17:00'),'Self-Pickup',NULL,'Completed',20.30) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (111,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 33 DAY), '20:30:00'),'Self-Pickup',NULL,'Completed',1.68) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (112,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 33 DAY), '10:17:00'),'Self-Pickup',NULL,'Cancelled',31.35) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (113,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 32 DAY), '13:04:00'),'Self-Pickup',NULL,'Completed',2.10) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (114,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 31 DAY), '12:16:00'),'Self-Pickup',NULL,'Completed',2.70) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (115,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 30 DAY), '15:22:00'),'Self-Pickup',NULL,'Completed',28.50) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (116,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 29 DAY), '10:12:00'),'Self-Pickup',NULL,'Completed',112.29) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (117,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 29 DAY), '14:40:00'),'Self-Pickup',NULL,'Cancelled',17.95) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (118,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 29 DAY), '11:43:00'),'Delivery','No. 21, Jalan Peringgit Permai','Completed',26.36) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (119,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 29 DAY), '10:41:00'),'Self-Pickup',NULL,'Completed',24.16) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (120,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 28 DAY), '11:31:00'),'Self-Pickup',NULL,'Cancelled',76.60) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (121,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 28 DAY), '07:40:00'),'Self-Pickup',NULL,'Completed',76.35) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (122,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 28 DAY), '20:48:00'),'Self-Pickup',NULL,'Completed',2.10) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (123,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 26 DAY), '20:42:00'),'Delivery','No. 59, Jalan Peringgit Permai','Completed',51.66) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (124,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 26 DAY), '14:43:00'),'Delivery','No. 34, Jalan Peringgit Permai','Completed',30.36) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (125,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 26 DAY), '11:27:00'),'Self-Pickup',NULL,'Completed',19.50) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (126,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 25 DAY), '19:20:00'),'Delivery','No. 57, Jalan Peringgit Permai','Cancelled',28.50) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (127,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 25 DAY), '18:49:00'),'Self-Pickup',NULL,'Completed',26.86) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (128,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 25 DAY), '12:44:00'),'Self-Pickup',NULL,'Completed',43.80) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (129,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 24 DAY), '12:14:00'),'Self-Pickup',NULL,'Completed',8.40) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (130,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 24 DAY), '19:30:00'),'Self-Pickup',NULL,'Completed',5.40) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (131,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 23 DAY), '07:11:00'),'Delivery','No. 24, Jalan Peringgit Permai','Completed',13.78) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (132,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 23 DAY), '17:08:00'),'Self-Pickup',NULL,'Completed',3.50) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (133,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 22 DAY), '19:51:00'),'Self-Pickup',NULL,'Completed',16.68) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (134,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 21 DAY), '18:33:00'),'Delivery','No. 27, Jalan Peringgit Permai','Completed',55.88) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (135,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 21 DAY), '15:15:00'),'Delivery','No. 20, Jalan Peringgit Permai','Cancelled',3.50) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (136,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 21 DAY), '09:24:00'),'Self-Pickup',NULL,'Completed',24.00) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (137,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 21 DAY), '12:11:00'),'Delivery','No. 3, Jalan Peringgit Permai','Completed',12.00) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (138,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 20 DAY), '15:45:00'),'Delivery','No. 39, Jalan Peringgit Permai','Completed',56.35) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (139,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 20 DAY), '20:32:00'),'Self-Pickup',NULL,'Completed',45.00) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (140,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 20 DAY), '15:26:00'),'Self-Pickup',NULL,'Completed',30.60) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (141,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 19 DAY), '14:59:00'),'Self-Pickup',NULL,'Completed',30.12) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (142,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 18 DAY), '13:31:00'),'Self-Pickup',NULL,'Completed',71.20) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (143,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 18 DAY), '15:46:00'),'Delivery','No. 30, Jalan Peringgit Permai','Completed',43.40) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (144,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 17 DAY), '07:42:00'),'Self-Pickup',NULL,'Completed',21.85) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (145,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 16 DAY), '18:18:00'),'Delivery','No. 15, Jalan Peringgit Permai','Completed',46.18) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (146,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 15 DAY), '15:37:00'),'Self-Pickup',NULL,'Completed',25.80) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (147,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 14 DAY), '12:55:00'),'Self-Pickup',NULL,'Completed',63.05) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (148,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 14 DAY), '09:06:00'),'Self-Pickup',NULL,'Completed',10.20) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (149,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 13 DAY), '07:29:00'),'Delivery','No. 14, Jalan Peringgit Permai','Completed',82.36) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (150,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 13 DAY), '19:25:00'),'Self-Pickup',NULL,'Completed',20.63) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (151,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 11 DAY), '10:56:00'),'Self-Pickup',NULL,'Completed',10.80) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (152,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 10 DAY), '19:58:00'),'Delivery','No. 41, Jalan Peringgit Permai','Completed',58.05) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (153,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 8 DAY), '11:13:00'),'Delivery','No. 13, Jalan Peringgit Permai','Completed',15.30) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (154,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 7 DAY), '12:53:00'),'Self-Pickup',NULL,'Completed',30.60) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (155,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 7 DAY), '17:16:00'),'Self-Pickup',NULL,'Completed',15.40) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (156,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 6 DAY), '20:14:00'),'Delivery','No. 8, Jalan Peringgit Permai','Completed',78.92) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (157,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 6 DAY), '19:57:00'),'Self-Pickup',NULL,'Cancelled',36.74) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (158,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 6 DAY), '11:43:00'),'Delivery','No. 29, Jalan Peringgit Permai','Completed',148.00) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (159,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 5 DAY), '11:53:00'),'Self-Pickup',NULL,'Cancelled',17.50) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (160,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 5 DAY), '17:23:00'),'Delivery','No. 26, Jalan Peringgit Permai','Completed',70.04) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (161,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 5 DAY), '10:13:00'),'Self-Pickup',NULL,'Completed',14.40) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (162,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 4 DAY), '11:18:00'),'Self-Pickup',NULL,'Completed',24.00) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (163,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 4 DAY), '12:26:00'),'Self-Pickup',NULL,'Completed',11.10) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (164,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 4 DAY), '15:37:00'),'Self-Pickup',NULL,'Cancelled',31.95) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (165,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 3 DAY), '07:37:00'),'Self-Pickup',NULL,'Completed',51.15) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (166,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 2 DAY), '17:01:00'),'Self-Pickup',NULL,'Completed',27.28) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (167,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 2 DAY), '16:09:00'),'Self-Pickup',NULL,'Cancelled',26.25) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (168,3,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 2 DAY), '10:04:00'),'Self-Pickup',NULL,'Pending Pickup',11.28) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (169,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 1 DAY), '14:38:00'),'Delivery','No. 45, Jalan Peringgit Permai','Completed',82.67) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (170,5,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 1 DAY), '17:25:00'),'Self-Pickup',NULL,'Completed',61.95) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (171,2,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 1 DAY), '09:04:00'),'Self-Pickup',NULL,'Completed',63.98) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (172,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 1 DAY), '09:56:00'),'Self-Pickup',NULL,'Completed',84.60) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (173,1,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 0 DAY), '14:18:00'),'Self-Pickup',NULL,'Completed',11.70) ON DUPLICATE KEY UPDATE OrderID=OrderID;
INSERT INTO `customerorder` (`OrderID`,`CustomerID`,`OrderDate`,`OrderType`,`DeliveryAddress`,`OrderStatus`,`TotalAmount`) VALUES (174,4,TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 0 DAY), '10:18:00'),'Self-Pickup',NULL,'Completed',12.60) ON DUPLICATE KEY UPDATE OrderID=OrderID;

INSERT IGNORE INTO `orderitem` (`OrderID`,`ProductID`,`Quantity`,`UnitPrice`,`Subtotal`) VALUES
(1,13,4.000,20.70,82.80),
(1,9,5.000,3.50,17.50),
(2,7,2.000,5.85,11.70),
(3,11,1.000,2.70,2.70),
(3,14,3.000,12.08,36.24),
(3,8,0.500,11.70,5.85),
(4,1,2.000,13.75,27.50),
(4,10,1.000,4.20,4.20),
(4,5,4.000,1.68,6.72),
(5,6,4.000,2.10,8.40),
(5,8,3.000,11.70,35.10),
(5,12,5.000,6.00,30.00),
(5,9,1.000,3.50,3.50),
(6,11,4.000,2.70,10.80),
(7,10,3.000,4.20,12.60),
(7,14,5.000,12.08,60.40),
(8,6,5.000,2.10,10.50),
(8,5,4.000,1.68,6.72),
(8,4,3.000,27.50,82.50),
(8,1,2.000,13.75,27.50),
(9,11,3.000,2.70,8.10),
(9,9,4.000,3.50,14.00),
(9,13,1.000,20.70,20.70),
(10,10,4.000,4.20,16.80),
(11,2,2.000,10.20,20.40),
(12,11,3.000,2.70,8.10),
(13,10,2.000,4.20,8.40),
(13,14,5.000,12.08,60.40),
(13,8,3.000,11.70,35.10),
(13,7,1.500,5.85,8.78),
(14,7,1.000,5.85,5.85),
(14,6,4.000,2.10,8.40),
(14,2,0.500,10.20,5.10),
(15,1,2.000,13.75,27.50),
(16,2,2.000,10.20,20.40),
(16,8,3.000,11.70,35.10),
(17,3,1.000,17.50,17.50),
(18,2,3.000,10.20,30.60),
(19,12,4.000,6.00,24.00),
(19,6,4.000,2.10,8.40),
(19,2,2.000,10.20,20.40),
(20,11,1.000,2.70,2.70),
(20,12,4.000,6.00,24.00),
(20,4,1.500,27.50,41.25),
(21,5,2.000,1.68,3.36),
(22,9,3.000,3.50,10.50),
(22,3,3.000,17.50,52.50),
(23,10,3.000,4.20,12.60),
(24,13,1.000,20.70,20.70),
(24,2,2.000,10.20,20.40),
(24,4,1.500,27.50,41.25),
(25,10,5.000,4.20,21.00),
(26,5,1.000,1.68,1.68),
(26,3,1.500,17.50,26.25),
(26,7,3.000,5.85,17.55),
(26,14,3.000,12.08,36.24),
(27,5,3.000,1.68,5.04),
(28,8,1.500,11.70,17.55),
(29,9,4.000,3.50,14.00),
(29,14,5.000,12.08,60.40),
(29,5,2.000,1.68,3.36),
(30,2,3.000,10.20,30.60),
(30,1,3.000,13.75,41.25),
(31,6,1.000,2.10,2.10),
(31,14,2.000,12.08,24.16),
(31,2,3.000,10.20,30.60),
(31,9,1.000,3.50,3.50),
(32,1,1.000,13.75,13.75),
(32,12,4.000,6.00,24.00),
(32,9,1.000,3.50,3.50),
(33,5,4.000,1.68,6.72),
(33,3,3.000,17.50,52.50),
(34,14,5.000,12.08,60.40),
(35,2,0.500,10.20,5.10),
(35,11,5.000,2.70,13.50),
(35,14,2.000,12.08,24.16),
(36,14,2.000,12.08,24.16),
(36,2,2.000,10.20,20.40),
(37,2,3.000,10.20,30.60),
(37,5,3.000,1.68,5.04),
(38,14,5.000,12.08,60.40),
(38,5,2.000,1.68,3.36),
(38,11,5.000,2.70,13.50),
(39,12,1.000,6.00,6.00),
(40,7,2.000,5.85,11.70),
(40,12,3.000,6.00,18.00),
(40,11,5.000,2.70,13.50),
(41,11,4.000,2.70,10.80),
(41,10,5.000,4.20,21.00),
(42,4,2.000,27.50,55.00),
(42,10,5.000,4.20,21.00),
(42,2,3.000,10.20,30.60),
(43,12,3.000,6.00,18.00),
(43,13,4.000,20.70,82.80),
(44,6,1.000,2.10,2.10),
(44,5,3.000,1.68,5.04),
(45,4,3.000,27.50,82.50),
(46,5,5.000,1.68,8.40),
(46,10,5.000,4.20,21.00),
(46,13,2.000,20.70,41.40),
(47,1,1.500,13.75,20.63),
(47,9,2.000,3.50,7.00),
(48,10,3.000,4.20,12.60),
(49,1,0.500,13.75,6.88),
(49,10,1.000,4.20,4.20),
(49,8,1.000,11.70,11.70),
(50,9,5.000,3.50,17.50),
(51,14,3.000,12.08,36.24),
(51,13,3.000,20.70,62.10),
(52,1,1.500,13.75,20.63),
(52,7,1.500,5.85,8.78),
(53,3,0.500,17.50,8.75),
(53,1,3.000,13.75,41.25),
(53,6,5.000,2.10,10.50),
(54,7,0.500,5.85,2.93),
(54,10,5.000,4.20,21.00),
(54,5,2.000,1.68,3.36),
(55,1,2.000,13.75,27.50),
(55,4,3.000,27.50,82.50),
(56,2,2.000,10.20,20.40),
(56,10,5.000,4.20,21.00),
(56,12,5.000,6.00,30.00),
(56,5,5.000,1.68,8.40),
(57,11,5.000,2.70,13.50),
(58,2,1.000,10.20,10.20),
(58,10,2.000,4.20,8.40),
(59,7,2.000,5.85,11.70),
(60,2,3.000,10.20,30.60),
(61,6,4.000,2.10,8.40),
(62,11,3.000,2.70,8.10),
(62,7,2.000,5.85,11.70),
(62,5,5.000,1.68,8.40),
(62,3,3.000,17.50,52.50),
(63,2,2.000,10.20,20.40),
(63,3,1.000,17.50,17.50),
(64,5,5.000,1.68,8.40),
(64,6,4.000,2.10,8.40),
(64,1,1.500,13.75,20.63),
(65,6,5.000,2.10,10.50),
(65,9,3.000,3.50,10.50),
(65,1,1.500,13.75,20.63),
(65,10,1.000,4.20,4.20),
(66,11,3.000,2.70,8.10),
(67,6,5.000,2.10,10.50),
(68,1,1.000,13.75,13.75),
(68,6,5.000,2.10,10.50),
(69,11,3.000,2.70,8.10),
(69,5,4.000,1.68,6.72),
(69,7,1.000,5.85,5.85),
(70,6,5.000,2.10,10.50),
(70,11,4.000,2.70,10.80),
(71,8,1.000,11.70,11.70),
(72,5,5.000,1.68,8.40),
(73,7,0.500,5.85,2.93),
(73,11,4.000,2.70,10.80),
(74,13,1.000,20.70,20.70),
(74,2,1.000,10.20,10.20),
(75,12,2.000,6.00,12.00),
(75,8,2.000,11.70,23.40),
(75,14,1.000,12.08,12.08),
(76,7,1.500,5.85,8.78),
(77,7,1.500,5.85,8.78),
(77,1,1.000,13.75,13.75),
(78,6,5.000,2.10,10.50),
(79,6,4.000,2.10,8.40),
(79,14,1.000,12.08,12.08),
(79,10,1.000,4.20,4.20),
(80,11,2.000,2.70,5.40),
(80,7,1.500,5.85,8.78),
(81,14,4.000,12.08,48.32),
(82,10,2.000,4.20,8.40),
(83,5,1.000,1.68,1.68),
(83,8,1.500,11.70,17.55),
(84,9,4.000,3.50,14.00),
(84,7,0.500,5.85,2.93),
(85,1,2.000,13.75,27.50),
(85,9,1.000,3.50,3.50),
(85,14,4.000,12.08,48.32),
(86,14,3.000,12.08,36.24),
(86,6,3.000,2.10,6.30),
(87,3,1.500,17.50,26.25),
(88,4,1.000,27.50,27.50),
(89,13,3.000,20.70,62.10),
(89,8,1.500,11.70,17.55),
(89,6,4.000,2.10,8.40),
(90,2,2.000,10.20,20.40),
(90,6,4.000,2.10,8.40),
(90,9,4.000,3.50,14.00),
(91,9,5.000,3.50,17.50),
(91,11,5.000,2.70,13.50),
(91,3,1.500,17.50,26.25),
(92,6,2.000,2.10,4.20),
(92,13,5.000,20.70,103.50),
(92,5,5.000,1.68,8.40),
(92,14,4.000,12.08,48.32),
(93,7,0.500,5.85,2.93),
(93,11,5.000,2.70,13.50),
(93,6,1.000,2.10,2.10),
(93,3,0.500,17.50,8.75),
(94,6,3.000,2.10,6.30),
(95,2,3.000,10.20,30.60),
(95,11,4.000,2.70,10.80),
(95,12,3.000,6.00,18.00),
(96,13,5.000,20.70,103.50),
(97,6,1.000,2.10,2.10),
(98,10,1.000,4.20,4.20),
(98,4,1.500,27.50,41.25),
(98,8,1.000,11.70,11.70),
(99,11,4.000,2.70,10.80),
(99,10,1.000,4.20,4.20),
(99,6,5.000,2.10,10.50),
(100,4,3.000,27.50,82.50),
(100,11,4.000,2.70,10.80),
(100,8,1.500,11.70,17.55),
(101,3,2.000,17.50,35.00),
(101,13,2.000,20.70,41.40),
(101,11,3.000,2.70,8.10),
(102,13,5.000,20.70,103.50),
(103,10,3.000,4.20,12.60),
(103,9,4.000,3.50,14.00),
(104,6,4.000,2.10,8.40),
(104,5,1.000,1.68,1.68),
(104,4,1.500,27.50,41.25),
(105,2,1.500,10.20,15.30),
(106,3,0.500,17.50,8.75),
(107,2,1.500,10.20,15.30),
(107,9,2.000,3.50,7.00),
(107,8,0.500,11.70,5.85),
(108,14,4.000,12.08,48.32),
(109,6,4.000,2.10,8.40),
(109,10,2.000,4.20,8.40),
(110,9,1.000,3.50,3.50),
(110,10,4.000,4.20,16.80),
(111,5,1.000,1.68,1.68),
(112,3,1.500,17.50,26.25),
(112,2,0.500,10.20,5.10),
(113,6,1.000,2.10,2.10),
(114,11,1.000,2.70,2.70),
(115,2,0.500,10.20,5.10),
(115,8,2.000,11.70,23.40),
(116,1,3.000,13.75,41.25),
(116,10,1.000,4.20,4.20),
(116,2,3.000,10.20,30.60),
(116,14,3.000,12.08,36.24),
(117,4,0.500,27.50,13.75),
(117,6,2.000,2.10,4.20),
(118,5,1.000,1.68,1.68),
(118,14,1.000,12.08,12.08),
(118,10,3.000,4.20,12.60),
(119,14,2.000,12.08,24.16),
(120,8,3.000,11.70,35.10),
(120,9,4.000,3.50,14.00),
(120,1,2.000,13.75,27.50),
(121,8,3.000,11.70,35.10),
(121,4,1.500,27.50,41.25),
(122,6,1.000,2.10,2.10),
(123,14,2.000,12.08,24.16),
(123,4,1.000,27.50,27.50),
(124,5,2.000,1.68,3.36),
(124,6,5.000,2.10,10.50),
(124,11,3.000,2.70,8.10),
(124,10,2.000,4.20,8.40),
(125,2,1.500,10.20,15.30),
(125,6,2.000,2.10,4.20),
(126,8,1.000,11.70,11.70),
(126,12,1.000,6.00,6.00),
(126,11,4.000,2.70,10.80),
(127,7,1.500,5.85,8.78),
(127,14,1.000,12.08,12.08),
(127,12,1.000,6.00,6.00),
(128,11,1.000,2.70,2.70),
(128,6,1.000,2.10,2.10),
(128,2,3.000,10.20,30.60),
(128,10,2.000,4.20,8.40),
(129,10,2.000,4.20,8.40),
(130,11,2.000,2.70,5.40),
(131,11,1.000,2.70,2.70),
(131,10,1.000,4.20,4.20),
(131,1,0.500,13.75,6.88),
(132,9,1.000,3.50,3.50),
(133,1,1.000,13.75,13.75),
(133,7,0.500,5.85,2.93),
(134,12,1.000,6.00,6.00),
(134,13,1.000,20.70,20.70),
(134,5,1.000,1.68,1.68),
(134,4,1.000,27.50,27.50),
(135,9,1.000,3.50,3.50),
(136,12,4.000,6.00,24.00),
(137,12,2.000,6.00,12.00),
(138,7,1.000,5.85,5.85),
(138,12,5.000,6.00,30.00),
(138,11,5.000,2.70,13.50),
(138,9,2.000,3.50,7.00),
(139,3,1.000,17.50,17.50),
(139,1,2.000,13.75,27.50),
(140,2,3.000,10.20,30.60),
(141,5,4.000,1.68,6.72),
(141,8,2.000,11.70,23.40),
(142,14,5.000,12.08,60.40),
(142,11,4.000,2.70,10.80),
(143,6,4.000,2.10,8.40),
(143,3,2.000,17.50,35.00),
(144,1,1.000,13.75,13.75),
(144,11,3.000,2.70,8.10),
(145,10,3.000,4.20,12.60),
(145,1,0.500,13.75,6.88),
(145,12,4.000,6.00,24.00),
(145,11,1.000,2.70,2.70),
(146,2,0.500,10.20,5.10),
(146,13,1.000,20.70,20.70),
(147,11,2.000,2.70,5.40),
(147,3,2.000,17.50,35.00),
(147,10,4.000,4.20,16.80),
(147,8,0.500,11.70,5.85),
(148,2,1.000,10.20,10.20),
(149,14,2.000,12.08,24.16),
(149,10,3.000,4.20,12.60),
(149,6,2.000,2.10,4.20),
(149,13,2.000,20.70,41.40),
(150,1,1.500,13.75,20.63),
(151,11,4.000,2.70,10.80),
(152,1,3.000,13.75,41.25),
(152,5,5.000,1.68,8.40),
(152,6,4.000,2.10,8.40),
(153,2,1.500,10.20,15.30),
(154,2,3.000,10.20,30.60),
(155,5,5.000,1.68,8.40),
(155,9,2.000,3.50,7.00),
(156,2,3.000,10.20,30.60),
(156,14,4.000,12.08,48.32),
(157,6,2.000,2.10,4.20),
(157,5,3.000,1.68,5.04),
(157,1,2.000,13.75,27.50),
(158,4,2.000,27.50,55.00),
(158,13,3.000,20.70,62.10),
(158,9,3.000,3.50,10.50),
(158,2,2.000,10.20,20.40),
(159,3,1.000,17.50,17.50),
(160,14,3.000,12.08,36.24),
(160,1,2.000,13.75,27.50),
(160,6,3.000,2.10,6.30),
(161,6,4.000,2.10,8.40),
(161,12,1.000,6.00,6.00),
(162,12,4.000,6.00,24.00),
(163,11,1.000,2.70,2.70),
(163,6,4.000,2.10,8.40),
(164,11,1.000,2.70,2.70),
(164,8,1.000,11.70,11.70),
(164,7,3.000,5.85,17.55),
(165,9,4.000,3.50,14.00),
(165,4,0.500,27.50,13.75),
(165,13,1.000,20.70,20.70),
(165,11,1.000,2.70,2.70),
(166,2,2.000,10.20,20.40),
(166,1,0.500,13.75,6.88),
(167,2,2.000,10.20,20.40),
(167,7,1.000,5.85,5.85),
(168,6,2.000,2.10,4.20),
(168,11,2.000,2.70,5.40),
(168,5,1.000,1.68,1.68),
(169,11,3.000,2.70,8.10),
(169,3,1.500,17.50,26.25),
(169,14,4.000,12.08,48.32),
(170,1,3.000,13.75,41.25),
(170,13,1.000,20.70,20.70),
(171,7,2.000,5.85,11.70),
(171,14,1.000,12.08,12.08),
(171,2,1.000,10.20,10.20),
(171,12,5.000,6.00,30.00),
(172,2,3.000,10.20,30.60),
(172,10,3.000,4.20,12.60),
(172,13,2.000,20.70,41.40),
(173,7,2.000,5.85,11.70),
(174,10,3.000,4.20,12.60);

INSERT INTO `payment` (`OrderID`,`PaymentMethod`,`PaymentAmount`,`PaymentStatus`,`PaymentReference`,`PaymentDate`) VALUES
(1,'e-Wallet',100.30,'Paid','PMT-00001',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 89 DAY), '15:32:00')),
(2,'e-Wallet',11.70,'Paid','PMT-00002',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 88 DAY), '14:15:00')),
(3,'e-Wallet',44.79,'Paid','PMT-00003',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 88 DAY), '10:25:00')),
(4,'e-Wallet',38.42,'Paid','PMT-00004',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 88 DAY), '11:18:00')),
(5,'e-Wallet',77.00,'Paid','PMT-00005',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 87 DAY), '13:32:00')),
(6,'Online Banking',10.80,'Paid','PMT-00006',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 87 DAY), '19:08:00')),
(7,'Online Banking',73.00,'Paid','PMT-00007',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 87 DAY), '14:56:00')),
(8,'Online Banking',127.22,'Paid','PMT-00008',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 86 DAY), '19:41:00')),
(9,'Online Banking',42.80,'Paid','PMT-00009',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 86 DAY), '11:44:00')),
(10,'Online Banking',16.80,'Paid','PMT-00010',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 85 DAY), '09:27:00')),
(11,'e-Wallet',20.40,'Paid','PMT-00011',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 85 DAY), '10:47:00')),
(12,'e-Wallet',8.10,'Paid','PMT-00012',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 85 DAY), '20:05:00')),
(13,'Cash',112.68,'Paid','PMT-00013',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 84 DAY), '07:20:00')),
(14,'Cash',19.35,'Cancelled','PMT-00014',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 84 DAY), '17:10:00')),
(15,'Online Banking',27.50,'Paid','PMT-00015',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 84 DAY), '08:03:00')),
(16,'Online Banking',55.50,'Paid','PMT-00016',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 83 DAY), '12:58:00')),
(17,'Cash',17.50,'Paid','PMT-00017',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 83 DAY), '16:14:00')),
(18,'Cash',30.60,'Paid','PMT-00018',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 82 DAY), '20:48:00')),
(19,'Online Banking',52.80,'Paid','PMT-00019',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 81 DAY), '17:54:00')),
(20,'Online Banking',67.95,'Paid','PMT-00020',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 80 DAY), '12:33:00')),
(21,'Online Banking',3.36,'Paid','PMT-00021',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 80 DAY), '19:53:00')),
(22,'Online Banking',63.00,'Paid','PMT-00022',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 80 DAY), '17:36:00')),
(23,'e-Wallet',12.60,'Paid','PMT-00023',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 79 DAY), '19:16:00')),
(24,'Online Banking',82.35,'Paid','PMT-00024',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 78 DAY), '15:20:00')),
(25,'Online Banking',21.00,'Paid','PMT-00025',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 78 DAY), '07:06:00')),
(26,'Online Banking',81.72,'Paid','PMT-00026',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 77 DAY), '16:40:00')),
(27,'Online Banking',5.04,'Paid','PMT-00027',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 77 DAY), '20:22:00')),
(28,'Cash',17.55,'Paid','PMT-00028',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 77 DAY), '11:49:00')),
(29,'Online Banking',77.76,'Paid','PMT-00029',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 76 DAY), '09:39:00')),
(30,'Online Banking',71.85,'Paid','PMT-00030',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 75 DAY), '13:15:00')),
(31,'e-Wallet',60.36,'Paid','PMT-00031',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 75 DAY), '19:09:00')),
(32,'Cash',41.25,'Paid','PMT-00032',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 75 DAY), '20:16:00')),
(33,'Online Banking',59.22,'Cancelled','PMT-00033',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 74 DAY), '18:23:00')),
(34,'e-Wallet',60.40,'Paid','PMT-00034',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 73 DAY), '09:40:00')),
(35,'e-Wallet',42.76,'Paid','PMT-00035',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 73 DAY), '19:02:00')),
(36,'Online Banking',44.56,'Paid','PMT-00036',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 72 DAY), '07:25:00')),
(37,'Online Banking',35.64,'Paid','PMT-00037',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 72 DAY), '11:19:00')),
(38,'Cash',77.26,'Paid','PMT-00038',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 71 DAY), '10:47:00')),
(39,'Online Banking',6.00,'Paid','PMT-00039',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 71 DAY), '12:34:00')),
(40,'Online Banking',43.20,'Paid','PMT-00040',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 70 DAY), '15:09:00')),
(41,'Online Banking',31.80,'Paid','PMT-00041',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 70 DAY), '12:30:00')),
(42,'Online Banking',106.60,'Cancelled','PMT-00042',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 70 DAY), '08:49:00')),
(43,'e-Wallet',100.80,'Paid','PMT-00043',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 69 DAY), '13:20:00')),
(44,'Online Banking',7.14,'Paid','PMT-00044',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 69 DAY), '10:09:00')),
(45,'Online Banking',82.50,'Paid','PMT-00045',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 68 DAY), '09:34:00')),
(46,'Online Banking',70.80,'Paid','PMT-00046',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 68 DAY), '13:01:00')),
(47,'Online Banking',27.63,'Paid','PMT-00047',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 68 DAY), '17:21:00')),
(48,'Online Banking',12.60,'Paid','PMT-00048',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 67 DAY), '20:56:00')),
(49,'Online Banking',22.78,'Paid','PMT-00049',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 67 DAY), '19:13:00')),
(50,'e-Wallet',17.50,'Paid','PMT-00050',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 67 DAY), '14:13:00')),
(51,'Online Banking',98.34,'Cancelled','PMT-00051',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 66 DAY), '07:17:00')),
(52,'Online Banking',29.41,'Paid','PMT-00052',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 65 DAY), '14:16:00')),
(53,'Online Banking',60.50,'Paid','PMT-00053',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 65 DAY), '12:17:00')),
(54,'Online Banking',27.29,'Paid','PMT-00054',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 64 DAY), '08:54:00')),
(55,'e-Wallet',110.00,'Paid','PMT-00055',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 64 DAY), '15:55:00')),
(56,'Cash',79.80,'Paid','PMT-00056',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 64 DAY), '15:13:00')),
(57,'Cash',13.50,'Paid','PMT-00057',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 64 DAY), '16:35:00')),
(58,'Online Banking',18.60,'Cancelled','PMT-00058',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 63 DAY), '19:19:00')),
(59,'Cash',11.70,'Paid','PMT-00059',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 62 DAY), '07:19:00')),
(60,'e-Wallet',30.60,'Paid','PMT-00060',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 62 DAY), '09:45:00')),
(61,'Cash',8.40,'Paid','PMT-00061',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 62 DAY), '12:48:00')),
(62,'Online Banking',80.70,'Cancelled','PMT-00062',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 61 DAY), '10:42:00')),
(63,'Online Banking',37.90,'Paid','PMT-00063',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 59 DAY), '08:48:00')),
(64,'Online Banking',37.43,'Paid','PMT-00064',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 58 DAY), '09:41:00')),
(65,'Online Banking',45.83,'Paid','PMT-00065',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 57 DAY), '08:50:00')),
(66,'Cash',8.10,'Paid','PMT-00066',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 57 DAY), '12:34:00')),
(67,'Online Banking',10.50,'Paid','PMT-00067',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 57 DAY), '16:02:00')),
(68,'Online Banking',24.25,'Paid','PMT-00068',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 57 DAY), '14:34:00')),
(69,'Online Banking',20.67,'Paid','PMT-00069',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 56 DAY), '18:04:00')),
(70,'e-Wallet',21.30,'Paid','PMT-00070',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 55 DAY), '20:54:00')),
(71,'Online Banking',11.70,'Paid','PMT-00071',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 54 DAY), '15:01:00')),
(72,'Cash',8.40,'Paid','PMT-00072',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 54 DAY), '20:33:00')),
(73,'Online Banking',13.73,'Paid','PMT-00073',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 54 DAY), '08:36:00')),
(74,'e-Wallet',30.90,'Paid','PMT-00074',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 53 DAY), '10:03:00')),
(75,'Online Banking',47.48,'Paid','PMT-00075',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 52 DAY), '15:42:00')),
(76,'Cash',8.78,'Paid','PMT-00076',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 50 DAY), '11:13:00')),
(77,'e-Wallet',22.53,'Paid','PMT-00077',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 50 DAY), '09:35:00')),
(78,'Cash',10.50,'Paid','PMT-00078',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 49 DAY), '08:15:00')),
(79,'Online Banking',24.68,'Paid','PMT-00079',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 49 DAY), '10:10:00')),
(80,'Cash',14.18,'Paid','PMT-00080',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 49 DAY), '18:48:00')),
(81,'e-Wallet',48.32,'Paid','PMT-00081',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 49 DAY), '15:07:00')),
(82,'Cash',8.40,'Cancelled','PMT-00082',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 48 DAY), '12:32:00')),
(83,'e-Wallet',19.23,'Paid','PMT-00083',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 48 DAY), '10:19:00')),
(84,'Cash',16.93,'Paid','PMT-00084',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 48 DAY), '18:29:00')),
(85,'e-Wallet',79.32,'Paid','PMT-00085',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 47 DAY), '16:33:00')),
(86,'Online Banking',42.54,'Paid','PMT-00086',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 46 DAY), '10:53:00')),
(87,'e-Wallet',26.25,'Paid','PMT-00087',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 45 DAY), '11:55:00')),
(88,'e-Wallet',27.50,'Paid','PMT-00088',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 45 DAY), '10:55:00')),
(89,'Cash',88.05,'Paid','PMT-00089',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 45 DAY), '17:34:00')),
(90,'e-Wallet',42.80,'Paid','PMT-00090',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 44 DAY), '11:02:00')),
(91,'e-Wallet',57.25,'Paid','PMT-00091',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 43 DAY), '11:47:00')),
(92,'Online Banking',164.42,'Paid','PMT-00092',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 42 DAY), '19:24:00')),
(93,'Cash',27.28,'Paid','PMT-00093',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 42 DAY), '08:15:00')),
(94,'Online Banking',6.30,'Paid','PMT-00094',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 42 DAY), '13:07:00')),
(95,'e-Wallet',59.40,'Paid','PMT-00095',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 41 DAY), '08:48:00')),
(96,'Online Banking',103.50,'Paid','PMT-00096',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 40 DAY), '08:22:00')),
(97,'Online Banking',2.10,'Paid','PMT-00097',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 39 DAY), '07:43:00')),
(98,'Cash',57.15,'Cancelled','PMT-00098',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 38 DAY), '18:06:00')),
(99,'e-Wallet',25.50,'Paid','PMT-00099',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 38 DAY), '16:38:00')),
(100,'Cash',110.85,'Paid','PMT-00100',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 38 DAY), '12:27:00')),
(101,'e-Wallet',84.50,'Paid','PMT-00101',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 37 DAY), '14:18:00')),
(102,'e-Wallet',103.50,'Paid','PMT-00102',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 37 DAY), '11:19:00')),
(103,'e-Wallet',26.60,'Cancelled','PMT-00103',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 36 DAY), '18:58:00')),
(104,'Online Banking',51.33,'Paid','PMT-00104',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 36 DAY), '16:20:00')),
(105,'Online Banking',15.30,'Paid','PMT-00105',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 36 DAY), '07:38:00')),
(106,'Cash',8.75,'Paid','PMT-00106',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 35 DAY), '11:58:00')),
(107,'Online Banking',28.15,'Paid','PMT-00107',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 35 DAY), '09:03:00')),
(108,'Cash',48.32,'Cancelled','PMT-00108',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 35 DAY), '08:44:00')),
(109,'Cash',16.80,'Paid','PMT-00109',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 34 DAY), '20:35:00')),
(110,'e-Wallet',20.30,'Paid','PMT-00110',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 33 DAY), '09:17:00')),
(111,'Cash',1.68,'Paid','PMT-00111',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 33 DAY), '20:30:00')),
(112,'Cash',31.35,'Cancelled','PMT-00112',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 33 DAY), '10:17:00')),
(113,'Online Banking',2.10,'Paid','PMT-00113',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 32 DAY), '13:04:00')),
(114,'e-Wallet',2.70,'Paid','PMT-00114',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 31 DAY), '12:16:00')),
(115,'Online Banking',28.50,'Paid','PMT-00115',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 30 DAY), '15:22:00')),
(116,'Cash',112.29,'Paid','PMT-00116',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 29 DAY), '10:12:00')),
(117,'Online Banking',17.95,'Cancelled','PMT-00117',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 29 DAY), '14:40:00')),
(118,'Online Banking',26.36,'Paid','PMT-00118',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 29 DAY), '11:43:00')),
(119,'Cash',24.16,'Paid','PMT-00119',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 29 DAY), '10:41:00')),
(120,'e-Wallet',76.60,'Cancelled','PMT-00120',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 28 DAY), '11:31:00')),
(121,'Online Banking',76.35,'Paid','PMT-00121',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 28 DAY), '07:40:00')),
(122,'e-Wallet',2.10,'Paid','PMT-00122',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 28 DAY), '20:48:00')),
(123,'Online Banking',51.66,'Paid','PMT-00123',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 26 DAY), '20:42:00')),
(124,'Online Banking',30.36,'Paid','PMT-00124',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 26 DAY), '14:43:00')),
(125,'e-Wallet',19.50,'Paid','PMT-00125',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 26 DAY), '11:27:00')),
(126,'Cash',28.50,'Cancelled','PMT-00126',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 25 DAY), '19:20:00')),
(127,'Online Banking',26.86,'Paid','PMT-00127',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 25 DAY), '18:49:00')),
(128,'Cash',43.80,'Paid','PMT-00128',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 25 DAY), '12:44:00')),
(129,'e-Wallet',8.40,'Paid','PMT-00129',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 24 DAY), '12:14:00')),
(130,'Online Banking',5.40,'Paid','PMT-00130',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 24 DAY), '19:30:00')),
(131,'e-Wallet',13.78,'Paid','PMT-00131',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 23 DAY), '07:11:00')),
(132,'Online Banking',3.50,'Paid','PMT-00132',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 23 DAY), '17:08:00')),
(133,'Online Banking',16.68,'Paid','PMT-00133',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 22 DAY), '19:51:00')),
(134,'Cash',55.88,'Paid','PMT-00134',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 21 DAY), '18:33:00')),
(135,'Cash',3.50,'Cancelled','PMT-00135',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 21 DAY), '15:15:00')),
(136,'Cash',24.00,'Paid','PMT-00136',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 21 DAY), '09:24:00')),
(137,'Online Banking',12.00,'Paid','PMT-00137',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 21 DAY), '12:11:00')),
(138,'Cash',56.35,'Paid','PMT-00138',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 20 DAY), '15:45:00')),
(139,'e-Wallet',45.00,'Paid','PMT-00139',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 20 DAY), '20:32:00')),
(140,'e-Wallet',30.60,'Paid','PMT-00140',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 20 DAY), '15:26:00')),
(141,'Cash',30.12,'Paid','PMT-00141',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 19 DAY), '14:59:00')),
(142,'Cash',71.20,'Paid','PMT-00142',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 18 DAY), '13:31:00')),
(143,'Cash',43.40,'Paid','PMT-00143',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 18 DAY), '15:46:00')),
(144,'Cash',21.85,'Paid','PMT-00144',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 17 DAY), '07:42:00')),
(145,'e-Wallet',46.18,'Paid','PMT-00145',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 16 DAY), '18:18:00')),
(146,'Cash',25.80,'Paid','PMT-00146',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 15 DAY), '15:37:00')),
(147,'e-Wallet',63.05,'Paid','PMT-00147',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 14 DAY), '12:55:00')),
(148,'e-Wallet',10.20,'Paid','PMT-00148',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 14 DAY), '09:06:00')),
(149,'Online Banking',82.36,'Paid','PMT-00149',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 13 DAY), '07:29:00')),
(150,'Cash',20.63,'Paid','PMT-00150',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 13 DAY), '19:25:00')),
(151,'Cash',10.80,'Paid','PMT-00151',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 11 DAY), '10:56:00')),
(152,'e-Wallet',58.05,'Paid','PMT-00152',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 10 DAY), '19:58:00')),
(153,'Cash',15.30,'Paid','PMT-00153',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 8 DAY), '11:13:00')),
(154,'Cash',30.60,'Paid','PMT-00154',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 7 DAY), '12:53:00')),
(155,'Cash',15.40,'Paid','PMT-00155',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 7 DAY), '17:16:00')),
(156,'Cash',78.92,'Paid','PMT-00156',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 6 DAY), '20:14:00')),
(157,'e-Wallet',36.74,'Cancelled','PMT-00157',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 6 DAY), '19:57:00')),
(158,'Online Banking',148.00,'Paid','PMT-00158',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 6 DAY), '11:43:00')),
(159,'Online Banking',17.50,'Cancelled','PMT-00159',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 5 DAY), '11:53:00')),
(160,'e-Wallet',70.04,'Paid','PMT-00160',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 5 DAY), '17:23:00')),
(161,'Cash',14.40,'Paid','PMT-00161',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 5 DAY), '10:13:00')),
(162,'Cash',24.00,'Paid','PMT-00162',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 4 DAY), '11:18:00')),
(163,'Online Banking',11.10,'Paid','PMT-00163',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 4 DAY), '12:26:00')),
(164,'Online Banking',31.95,'Cancelled','PMT-00164',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 4 DAY), '15:37:00')),
(165,'Cash',51.15,'Paid','PMT-00165',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 3 DAY), '07:37:00')),
(166,'Cash',27.28,'Paid','PMT-00166',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 2 DAY), '17:01:00')),
(167,'Online Banking',26.25,'Cancelled','PMT-00167',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 2 DAY), '16:09:00')),
(168,'Online Banking',11.28,'Pending','PMT-00168',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 2 DAY), '10:04:00')),
(169,'e-Wallet',82.67,'Paid','PMT-00169',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 1 DAY), '14:38:00')),
(170,'Cash',61.95,'Paid','PMT-00170',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 1 DAY), '17:25:00')),
(171,'Cash',63.98,'Paid','PMT-00171',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 1 DAY), '09:04:00')),
(172,'e-Wallet',84.60,'Paid','PMT-00172',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 1 DAY), '09:56:00')),
(173,'e-Wallet',11.70,'Paid','PMT-00173',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 0 DAY), '14:18:00')),
(174,'Online Banking',12.60,'Paid','PMT-00174',TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 0 DAY), '10:18:00'));
