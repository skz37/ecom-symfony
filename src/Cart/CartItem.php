<?php

namespace App\Cart;

use App\Entity\Product;

class CartItem
{
    public function __construct(
        private Product $product,
        private int $quantity = 1,
    ) {}

    public function getProduct(): Product
    {
        return $this->product;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function setQuantity(int $quantity): static
    {
        $this->quantity = $quantity;
        return $this;
    }

    public function increaseQuantity(int $amount): static
    {
        $this->quantity += $amount;
        return $this;
    }
}
