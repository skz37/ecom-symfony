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

    public function setQuantity(int $qty): static
    {
        $this->quantity = $qty;
        return $this;
    }

    public function ajouterQte(int $montant): static
    {
        $this->quantity += $montant;
        return $this;
    }
}
