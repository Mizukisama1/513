-- init_database.sql - 初始化数据库表结构

-- WordPress FluentCRM 订阅者表
CREATE TABLE IF NOT EXISTS wp_fc_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20),
    status ENUM('subscribed', 'unsubscribed', 'pending') DEFAULT 'subscribed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 插入示例客户数据
INSERT IGNORE INTO wp_fc_subscribers (first_name, last_name, email, phone, status) VALUES
('John', 'Green', 'john.green@email.com', '+1234567890', 'subscribed'),
('Sarah', 'Eco', 'sarah.eco@email.com', '+1234567891', 'subscribed'),
('Mike', 'Sustainable', 'mike.sustainable@email.com', '+1234567892', 'subscribed'),
('Lisa', 'Earth', 'lisa.earth@email.com', '+1234567893', 'subscribed'),
('David', 'Greenwood', 'david.greenwood@email.com', '+1234567894', 'subscribed');

-- 电商订单表 (在 e-commerce 数据库中运行)
CREATE TABLE IF NOT EXISTS orders (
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
);