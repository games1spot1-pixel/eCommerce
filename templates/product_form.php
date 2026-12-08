<?php /** @var App\Model\Product $product */ ?>
<form method="post" action="/products/<?= $product->id ?>">
    <input type="hidden" name="id" value="<?= $product->id ?>">
    <p><label>Name <input name="name" required value="<?= e($product->name) ?>"></label></p>
    <p><label>Price <input name="price" type="number" step="0.01" min="0" required value="<?= $product->price ?>"></label></p>
    <p><label>Stock <input name="stock" type="number" min="0" required value="<?= $product->stock ?>"></label></p>
    <button type="submit">Save</button> <a href="/products">Cancel</a>
</form>
