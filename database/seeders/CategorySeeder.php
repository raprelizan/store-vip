<?php

namespace Database\Seeders;

use PDO;

class CategorySeeder
{
    public function __construct(private PDO $pdo)
    {
    }

    public function run(): void
    {
        $categories = [
            'Electronics', 'Home & Kitchen', 'Beauty', 'Fitness', 'Accessories'
        ];

        foreach ($categories as $name) {
            $stmt = $this->pdo->prepare('INSERT INTO categories (name, is_active, created_at) VALUES (?, 1, NOW())');
            $stmt->execute([$name]);
        }
    }
}
