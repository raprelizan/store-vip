<?php

return function (PDO $pdo): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS script_snippets (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(160) NOT NULL,
        placement VARCHAR(20) NOT NULL,
        script TEXT NOT NULL,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP NULL
    )");
};
