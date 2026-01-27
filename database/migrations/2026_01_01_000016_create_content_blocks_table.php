<?php

return function (PDO $pdo): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS content_blocks (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(160) NOT NULL,
        target_type VARCHAR(20) NOT NULL,
        target_slug VARCHAR(160) NULL,
        position VARCHAR(20) NOT NULL DEFAULT 'bottom',
        content TEXT NOT NULL,
        sort_order INT NOT NULL DEFAULT 0,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP NULL
    )");
};
