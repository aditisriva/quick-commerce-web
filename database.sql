-- Quick Commerce Database Schema
-- MySQL Database for Quick Commerce Application

-- Create Database
CREATE DATABASE IF NOT EXISTS quick_commerce;
USE quick_commerce;

-- ========================================
-- AUTHENTICATION TABLES
-- ========================================

-- Customers/Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    profile_image VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX (email),
    INDEX (phone),
    INDEX (status)
);

-- Admins Table
CREATE TABLE IF NOT EXISTS admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    profile_image VARCHAR(255),
    role ENUM('super_admin', 'admin') DEFAULT 'admin',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX (email),
    INDEX (role),
    INDEX (status)
);

-- Delivery Boys Table
CREATE TABLE IF NOT EXISTS delivery_boys (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    profile_image VARCHAR(255),
    employee_id VARCHAR(50) UNIQUE NOT NULL,
    vehicle_type VARCHAR(50),
    vehicle_number VARCHAR(50),
    license_number VARCHAR(50),
    status ENUM('active', 'inactive') DEFAULT 'active',
    availability ENUM('online', 'offline', 'busy') DEFAULT 'offline',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX (email),
    INDEX (phone),
    INDEX (status),
    INDEX (availability)
);

-- ========================================
-- PRODUCTS & INVENTORY TABLES
-- ========================================

-- Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(120) UNIQUE NOT NULL,
    description TEXT,
    image VARCHAR(255),
    display_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX (slug),
    INDEX (status)
);

-- Subcategories Table
CREATE TABLE IF NOT EXISTS subcategories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    UNIQUE (category_id, slug),
    INDEX (category_id),
    INDEX (slug),
    INDEX (status)
);

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    subcategory_id INT,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(250) UNIQUE NOT NULL,
    brand VARCHAR(100),
    sku VARCHAR(100) UNIQUE NOT NULL,
    description LONGTEXT,
    ingredients TEXT,
    specifications TEXT,
    unit VARCHAR(50),
    quantity DECIMAL(10, 2),
    mrp DECIMAL(10, 2) NOT NULL,
    selling_price DECIMAL(10, 2) NOT NULL,
    discount DECIMAL(5, 2) DEFAULT 0,
    tax DECIMAL(5, 2) DEFAULT 0,
    stock INT DEFAULT 0,
    minimum_stock INT DEFAULT 10,
    image VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    FOREIGN KEY (subcategory_id) REFERENCES subcategories(id) ON DELETE SET NULL,
    INDEX (category_id),
    INDEX (subcategory_id),
    INDEX (slug),
    INDEX (status),
    INDEX (featured),
    FULLTEXT INDEX (name, description)
);

-- Product Images Table
CREATE TABLE IF NOT EXISTS product_images (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    image VARCHAR(255) NOT NULL,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX (product_id)
);

-- Inventory History Table
CREATE TABLE IF NOT EXISTS inventory_history (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    previous_stock INT,
    quantity_added INT DEFAULT 0,
    quantity_removed INT DEFAULT 0,
    new_stock INT,
    reason VARCHAR(255),
    updated_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (updated_by) REFERENCES admins(id) ON DELETE SET NULL,
    INDEX (product_id),
    INDEX (created_at)
);

-- ========================================
-- CART TABLES
-- ========================================

-- Cart Table
CREATE TABLE IF NOT EXISTS cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX (user_id)
);

-- Cart Items Table
CREATE TABLE IF NOT EXISTS cart_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cart_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (cart_id) REFERENCES cart(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY (cart_id, product_id),
    INDEX (cart_id),
    INDEX (product_id)
);

-- ========================================
-- WISHLIST TABLE
-- ========================================

-- Wishlist Table
CREATE TABLE IF NOT EXISTS wishlist (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY (user_id, product_id),
    INDEX (user_id),
    INDEX (product_id)
);

-- ========================================
-- ADDRESSES TABLE
-- ========================================

