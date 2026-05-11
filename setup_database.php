<?php
$servername = "localhost";
$username = "root";
$password = "";

// 1. Create Connection to MySQL (no DB selected yet)
try {
    // 1. Connect to MySQL Server (no database specified yet)
    $conn = new PDO("mysql:host=$servername", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // 2. Create Database
    $sql = "CREATE DATABASE IF NOT EXISTS coffee_shop";
    $conn->exec($sql);
    echo "Database 'coffee_shop' check/creation successful.<br>";
    
    // 3. Connect to the specific database
    $conn->exec("USE coffee_shop");
    
    // 4. Create Users Table
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        phone VARCHAR(20),
        address TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($sql);
    echo "Table 'users' check/creation successful.<br>";

    // 5. Create Products Table
    $sql = "CREATE TABLE IF NOT EXISTS products (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        price DECIMAL(10, 2) NOT NULL,
        image_url VARCHAR(255),
        category VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($sql);
    echo "Table 'products' check/creation successful.<br>";

    // 6. Create Orders Table
    $sql = "CREATE TABLE IF NOT EXISTS orders (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        user_id INT(11),
        customer_name VARCHAR(100) NOT NULL,
        customer_phone VARCHAR(20) NOT NULL,
        delivery_address TEXT NOT NULL,
        total_amount DECIMAL(10, 2) NOT NULL,
        payment_method VARCHAR(50) NOT NULL,
        payment_status VARCHAR(20) DEFAULT 'pending',
        order_status VARCHAR(20) DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
    )";
    $conn->exec($sql);
    echo "Table 'orders' check/creation successful.<br>";

    // 7. Create Order Items Table
    $sql = "CREATE TABLE IF NOT EXISTS order_items (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        order_id INT(11) NOT NULL,
        product_name VARCHAR(100) NOT NULL,
        quantity INT(11) NOT NULL,
        price_per_unit DECIMAL(10, 2) NOT NULL,
        subtotal DECIMAL(10, 2) NOT NULL,
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
    )";
    $conn->exec($sql);
    echo "Table 'order_items' check/creation successful.<br>";
    
    // 8. Create Feedback Table
    $sql = "CREATE TABLE IF NOT EXISTS feedback (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        user_id INT(11),
        feedback_type VARCHAR(20) DEFAULT 'good',
        rating INT(1),
        comments TEXT,
        contact_preference VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($sql);
    
    // Attempt to add column if table exists but column missing
    try {
        $conn->exec("ALTER TABLE feedback ADD COLUMN feedback_type VARCHAR(20) DEFAULT 'good'");
    } catch (Exception $e) { 
        // Ignore if column exists
    }
    
    echo "Table 'feedback' check/creation successful.<br>";

    // 9. Insert Sample Products (if empty)
    $stmt = $conn->query("SELECT COUNT(*) FROM products");
    if ($stmt->fetchColumn() == 0) {
        $sql = "INSERT INTO products (name, description, price, image_url, category) VALUES
        ('Jebena Buna', 'Traditional Ethiopian coffee brewed in a clay pot', 25.00, 'img/buna.png', 'Traditional'),
        ('Macchiato', 'Strong espresso stained with milk', 35.00, 'img/macchiato.png', 'Modern'),
        ('Coffee Spris', 'Layered coffee and tea', 30.00, 'img/spris.png', 'Specialty'),
        ('Lemon Coffee', 'Refreshing coffee with lemon', 30.00, 'img/lemon.png', 'Specialty'),
        ('Mocha Coffee', 'Espresso with chocolate and milk', 50.00, 'img/mocha.png', 'Modern'),
        ('Butter Coffee', 'Traditional coffee with butter', 40.00, 'img/butter.png', 'Traditional')";
        $conn->exec($sql);
        echo "Sample products inserted.<br>";
    }

    echo "<h1>✅ SETUP COMPLETE</h1>";
    echo "<p>Your database is ready. You can now try to Sign In or Order.</p>";
    echo "<a href='index.php' style='display:inline-block; padding:10px 20px; background:green; color:white; text-decoration:none; border-radius:5px;'>GO TO WEBSITE</a>";

} catch(PDOException $e) {
    echo "<h1>❌ SETUP FAILED</h1>";
    echo "Error: " . $e->getMessage();
}
?>
