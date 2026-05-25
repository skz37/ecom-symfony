<?php

namespace App\Cart;

use App\Entity\Product;
use App\Repository\ProductRepository;
use Symfony\Component\HttpFoundation\RequestStack;

class SessionCart implements CartInterface
{
    private const SESSION_KEY = 'cart';

    public function __construct(
        private RequestStack $requestStack,
        private ProductRepository $repo,
    ) {}

    public function add(Product $product, int $quantity): void
    {
        $panier = $this->getPanier();
        $id = $product->getId();

        $panier[$id] = ($panier[$id] ?? 0) + $quantity;

        $this->sauvegarder($panier);
    }

    public function remove(int $productId): void
    {
        $panier = $this->getPanier();
        unset($panier[$productId]);
        $this->sauvegarder($panier);
    }

    public function getItems(): array
    {
        $items = [];

        foreach ($this->getPanier() as $id => $qty) {
            $product = $this->repo->find($id);
            if (!$product) continue;

            $items[] = new CartItem($product, $qty);
        }

        return $items;
    }

    public function clear(): void
    {
        $this->sauvegarder([]);
    }

    private function getPanier(): array
    {
        return $this->requestStack->getSession()->get(self::SESSION_KEY, []);
    }

    private function sauvegarder(array $panier): void
    {
        $this->requestStack->getSession()->set(self::SESSION_KEY, $panier);
    }
}