-- Addresses Table
CREATE TABLE IF NOT EXISTS addresses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    house VARCHAR(100),
    street VARCHAR(200),
    area VARCHAR(100),
    city VARCHAR(100),
    state VARCHAR(100),
    pincode VARCHAR(10),
    landmark VARCHAR(200),
    address_type ENUM('home', 'work', 'other') DEFAULT 'home',
    is_default BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX (user_id),
    INDEX (is_default)
);

-- ========================================
-- COUPONS & OFFERS TABLE
-- ========================================

-- Coupons Table
CREATE TABLE IF NOT EXISTS coupons (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,
    description TEXT,
    discount_type ENUM('percentage', 'fixed') DEFAULT 'percentage',
    discount_value DECIMAL(10, 2) NOT NULL,
    minimum_order DECIMAL(10, 2) DEFAULT 0,
    maximum_discount DECIMAL(10, 2),
    usage_limit INT,
    per_user_limit INT DEFAULT 1,
    start_date DATETIME NOT NULL,
    expiry_date DATETIME NOT NULL,
    status ENUM('active', 'inactive', 'expired') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX (code),
    INDEX (status),
    INDEX (expiry_date)
);

-- Coupon Usage Table
CREATE TABLE IF NOT EXISTS coupon_usage (
    id INT PRIMARY KEY AUTO_INCREMENT,
    coupon_id INT NOT NULL,
    user_id INT NOT NULL,
    order_id INT,
    discount_amount DECIMAL(10, 2),
    used_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (coupon_id) REFERENCES coupons(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX (coupon_id),
    INDEX (user_id),
    INDEX (order_id)
);

-- Offers Table
CREATE TABLE IF NOT EXISTS offers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    discount DECIMAL(5, 2),
    start_date DATETIME NOT NULL,
    end_date DATETIME NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX (status),
    INDEX (end_date)
);

-- Banners Table
CREATE TABLE IF NOT EXISTS banners (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200),
    subtitle VARCHAR(300),
    image VARCHAR(255) NOT NULL,
    cta_text VARCHAR(100),
    cta_link VARCHAR(255),
    display_order INT DEFAULT 0,
    start_date DATETIME NOT NULL,
    end_date DATETIME NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX (status),
    INDEX (display_order)
);

-- ========================================
-- ORDERS TABLES
-- ========================================

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    address_id INT,
    coupon_id INT,
    delivery_boy_id INT,
    subtotal DECIMAL(10, 2) NOT NULL,
    discount DECIMAL(10, 2) DEFAULT 0,
    delivery_fee DECIMAL(10, 2) DEFAULT 0,
    tax DECIMAL(10, 2) DEFAULT 0,
    total DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50),
    payment_status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
    order_status ENUM('pending', 'confirmed', 'preparing', 'ready_for_pickup', 'picked_up', 'out_for_delivery', 'delivered', 'cancelled') DEFAULT 'pending',
    estimated_delivery_time DATETIME,
    accepted_at DATETIME,
    picked_up_at DATETIME,
    delivered_at DATETIME,
    delivery_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT,
    FOREIGN KEY (address_id) REFERENCES addresses(id) ON DELETE SET NULL,
    FOREIGN KEY (coupon_id) REFERENCES coupons(id) ON DELETE SET NULL,
    FOREIGN KEY (delivery_boy_id) REFERENCES delivery_boys(id) ON DELETE SET NULL,
    INDEX (order_number),
    INDEX (user_id),
    INDEX (order_status),
    INDEX (payment_status),
    INDEX (created_at),
    INDEX (delivery_boy_id)
);

ALTER TABLE coupon_usage
    ADD CONSTRAINT fk_coupon_usage_order
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL;

-- Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(200) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT,
    INDEX (order_id),
    INDEX (product_id)
);

-- Order Status History Table
CREATE TABLE IF NOT EXISTS order_status_history (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    status ENUM('pending', 'confirmed', 'preparing', 'ready_for_pickup', 'picked_up', 'out_for_delivery', 'delivered', 'cancelled') NOT NULL,
    comment TEXT,
    updated_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    INDEX (order_id),
    INDEX (status)
);

-- ========================================
-- PAYMENTS TABLE
-- ========================================

