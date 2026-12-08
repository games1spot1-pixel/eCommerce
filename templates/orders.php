<?php /** @var array<int, array<string, mixed>> $orders */ ?>
<?php if ($orders === []): ?>
    <p>No orders yet. <a href="/products">Buy something!</a></p>
<?php else: ?>
    <table>
        <tr><th>#</th><th>Product</th><th>Qty</th><th>Total</th><th>Date</th></tr>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td><?= (int) $o['id'] ?></td>
                <td><?= e((string) $o['name']) ?></td>
                <td><?= (int) $o['quantity'] ?></td>
                <td>$<?= number_format((float) $o['total'], 2) ?></td>
                <td><?= e((string) $o['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
