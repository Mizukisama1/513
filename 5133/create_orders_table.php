<?php
// create_orders_table.php - 在电商数据库中创建订单表
require_once 'config/config.php';

try {
    $ecom_db = getEcommerceDB();
    
    $query = "CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        customer_id INT NOT NULL,
        customer_name VARCHAR(255) NOT NULL,
        customer_email VARCHAR(255) NOT NULL,
        customer_phone VARCHAR(20),
        order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        total_amount DECIMAL(10,2) NOT NULL,
        order_status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
        items JSON NOT NULL,
        shipping_address TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $ecom_db->exec($query);
    echo "Orders table created successfully in e-commerce database!";
    
} catch(PDOException $e) {
    echo "Error creating orders table: " . $e->getMessage();
}
?>