-- Payments Table
CREATE TABLE IF NOT EXISTS payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL UNIQUE,
    user_id INT NOT NULL,
    transaction_id VARCHAR(100),
    amount DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50),
    status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT,
    INDEX (order_id),
    INDEX (user_id),
    INDEX (status)
);

-- ========================================
-- NOTIFICATIONS TABLE
-- ========================================

-- Notifications Table
CREATE TABLE IF NOT EXISTS notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    admin_id INT,
    delivery_boy_id INT,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    type VARCHAR(50),
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (user_id),
    INDEX (admin_id),
    INDEX (delivery_boy_id),
    INDEX (is_read),
    INDEX (created_at),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE CASCADE,
    FOREIGN KEY (delivery_boy_id) REFERENCES delivery_boys(id) ON DELETE CASCADE
);

-- ========================================
-- REVIEWS TABLE
-- ========================================

-- Reviews Table
CREATE TABLE IF NOT EXISTS reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    order_id INT,
    rating INT NOT NULL CHECK(rating >= 1 AND rating <= 5),
    review TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL,
    INDEX (product_id),
    INDEX (user_id),
    INDEX (status),
    UNIQUE KEY (user_id, product_id, order_id)
);

-- ========================================
-- SETTINGS TABLE
-- ========================================

-- Settings Table
CREATE TABLE IF NOT EXISTS settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value LONGTEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX (setting_key)
);

-- ========================================
-- INITIAL DATA
-- ========================================

-- Insert default settings
INSERT INTO settings (setting_key, setting_value) VALUES 
('store_name', 'QuickCart'),
('store_email', 'support@quickcart.com'),
('store_phone', '+91 1800-123-4567'),
('delivery_fee', '40'),
('free_delivery_threshold', '500'),
('minimum_order', '100'),
('tax_rate', '5'),
('estimated_delivery_time', '15')
ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value);

-- Insert default categories
INSERT INTO categories (name, slug, description, image, display_order, status) VALUES 
('Fruits & Vegetables', 'fruits-vegetables', 'Fresh fruits and vegetables', 'fruits-veg.jpg', 1, 'active'),
('Dairy & Bread', 'dairy-bread', 'Fresh dairy products and bread', 'dairy-bread.jpg', 2, 'active'),
('Snacks', 'snacks', 'Snacks and munchies', 'snacks.jpg', 3, 'active'),
('Beverages', 'beverages', 'Drinks and beverages', 'beverages.jpg', 4, 'active'),
('Bakery', 'bakery', 'Fresh bakery items', 'bakery.jpg', 5, 'active'),
('Personal Care', 'personal-care', 'Personal care products', 'personal-care.jpg', 6, 'active'),
('Household', 'household', 'Household essentials', 'household.jpg', 7, 'active'),
('Baby Care', 'baby-care', 'Baby care products', 'baby-care.jpg', 8, 'active'),
('Meat & Seafood', 'meat-seafood', 'Meat and seafood', 'meat-seafood.jpg', 9, 'active'),
('Instant Food', 'instant-food', 'Instant and ready-to-eat foods', 'instant-food.jpg', 10, 'active')
ON DUPLICATE KEY UPDATE status=VALUES(status);

-- Sample products
INSERT INTO products (category_id, subcategory_id, name, slug, brand, sku, description, unit, quantity, mrp, selling_price, discount, tax, stock, image, status, featured) VALUES 
(1, NULL, 'Red Apples', 'red-apples', 'FreshHarvest', 'SKU001', 'Fresh red apples from the farm', 'kg', 1, 180, 129, 28, 5, 50, 'apples.jpg', 'active', 1),
(1, NULL, 'Banana Bunch', 'banana-bunch', 'NatureNest', 'SKU002', 'Fresh bananas', 'bunch', 1, 90, 68, 24, 5, 75, 'banana.jpg', 'active', 1),
(2, NULL, 'Whole Milk', 'whole-milk', 'PureDairy', 'SKU003', 'Pure whole milk', 'litre', 1, 75, 59, 21, 5, 100, 'milk.jpg', 'active', 1),
(2, NULL, 'Brown Bread', 'brown-bread', 'BakerStreet', 'SKU004', 'Fresh brown bread', 'pcs', 400, 90, 69, 23, 5, 40, 'bread.jpg', 'active', 1)
ON DUPLICATE KEY UPDATE status=VALUES(status);

