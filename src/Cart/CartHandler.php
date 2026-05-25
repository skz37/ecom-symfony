<?php

namespace App\Cart;

use App\Entity\Product;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class CartHandler
{
    public function __construct(
        #[Autowire(service: SessionCart::class)]
        private CartInterface $cart,
    ) {}

    public function ajouter(Product $product, int $qty): void
    {
        $this->cart->add($product, $qty);
    }

    public function supprimer(int $id): void
    {
        $this->cart->remove($id);
    }

    public function articles(): array
    {
        return $this->cart->getItems();
    }

    public function vider(): void
    {
        $this->cart->clear();
    }
}
