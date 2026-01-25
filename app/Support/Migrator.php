<?php

namespace App\Support;

use PDO;

class Migrator
{
    public static function run(PDO $pdo): void
    {
        $files = glob(__DIR__ . '/../../database/migrations/*.php');
        sort($files);
        foreach ($files as $file) {
            $migration = require $file;
            if (is_callable($migration)) {
                $migration($pdo);
            }
        }
    }
}
