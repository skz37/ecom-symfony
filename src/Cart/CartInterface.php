<?php

namespace App\Cart;

use App\Entity\Product;

interface CartInterface
{
    public function add(Product $product, int $quantity): void;

    public function remove(int $productId): void;

    /** @return CartItem[] */
    public function getItems(): array;

    public function clear(): void;
}
