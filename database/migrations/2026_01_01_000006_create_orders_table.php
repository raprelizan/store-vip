<?php

return function (PDO $pdo): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        product_id INT NOT NULL,
        full_name VARCHAR(160) NOT NULL,
        phone VARCHAR(30) NOT NULL,
        wilaya_id INT NOT NULL,
        delivery_price DECIMAL(10,2) NOT NULL,
        total_price DECIMAL(10,2) NOT NULL,
        status VARCHAR(30) NOT NULL,
        created_at TIMESTAMP NULL,
        INDEX idx_orders_status (status)
    )");
};
