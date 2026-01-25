<?php

namespace Database\Seeders;

use PDO;

class ProductSeeder
{
    public function __construct(private PDO $pdo)
    {
    }

    public function run(): void
    {
        $products = [
            ['Smart Blender', 'Powerful blender for daily smoothies', 12500, 10],
            ['LED Desk Lamp', 'Minimal desk lamp with USB', 3200, 25],
            ['Wireless Earbuds', 'Noise isolation earbuds', 8200, 15],
            ['Fitness Band', 'Water resistant fitness tracker', 6500, 20],
            ['Aloe Skin Gel', 'Soothing aloe vera gel', 1800, 40],
            ['Coffee Grinder', 'Stainless steel grinder', 4500, 12],
            ['Laptop Stand', 'Ergonomic aluminum stand', 5200, 18],
            ['Travel Backpack', 'Carry-on size backpack', 7600, 14],
            ['Ceramic Diffuser', 'Aromatherapy diffuser', 3800, 22],
            ['Protein Shaker', 'Leak-proof shaker bottle', 950, 50],
        ];

        foreach ($products as $product) {
            $original = $product[2] * 1.2;
            $stmt = $this->pdo->prepare('INSERT INTO products (category_id, name, description, original_price, price, stock_quantity, is_active, created_at) VALUES (?, ?, ?, ?, ?, ?, 1, NOW())');
            $stmt->execute([1, $product[0], $product[1], $original, $product[2], $product[3]]);
        }
    }
}
