<?php

return function (PDO $pdo): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS visit_dailies (
        id INT AUTO_INCREMENT PRIMARY KEY,
        visit_date DATE NOT NULL,
        fingerprint VARCHAR(64) NOT NULL,
        created_at TIMESTAMP NULL,
        INDEX idx_visit_date (visit_date)
    )");
};
