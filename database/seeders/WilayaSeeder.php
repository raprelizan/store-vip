<?php

namespace Database\Seeders;

use App\Support\AlgeriaWilayas;
use PDO;

class WilayaSeeder
{
    public function __construct(private PDO $pdo)
    {
    }

    public function run(): void
    {
        foreach (AlgeriaWilayas::list() as $name) {
            $stmt = $this->pdo->prepare('INSERT INTO wilayas (name, delivery_price, office_price, is_enabled) VALUES (?, 500, 300, 1)');
            $stmt->execute([$name]);
        }
    }
}
