<?php
// Modele/cart.php

class Cart {
    private array $items = []; // ['productId' => ['product' => [...], 'quantite' => int]]

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (isset($_SESSION['cart'])) {
            $this->items = $_SESSION['cart'];
        }
    }

    // Ajouter ou incrémenter un produit
    public function addItem(array $product, int $quantite = 1): void {
        $id = $product['id'];
        if (isset($this->items[$id])) {
            $this->items[$id]['quantite'] += $quantite;
        } else {
            $this->items[$id] = [
                'product'  => $product,
                'quantite' => $quantite
            ];
        }
        $this->save();
    }

    // Modifier la quantité d'un article
    public function updateQuantite(int $productId, int $quantite): void {
        if ($quantite <= 0) {
            $this->removeItem($productId);
            return;
        }
        if (isset($this->items[$productId])) {
            $this->items[$productId]['quantite'] = $quantite;
            $this->save();
        }
    }

    // Supprimer un article
    public function removeItem(int $productId): void {
        unset($this->items[$productId]);
        $this->save();
    }

    // Vider le panier
    public function clear(): void {
        $this->items = [];
        $this->save();
    }

    // Calcul du total TTC
    public function getTotal(): float {
        $total = 0.0;
        foreach ($this->items as $item) {
            $total += $item['product']['prixVente'] * $item['quantite'];
        }
        return round($total, 2);
    }

    public function getItems(): array {
        return $this->items;
    }

    public function isEmpty(): bool {
        return empty($this->items);
    }

    public function countItems(): int {
        return array_sum(array_column($this->items, 'quantite'));
    }

    // Persister en session
    private function save(): void {
        $_SESSION['cart'] = $this->items;
    }
}