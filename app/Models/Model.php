<?php

namespace App\Models;

use PDO;

abstract class Model
{
    protected static string $table = '';

    protected static function pdo(): PDO
    {
        return $GLOBALS['app_pdo'];
    }

    public static function all(): array
    {
        $stmt = self::pdo()->query('SELECT * FROM ' . static::$table);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = self::pdo()->prepare('SELECT * FROM ' . static::$table . ' WHERE id = ?');
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
}
