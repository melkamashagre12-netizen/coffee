CREATE DATABASE IF NOT EXISTS coffee_shop;
USE coffee_shop;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table (to sync with JS data if needed later)
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image_url VARCHAR(255)
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT, -- Can be NULL for guest checkout if allowed, or linked to users
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(100),
    customer_phone VARCHAR(20),
    delivery_address TEXT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL, -- e.g., 'cod', 'telebirr'
    payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    order_status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Order Items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_name VARCHAR(100) NOT NULL, -- Storing name directly for simplicity vs product_id if product catalog changes
    quantity INT NOT NULL,
    price_per_unit DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id)
);

-- Feedback table
CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(100), -- Optional if anonymous
    feedback_type ENUM('good', 'bad', 'suggestion', 'other') NOT NULL,
    rating INT, -- 1-5 stars
    comments TEXT,
    contact_preference VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert initial products (matching order.js)
INSERT INTO products (name, description, price, image_url) VALUES
('Jebena Buna', 'Traditional Ethiopian coffee brewed in a clay pot for rich aroma.', 50.00, 'img/buna.png'),
('Macchiato', 'Strong espresso mixed with milk, the pride of Ethiopian coffee.', 80.00, 'img/macchiato.png'),
('Coffee Spris', 'A unique layered drink combining Ethiopian coffee with aromatic tea for a refreshing taste.', 30.00, 'img/spris.png'),
('Lemon Coffee', 'A refreshing blend of bold coffee with a hint of zesty lemon flavor.', 40.00, 'img/lemon.png'),
('Mocha coffee', 'A rich and smooth coffee made with espresso, chocolate, and steamed milk.', 60.00, 'img/mocha.png'),
('Butter Coffee', 'A traditional Ethiopian coffee blended with rich butter for a smooth, energizing taste.', 80.00, 'img/butter.png');
-- Admin management table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    role VARCHAR(50) NOT NULL,
    privileges JSON NOT NULL,
    avatar VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Initial Admins
-- Note: In a real app, passwords should be hashed. Using plain text for persistence with previous hardcoded logic.
INSERT IGNORE INTO admins (username, password, name, role, privileges, avatar) VALUES 
('admin', 'admin123', 'System Admin', 'System Administrator', '{
    "systemControl": true,
    "financialAccess": false,
    "projectManagement": true,
    "userManagement": true,
    "settingsAccess": true,
    "messageAll": true,
    "addMenu": true,
    "editMenu": true,
    "deleteMenu": true,
    "generateReports": true,
    "manageUsers": true,
    "viewAllMessages": true
}', 'https://ui-avatars.com/api/?name=System+Admin&background=764ba2&color=fff&size=128'),
('finance', 'finance123', 'Financial Admin', 'Financial Controller', '{
    "systemControl": false,
    "financialAccess": true,
    "projectManagement": false,
    "userManagement": false,
    "settingsAccess": false,
    "messageAll": false,
    "addMenu": false,
    "editMenu": false,
    "deleteMenu": false,
    "generateReports": true,
    "manageUsers": false,
    "viewAllMessages": false
}', 'https://ui-avatars.com/api/?name=Financial+Admin&background=2ecc71&color=fff&size=128'),
('manager', 'manager123', 'Project Manager', 'Project Manager', '{
    "systemControl": false,
    "financialAccess": false,
    "projectManagement": true,
    "userManagement": false,
    "settingsAccess": false,
    "messageAll": false,
    "addMenu": true,
    "editMenu": true,
    "deleteMenu": true,
    "generateReports": false,
    "manageUsers": false,
    "viewAllMessages": false
}', 'https://ui-avatars.com/api/?name=Project+Manager&background=e74c3c&color=fff&size=128');
