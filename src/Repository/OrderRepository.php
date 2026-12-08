<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;

final class OrderRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function create(int $userId, int $productId, int $quantity, float $total): int
    {
        $sql = 'INSERT INTO orders (user_id, product_id, quantity, total) VALUES (:u, :p, :q, :t)';
        $this->pdo->prepare($sql)->execute(['u' => $userId, 'p' => $productId, 'q' => $quantity, 't' => $total]);

        return (int) $this->pdo->lastInsertId();
    }

    /** @return array<int, array<string, mixed>> */
    public function forUser(int $userId): array
    {
        $sql = 'SELECT o.id, p.name, o.quantity, o.total, o.created_at
                FROM orders o JOIN products p ON p.id = o.product_id
                WHERE o.user_id = :u ORDER BY o.id DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['u' => $userId]);

        return $stmt->fetchAll();
    }
}
