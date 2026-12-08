<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\ProductRepository;

/**
 * Product CRUD (list/read/create/update/delete).
 */
final class ProductController
{
    public function __construct(private readonly ProductRepository $products)
    {
    }

    public function index(): void
    {
        render('products', ['title' => 'Products', 'products' => $this->products->all()]);
    }

    public function create(): void
    {
        $this->save();
        flash('Product created.');
        header('Location: /products');
    }

    /** @param array<string, string> $params Route parameters */
    public function edit(array $params): void
    {
        $product = $this->products->find((int) $params['id']);

        if ($product === null) {
            $this->notFound();
        }

        render('product_form', ['title' => 'Edit product', 'product' => $product]);
    }

    /** @param array<string, string> $params Route parameters */
    public function update(array $params): void
    {
        $this->save();
        flash('Product updated.');
        header('Location: /products');
    }

    /** @param array<string, string> $params Route parameters */
    public function destroy(array $params): void
    {
        $this->products->delete((int) $params['id']);
        flash('Product deleted.');
        header('Location: /products');
    }

    private function save(): void
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $price = (float) ($_POST['price'] ?? 0);
        $stock = (int) ($_POST['stock'] ?? 0);

        if ($name === '' || $price < 0 || $stock < 0) {
            flash('Invalid product data.', true);
            header('Location: /products');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->products->update($id, $name, $price, $stock);
        } else {
            $this->products->create($name, $price, $stock);
        }
    }

    private function notFound(): never
    {
        http_response_code(404);
        render('error', ['title' => 'Not found', 'message' => 'Product not found.']);
        exit;
    }
}
