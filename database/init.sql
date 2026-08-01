CREATE DATABASE IF NOT EXISTS tienda_demo;
USE tienda_demo;

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    preference_id VARCHAR(100) NOT NULL,
    payment_id VARCHAR(100),
    status VARCHAR(50),
    merchant_order_id VARCHAR(100),
    description VARCHAR(255) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
