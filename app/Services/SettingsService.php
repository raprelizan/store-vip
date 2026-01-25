<?php

namespace App\Services;

use PDO;

class SettingsService
{
    public function __construct(private PDO $pdo)
    {
    }

    public function all(): array
    {
        $stmt = $this->pdo->query('SELECT setting_key, setting_value FROM settings');
        return $stmt->fetchAll();
    }
}
