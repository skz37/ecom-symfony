<?php

namespace App\Controller;

use App\Cart\CartHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CheckoutController extends AbstractController
{
    public function __construct(private CartHandler $cart) {}

    #[Route('/checkout', name: 'app_checkout')]
    public function index(): Response
    {
        $items = $this->cart->articles();

        if (empty($items)) {
            return $this->redirectToRoute('app_cart');
        }

        $sousTotal = array_reduce($items, fn($acc, $item) => $acc + $item->getProduct()->getPrice() * $item->getQuantity(), 0);

        return $this->render('checkout/index.html.twig', [
            'items'    => $items,
            'subtotal' => $sousTotal,
            'shipping' => 10,
            'tax'      => $sousTotal * 0.08,
            'total'    => $sousTotal + 10 + $sousTotal * 0.08,
        ]);
    }

    #[Route('/checkout/confirm', name: 'app_checkout_confirm', methods: ['POST'])]
    public function confirmer(): Response
    {
        $this->cart->vider();
        return $this->render('checkout/confirmation.html.twig');
    }
}
