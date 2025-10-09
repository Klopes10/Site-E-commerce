<?php

namespace App\Classe;

use Symfony\Component\HttpFoundation\RequestStack;
use App\Entity\Product;

class Cart
{
    public function __construct(private RequestStack $requestStack) {}

    public function add(Product $product): void
    {
        $session = $this->requestStack->getSession();

        // Panier vide par défaut
        $cart = $session->get('cart', []);

        $id = $product->getId();
        $qty = ($cart[$id]['qty'] ?? 0) + 1;

        $cart[$id] = [
            'object' => $product, // mieux : stocker seulement l'id et recharger l'entité plus tard
            'qty'    => $qty,
        ];

        $session->set('cart', $cart);
    }

    
    public function getCart(): array
    {
        return $this->requestStack->getSession()->get('cart', []);
    }

    public function remove()
    {
        return $this->requestStack->getSession()->remove('cart');
    }

    public function decrease($id): void
    {
        $session = $this->requestStack->getSession();
        $cart = $session->get('cart', []); // ✅ valeur par défaut vide

        if (!isset($cart[$id])) {
            return; // rien à faire si le produit n’existe pas
        }

        if ($cart[$id]['qty'] > 1) {
            $cart[$id]['qty']--;
        } else {
            unset($cart[$id]);
        }

        $session->set('cart', $cart);
    }
    public function fullQuantity()
    {
        $session = $this->requestStack->getSession();
        $cart = $session->get('cart', []); // ✅ valeur par défaut vide

        $quantity = 0;

        if(!isset($cart)){
            return $quantity;
        }
        foreach($cart as $product){
            $quantity = $quantity + $product['qty'];
        }
        
        return $quantity;
    }

    public function getTotalWt()
    {
        $session = $this->requestStack->getSession();
        $cart = $session->get('cart', []); // ✅ valeur par défaut vide

        $price = 0;
        
        if(!isset($cart)){
            return $price;
        }
        
        foreach($cart as $product){
            $price = $price + ($product['object']->getPrice() * $product['qty']);
        }
        return $price;
    }
}
