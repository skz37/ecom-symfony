<?php

namespace App\Controller;

use App\Cart\CartHandler;
use App\Entity\Product;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CartController extends AbstractController
{
    public function __construct(private CartHandler $cart) {}

    #[Route('/cart', name: 'app_cart')]
    public function index(): Response
    {
        return $this->render('cart/index.html.twig', [
            'items' => $this->cart->articles(),
        ]);
    }

    #[Route('/cart/add/{id}', name: 'app_cart_add', methods: ['POST'])]
    public function ajouterProduit(Product $product, Request $request): Response
    {
        $qty = max(1, (int) $request->request->get('quantity', 1));
        $this->cart->ajouter($product, $qty);
        $this->addFlash('success', $product->getName() . ' ajouté au panier !');

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/remove/{id}', name: 'app_cart_remove')]
    public function supprimerProduit(int $id): Response
    {
        $this->cart->supprimer($id);
        return $this->redirectToRoute('app_cart');
    }
}
