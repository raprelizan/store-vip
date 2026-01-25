<?php

namespace App\Support;

class Config
{
    public static function load(): array
    {
        $app = require __DIR__ . '/../../config/app.php';
        $database = require __DIR__ . '/../../config/database.php';
        $security = require __DIR__ . '/../../config/security.php';
        $settings = require __DIR__ . '/../../config/settings.php';

        return [
            'app' => $app,
            'database' => $database,
            'security' => $security,
            'settings' => $settings,
        ];
    }
}
