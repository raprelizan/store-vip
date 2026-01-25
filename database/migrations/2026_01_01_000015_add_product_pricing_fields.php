<?php

return function (PDO $pdo): void {
    $pdo->exec("ALTER TABLE products ADD COLUMN IF NOT EXISTS original_price DECIMAL(10,2) NULL AFTER description");
};
