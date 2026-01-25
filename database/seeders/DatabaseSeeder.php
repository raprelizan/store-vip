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
        (new WilayaSeeder($this->pdo))->run();
        (new CategorySeeder($this->pdo))->run();
        (new ProductSeeder($this->pdo))->run();
        (new PageSeeder($this->pdo))->run();
        (new SettingsSeeder($this->pdo))->run();
    }
}
