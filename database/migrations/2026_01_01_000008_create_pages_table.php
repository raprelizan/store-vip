<?php

return function (PDO $pdo): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS pages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(160) NOT NULL,
        slug VARCHAR(160) NOT NULL UNIQUE,
        content LONGTEXT,
        created_at TIMESTAMP NULL
    )");
};
