<?php

declare(strict_types=1);

namespace App\Tests;

use App\Repository\OrderRepository;
use App\Repository\ProductRepository;
use App\Repository\UserRepository;
use App\Service\AuthService;
use App\Service\CheckoutService;
use PDO;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class CheckoutTest extends TestCase
{
    private PDO $pdo;
    private int $userId;

    protected function setUp(): void
    {
        // In-memory SQLite, fresh schema per test.
        $this->pdo = new PDO('sqlite::memory:', options: [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $this->pdo->exec(file_get_contents(dirname(__DIR__) . '/schema.sql') ?: '');

        $users = new UserRepository($this->pdo);
        $this->assertNull((new AuthService($users))->register('a@b.com', 'password123'));
        $this->userId = (int) $users->findByEmail('a@b.com')->id;
    }

    public function testPlaceOrderCreatesOrderAndDecrementsStock(): void
    {
        $products = new ProductRepository($this->pdo);
        $productId = $products->create('Widget', 2.50, 10);

        $orderId = (new CheckoutService($this->pdo, $products, new OrderRepository($this->pdo)))
            ->placeOrder($this->userId, $productId, 4);

        $this->assertGreaterThan(0, $orderId);
        $this->assertSame(6, $products->find($productId)->stock);
    }

    public function testInsufficientStockRollsBackTransaction(): void
    {
        $products = new ProductRepository($this->pdo);
        $productId = $products->create('Widget', 2.50, 1);

        $checkout = new CheckoutService($this->pdo, $products, new OrderRepository($this->pdo));

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Not enough stock.');

        try {
            $checkout->placeOrder($this->userId, $productId, 5);
        } finally {
            // Stock unchanged and no order row: the transaction was rolled back.
            $this->assertSame(1, $products->find($productId)->stock);
            $this->assertCount(0, (new OrderRepository($this->pdo))->forUser($this->userId));
        }
    }

    public function testUnknownProductThrows(): void
    {
        $checkout = new CheckoutService($this->pdo, new ProductRepository($this->pdo), new OrderRepository($this->pdo));

        $this->expectException(RuntimeException::class);
        $checkout->placeOrder($this->userId, 999, 1);
    }
}
