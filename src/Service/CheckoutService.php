<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\OrderRepository;
use App\Repository\ProductRepository;
use PDO;
use RuntimeException;

/**
 * Atomic checkout: create order + decrement stock inside one SQL transaction.
 */
final class CheckoutService
{
    public function __construct(
        private readonly PDO $pdo,
        private readonly ProductRepository $products,
        private readonly OrderRepository $orders,
    ) {
    }

    /** @return int new order id @throws RuntimeException when checkout fails */
    public function placeOrder(int $userId, int $productId, int $quantity): int
    {
        if ($quantity < 1) {
            throw new RuntimeException('Quantity must be at least 1.');
        }

        $product = $this->products->find($productId);
        if ($product === null) {
            throw new RuntimeException('Product not found.');
        }

        $total = round($product->price * $quantity, 2);

        $this->pdo->beginTransaction();

        try {
            if (!$this->products->decrementStock($productId, $quantity)) {
                throw new RuntimeException('Not enough stock.');
            }

            $orderId = $this->orders->create($userId, $productId, $quantity, $total);
            $this->pdo->commit();

            return $orderId;
        } catch (RuntimeException $e) {
            $this->pdo->rollBack();

            throw $e;
        }
    }
}
