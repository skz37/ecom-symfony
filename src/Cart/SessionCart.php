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
        private ProductRepository $productRepository,
    ) {}

    public function add(Product $product, int $quantity): void
    {
        $cart = $this->getRawCart();
        $id = $product->getId();

        if (isset($cart[$id])) {
            $cart[$id] += $quantity;
        } else {
            $cart[$id] = $quantity;
        }

        $this->save($cart);
    }

    public function remove(int $productId): void
    {
        $cart = $this->getRawCart();
        unset($cart[$productId]);
        $this->save($cart);
    }

    public function getItems(): array
    {
        $items = [];
        foreach ($this->getRawCart() as $productId => $quantity) {
            $product = $this->productRepository->find($productId);
            if ($product) {
                $items[] = new CartItem($product, $quantity);
            }
        }
        return $items;
    }

    public function clear(): void
    {
        $this->save([]);
    }

    /** @return array<int, int> */
    private function getRawCart(): array
    {
        return $this->requestStack->getSession()->get(self::SESSION_KEY, []);
    }

    private function save(array $cart): void
    {
        $this->requestStack->getSession()->set(self::SESSION_KEY, $cart);
    }
}
