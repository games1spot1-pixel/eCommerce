<?php /** @var App\Model\Product[] $products */ ?>
<h2>Add product</h2>
<form method="post" action="/products">
    <input name="name" placeholder="Name" required>
    <input name="price" type="number" step="0.01" min="0" placeholder="Price" required>
    <input name="stock" type="number" min="0" placeholder="Stock" required>
    <button type="submit">Add</button>
</form>

<h2>Catalog</h2>
<table>
    <tr><th>Name</th><th>Price</th><th>Stock</th><th>Actions</th></tr>
    <?php foreach ($products as $p): ?>
        <tr>
            <td><?= e($p->name) ?></td>
            <td>$<?= number_format($p->price, 2) ?></td>
            <td><?= $p->stock ?></td>
            <td>
                <a href="/products/<?= $p->id ?>/edit">Edit</a>
                <form class="inline" method="post" action="/products/<?= $p->id ?>/delete">
                    <button type="submit">Delete</button>
                </form>
                <?php if ($p->stock > 0): ?>
                    <form class="inline" method="post" action="/products/<?= $p->id ?>/order">
                        <input type="number" name="quantity" value="1" min="1" max="<?= $p->stock ?>" style="width:4rem">
                        <button type="submit">Buy</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
