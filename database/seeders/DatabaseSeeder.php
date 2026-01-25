<?php

namespace Database\Seeders;

use PDO;

class DatabaseSeeder
{
    public function __construct(private PDO $pdo)
    {
    }

    public function run(): void
    {
        require_once __DIR__ . '/WilayaSeeder.php';
        require_once __DIR__ . '/CategorySeeder.php';
        require_once __DIR__ . '/ProductSeeder.php';
        require_once __DIR__ . '/PageSeeder.php';
        require_once __DIR__ . '/SettingsSeeder.php';

        (new WilayaSeeder($this->pdo))->run();
        (new CategorySeeder($this->pdo))->run();
        (new ProductSeeder($this->pdo))->run();
        (new PageSeeder($this->pdo))->run();
        (new SettingsSeeder($this->pdo))->run();
    }
}
