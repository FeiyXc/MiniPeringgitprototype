-- 01_admin_schema.sql
-- Run in phpMyAdmin on database `mini_peringgit_db` (after importing mini_peringgit_db.sql).
-- Adds the order/payment tables the analytics need + store settings + one admin account.
-- Table names are lowercase to match your dump (safe on Linux hosting too).

CREATE TABLE IF NOT EXISTS `customerorder` (
  `OrderID` int(11) NOT NULL AUTO_INCREMENT,
  `CustomerID` int(11) NOT NULL,
  `OrderDate` datetime NOT NULL DEFAULT current_timestamp(),
  `OrderType` varchar(20) NOT NULL DEFAULT 'Self-Pickup',
  `DeliveryAddress` varchar(255) DEFAULT NULL,
  `OrderStatus` varchar(30) NOT NULL DEFAULT 'Pending Pickup',
  `TotalAmount` decimal(10,2) NOT NULL CHECK (`TotalAmount` >= 0),
  PRIMARY KEY (`OrderID`),
  KEY `idx_order_date` (`OrderDate`),
  KEY `idx_order_customer` (`CustomerID`),
  CONSTRAINT `customerorder_fk_customer` FOREIGN KEY (`CustomerID`) REFERENCES `customer` (`CustomerID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `orderitem` (
  `OrderItemID` int(11) NOT NULL AUTO_INCREMENT,
  `OrderID` int(11) NOT NULL,
  `ProductID` int(11) NOT NULL,
  `Quantity` decimal(10,3) NOT NULL CHECK (`Quantity` > 0),
  `UnitPrice` decimal(10,2) NOT NULL CHECK (`UnitPrice` >= 0),
  `Subtotal` decimal(10,2) NOT NULL CHECK (`Subtotal` >= 0),
  PRIMARY KEY (`OrderItemID`),
  KEY `idx_item_order` (`OrderID`),
  KEY `idx_item_product` (`ProductID`),
  CONSTRAINT `orderitem_fk_order` FOREIGN KEY (`OrderID`) REFERENCES `customerorder` (`OrderID`) ON DELETE CASCADE,
  CONSTRAINT `orderitem_fk_product` FOREIGN KEY (`ProductID`) REFERENCES `product` (`ProductID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `payment` (
  `PaymentID` int(11) NOT NULL AUTO_INCREMENT,
  `OrderID` int(11) NOT NULL,
  `PaymentMethod` varchar(30) NOT NULL,
  `PaymentAmount` decimal(10,2) NOT NULL CHECK (`PaymentAmount` > 0),
  `PaymentStatus` varchar(20) NOT NULL DEFAULT 'Pending',
  `PaymentReference` varchar(100) DEFAULT NULL,
  `PaymentDate` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`PaymentID`),
  KEY `idx_payment_order` (`OrderID`),
  CONSTRAINT `payment_fk_order` FOREIGN KEY (`OrderID`) REFERENCES `customerorder` (`OrderID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Admin login. Username: admin   Password: Admin@123   (CHANGE THIS before the live demo!)
INSERT IGNORE INTO `admin` (`AdminID`, `Username`, `PasswordHash`, `FullName`, `Email`)
VALUES (1, 'admin', '$2y$10$W.4fe4AmZ0OOP.yEy.pzIOpUrHAHtdnkDRvDtjHyouItk6lZ7DYTq', 'Store Admin', 'admin@pasarmini.local');
