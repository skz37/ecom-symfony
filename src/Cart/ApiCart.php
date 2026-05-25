<?php

namespace App\Cart;

use App\Entity\Product;

/**
 * Stratégie simulant la gestion du panier via une API externe.
 * Permet de valider le principe Open/Closed (SOLID) : CartHandler
 * fonctionne avec n'importe quelle implémentation de CartInterface
 * sans modification.
 */
class ApiCart implements CartInterface
{
    public function add(Product $product, int $quantity): void
    {
        dd('ApiCart::add', $product->getId(), $quantity);
    }

    public function remove(int $productId): void
    {
        dd('ApiCart::remove', $productId);
    }

    public function getItems(): array
    {
        dd('ApiCart::getItems');
    }

    public function clear(): void
    {
        dd('ApiCart::clear');
    }
}
