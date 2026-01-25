<?php

namespace App\Services;

use PDO;

class AuditService
{
    public function __construct(private PDO $pdo)
    {
    }

    public function log(int $userId, string $action, string $context = ''): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO audit_logs (user_id, action, context, created_at) VALUES (?, ?, ?, NOW())');
        $stmt->execute([$userId, $action, $context]);
    }
}
