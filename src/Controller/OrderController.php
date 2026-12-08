<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\OrderRepository;
use App\Service\CheckoutService;
use RuntimeException;

final class OrderController
{
    public function __construct(
        private readonly CheckoutService $checkout,
        private readonly OrderRepository $orders,
    ) {
    }

    /** Atomic multi-step action demonstrating a SQL transaction. */
    /** @param array<string, string> $params Route parameters */
    public function store(array $params): void
    {
        try {
            $orderId = $this->checkout->placeOrder(
                (int) $_SESSION['user_id'],
                (int) $params['id'],
                (int) ($_POST['quantity'] ?? 0),
            );
            flash("Order #{$orderId} placed.");
        } catch (RuntimeException $e) {
            flash($e->getMessage(), true);
        }

        header('Location: /orders');
    }

    public function index(): void
    {
        render('orders', [
            'title' => 'My orders',
            'orders' => $this->orders->forUser((int) $_SESSION['user_id']),
        ]);
    }
}
