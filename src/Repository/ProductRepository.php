<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Product;
use PDO;

final class ProductRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /** @return Product[] */
    public function all(): array
    {
        $stmt = $this->pdo->prepare('SELECT id, name, price, stock FROM products ORDER BY id');
        $stmt->execute();
        $rows = $stmt->fetchAll();

        return array_map(
            static fn (array $r): Product => new Product((int) $r['id'], (string) $r['name'], (float) $r['price'], (int) $r['stock']),
            $rows,
        );
    }

    public function find(int $id): ?Product
    {
        $stmt = $this->pdo->prepare('SELECT id, name, price, stock FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        if ($row === false) {
            return null;
        }

        return new Product((int) $row['id'], (string) $row['name'], (float) $row['price'], (int) $row['stock']);
    }

    public function create(string $name, float $price, int $stock): int
    {
        $sql = 'INSERT INTO products (name, price, stock) VALUES (:name, :price, :stock)';
        $this->pdo->prepare($sql)->execute(['name' => $name, 'price' => $price, 'stock' => $stock]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, string $name, float $price, int $stock): void
    {
        $sql = 'UPDATE products SET name = :name, price = :price, stock = :stock WHERE id = :id';
        $this->pdo->prepare($sql)->execute(['id' => $id, 'name' => $name, 'price' => $price, 'stock' => $stock]);
    }

    public function delete(int $id): void
    {
        $this->pdo->prepare('DELETE FROM products WHERE id = :id')->execute(['id' => $id]);
    }

    /** Atomically decrement stock; returns false when not enough stock. */
    public function decrementStock(int $id, int $quantity): bool
    {
        $stmt = $this->pdo->prepare('UPDATE products SET stock = stock - :qty WHERE id = :id AND stock >= :qty2');
        $stmt->execute(['qty' => $quantity, 'id' => $id, 'qty2' => $quantity]);

        return $stmt->rowCount() === 1;
    }
}
