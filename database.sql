CREATE DATABASE IF NOT EXISTS pasar_mini_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pasar_mini_db;

-- 1. Admin
CREATE TABLE Admin (
    AdminID INT AUTO_INCREMENT PRIMARY KEY,
    Username VARCHAR(50) NOT NULL UNIQUE,
    PasswordHash VARCHAR(255) NOT NULL,
    FullName VARCHAR(100) NOT NULL,
    Email VARCHAR(100) NOT NULL UNIQUE
);

-- 2. Category
CREATE TABLE Category (
    CategoryID INT AUTO_INCREMENT PRIMARY KEY,
    CategoryName VARCHAR(100) NOT NULL UNIQUE,
    Description VARCHAR(255) DEFAULT NULL
);

-- 3. Product
CREATE TABLE Product (
    ProductID INT AUTO_INCREMENT PRIMARY KEY,
    CategoryID INT NOT NULL,
    AdminID INT NOT NULL,
    ProductName VARCHAR(100) NOT NULL,
    CostPrice DECIMAL(10,2) NOT NULL CHECK (CostPrice >= 0),
    MarkupPercentage DECIMAL(5,2) NOT NULL CHECK (MarkupPercentage >= 0),
    SellingPrice DECIMAL(10,2) NOT NULL CHECK (SellingPrice >= 0),
    Unit VARCHAR(20) NOT NULL,
    Description TEXT DEFAULT NULL,
    ImageURL VARCHAR(255) DEFAULT 'placeholder.png',
    IsAvailable BOOLEAN NOT NULL DEFAULT TRUE,
    FOREIGN KEY (CategoryID) REFERENCES Category(CategoryID) ON DELETE RESTRICT,
    FOREIGN KEY (AdminID) REFERENCES Admin(AdminID) ON DELETE RESTRICT
);

-- 4. Inventory
CREATE TABLE Inventory (
    InventoryID INT AUTO_INCREMENT PRIMARY KEY,
    ProductID INT NOT NULL UNIQUE,
    StockQuantity DECIMAL(10,3) NOT NULL CHECK (StockQuantity >= 0),
    LowStockThreshold DECIMAL(10,3) NOT NULL DEFAULT 5.000,
    LastUpdated DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (ProductID) REFERENCES Product(ProductID) ON DELETE CASCADE
);

-- 5. Customer (Extended with Email & Password to match register_user.php + Rubric)
CREATE TABLE Customer (
    CustomerID INT AUTO_INCREMENT PRIMARY KEY,
    CustomerName VARCHAR(60) NOT NULL,
    Email VARCHAR(100) NOT NULL UNIQUE,
    PhoneNumber VARCHAR(15) NOT NULL,
    Password VARCHAR(255) NOT NULL,
    CreatedAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- 6. CustomerOrder
CREATE TABLE CustomerOrder (
    OrderID INT AUTO_INCREMENT PRIMARY KEY,
    CustomerID INT NOT NULL,
    OrderDate DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    OrderType VARCHAR(20) NOT NULL DEFAULT 'Self-Pickup',
    DeliveryAddress VARCHAR(255) DEFAULT NULL,
    OrderStatus VARCHAR(30) NOT NULL DEFAULT 'Pending Pickup',
    TotalAmount DECIMAL(10,2) NOT NULL CHECK (TotalAmount >= 0),
    FOREIGN KEY (CustomerID) REFERENCES Customer(CustomerID) ON DELETE RESTRICT
);

-- 7. OrderItem
CREATE TABLE OrderItem (
    OrderItemID INT AUTO_INCREMENT PRIMARY KEY,
    OrderID INT NOT NULL,
    ProductID INT NOT NULL,
    Quantity DECIMAL(10,3) NOT NULL CHECK (Quantity > 0),
    UnitPrice DECIMAL(10,2) NOT NULL CHECK (UnitPrice >= 0),
    Subtotal DECIMAL(10,2) NOT NULL CHECK (Subtotal >= 0),
    FOREIGN KEY (OrderID) REFERENCES CustomerOrder(OrderID) ON DELETE CASCADE,
    FOREIGN KEY (ProductID) REFERENCES Product(ProductID) ON DELETE RESTRICT
);

-- 8. Payment
CREATE TABLE Payment (
    PaymentID INT AUTO_INCREMENT PRIMARY KEY,
    OrderID INT NOT NULL,
    PaymentMethod VARCHAR(30) NOT NULL,
    PaymentAmount DECIMAL(10,2) NOT NULL CHECK (PaymentAmount > 0),
    PaymentStatus VARCHAR(20) NOT NULL DEFAULT 'Pending',
    PaymentReference VARCHAR(100) DEFAULT NULL,
    PaymentDate DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (OrderID) REFERENCES CustomerOrder(OrderID) ON DELETE CASCADE
);

-- 9. StoreSettings
CREATE TABLE StoreSettings (
    SettingID INT AUTO_INCREMENT PRIMARY KEY,
    AdminID INT NOT NULL UNIQUE,
    OpeningTime TIME NOT NULL DEFAULT '08:00:00',
    ClosingTime TIME NOT NULL DEFAULT '22:00:00',
    DeliveryAvailable BOOLEAN NOT NULL DEFAULT FALSE,
    HolidayMessage VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (AdminID) REFERENCES Admin(AdminID) ON DELETE RESTRICT
);

-- Starter Categories (matching SRS Section 4.1.3)
INSERT INTO Category (CategoryName, Description) VALUES
('Fresh Fish & Poultry', 'Daily wet-market fish, chicken, and organic chicken'),
('Vegetables', 'Fresh local greens and produce'),
('Kuih-Muih & Ready Meals', 'Unbarcoded daily snacks and ready meals'),
('Daily Essentials', 'Household and dry grocery items');