-- Insert sample admin
INSERT INTO admins (name, email, phone, password, role, status) VALUES 
('Admin User', 'admin@quickcart.com', '9876543210', '$2y$10$N9qo8uLOickgx2ZMRZoMye4WDsP9EEDcdUqjkgARVgK0J5v0Wk9Ii', 'super_admin', 'active')
ON DUPLICATE KEY UPDATE status=VALUES(status);

-- Insert sample customer
INSERT INTO users (name, email, phone, password, status) VALUES 
('Aditi Srivastava', 'aditi@example.com', '9876543211', '$2y$10$N9qo8uLOickgx2ZMRZoMye4WDsP9EEDcdUqjkgARVgK0J5v0Wk9Ii', 'active')
ON DUPLICATE KEY UPDATE status=VALUES(status);

-- Insert sample delivery boy
INSERT INTO delivery_boys (name, email, phone, password, employee_id, vehicle_type, vehicle_number, license_number, status, availability) VALUES 
('Rajesh Kumar', 'rajesh@quickcart.com', '9876543212', '$2y$10$N9qo8uLOickgx2ZMRZoMye4WDsP9EEDcdUqjkgARVgK0J5v0Wk9Ii', 'EMP001', 'Bike', 'DL-01-AB-9876', 'DL1234567890', 'active', 'online'),
('Rahul Kumar', 'rahul@quickcart.com', '9876543213', '$2y$10$N9qo8uLOickgx2ZMRZoMye4WDsP9EEDcdUqjkgARVgK0J5v0Wk9Ii', 'EMP002', 'Bike', 'DL-02-CD-5432', 'DL9876543210', 'active', 'online'),
('Aman Sharma', 'aman@quickcart.com', '9876543214', '$2y$10$N9qo8uLOickgx2ZMRZoMye4WDsP9EEDcdUqjkgARVgK0J5v0Wk9Ii', 'EMP003', 'Scooter', 'DL-03-EF-1122', 'DL5555666677', 'active', 'offline'),
('Vikas Singh', 'vikas@quickcart.com', '9876543215', '$2y$10$N9qo8uLOickgx2ZMRZoMye4WDsP9EEDcdUqjkgARVgK0J5v0Wk9Ii', 'EMP004', 'Bike', 'DL-04-GH-3344', 'DL8888999900', 'active', 'busy')
ON DUPLICATE KEY UPDATE status=VALUES(status);

-- ========================================
-- DELIVERY BOY BACKEND TABLES
-- ========================================

-- Delivery Earnings Table
CREATE TABLE IF NOT EXISTS delivery_earnings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    delivery_boy_id INT NOT NULL,
    order_id INT NOT NULL UNIQUE,
    base_earning DECIMAL(10, 2) DEFAULT 0,
    bonus DECIMAL(10, 2) DEFAULT 0,
    total_earning DECIMAL(10, 2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (delivery_boy_id) REFERENCES delivery_boys(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    INDEX (delivery_boy_id),
    INDEX (created_at)
);

-- Support Tickets Table
CREATE TABLE IF NOT EXISTS support_tickets (
    id INT PRIMARY KEY AUTO_INCREMENT,
    delivery_boy_id INT,
    order_number VARCHAR(50),
    issue_type VARCHAR(100),
    description TEXT,
    status ENUM('open', 'resolved') DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (delivery_boy_id) REFERENCES delivery_boys(id) ON DELETE SET NULL
);

-- Delivery Boy Settings Table
CREATE TABLE IF NOT EXISTS delivery_boy_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    delivery_boy_id INT NOT NULL UNIQUE,
    auto_accept BOOLEAN DEFAULT TRUE,
    route_alerts BOOLEAN DEFAULT TRUE,
    night_mode BOOLEAN DEFAULT FALSE,
    sound VARCHAR(50) DEFAULT 'gentle',
    language VARCHAR(20) DEFAULT 'en',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (delivery_boy_id) REFERENCES delivery_boys(id) ON DELETE CASCADE
);

