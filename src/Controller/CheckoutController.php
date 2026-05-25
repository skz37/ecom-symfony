<?php

namespace App\Controller;

use App\Cart\CartHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CheckoutController extends AbstractController
{
    public function __construct(private CartHandler $cartHandler) {}

    #[Route('/checkout', name: 'app_checkout')]
    public function index(): Response
    {
        $items = $this->cartHandler->getItems();

        if (empty($items)) {
            return $this->redirectToRoute('app_cart');
        }

        $subtotal = array_reduce($items, fn($carry, $item) => $carry + $item->getProduct()->getPrice() * $item->getQuantity(), 0);

        return $this->render('checkout/index.html.twig', [
            'items'    => $items,
            'subtotal' => $subtotal,
            'shipping' => 10,
            'tax'      => $subtotal * 0.08,
            'total'    => $subtotal + 10 + $subtotal * 0.08,
        ]);
    }

    #[Route('/checkout/confirm', name: 'app_checkout_confirm', methods: ['POST'])]
    public function confirm(): Response
    {
        $this->cartHandler->clear();

        return $this->render('checkout/confirmation.html.twig');
    }
}
