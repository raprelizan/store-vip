<?php

namespace Database\Seeders;

use PDO;

class SettingsSeeder
{
    public function __construct(private PDO $pdo)
    {
    }

    public function run(): void
    {
        $settings = [
            ['store_name', 'Store VIP'],
            ['contact_phone', '+21300000000'],
            ['whatsapp_enabled', '1'],
            ['maintenance', '0'],
        ];

        foreach ($settings as $setting) {
            $stmt = $this->pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)');
            $stmt->execute([$setting[0], $setting[1]]);
        }
    }
}
