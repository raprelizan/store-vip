<?php

namespace Database\Seeders;

use PDO;

class PageSeeder
{
    public function __construct(private PDO $pdo)
    {
    }

    public function run(): void
    {
        $pages = [
            ['About', 'about', 'About our store.'],
            ['Privacy Policy', 'privacy', 'Privacy policy details.'],
            ['Terms', 'terms', 'Terms and conditions.'],
            ['Returns', 'returns', 'Returns policy details.'],
        ];

        foreach ($pages as $page) {
            $stmt = $this->pdo->prepare('INSERT INTO pages (title, slug, content, created_at) VALUES (?, ?, ?, NOW())');
            $stmt->execute([$page[0], $page[1], $page[2]]);
        }
    }
}
