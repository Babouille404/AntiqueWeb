<?php
/**
 * Contrôleur Panier — affichage, ajout, mise à jour, suppression.
 * Toutes les actions nécessitent d'être connecté.
 */

require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/Product.php';

class CartController
{
    /**
     * Affiche le contenu du panier de l'utilisateur connecté.
     */
    public function index(): void
    {
        $this->requireLogin();

        $pdo       = getPDO();
        $userId    = (int) $_SESSION['user_id'];
        $cartItems = Cart::getByUser($pdo, $userId);

        $total = 0.0;
        foreach ($cartItems as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $pageTitle = 'Mon panier';
        ob_start();
        require __DIR__ . '/../views/panier.php';
        $content = ob_get_clean();
        require __DIR__ . '/../views/layout.php';
    }

    /**
     * Ajoute un produit au panier (POST).
     */
    public function add(): void
    {
        $this->requireLogin();

        $productId = (int) ($_POST['product_id'] ?? 0);
        $qty       = max(1, (int) ($_POST['quantity'] ?? 1));

        if ($productId <= 0) {
            header('Location: ' . BASE . '/catalogue');
            exit;
        }

        $pdo     = getPDO();
        $product = Product::getById($pdo, $productId);

        if (!$product || $product['stock'] < $qty) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Stock insuffisant ou produit introuvable.'];
            header('Location: ' . BASE . '/catalogue');
            exit;
        }

        Cart::add($pdo, (int) $_SESSION['user_id'], $productId, $qty);
        $_SESSION['flash'] = ['type' => 'success', 'message' => htmlspecialchars($product['name']) . ' ajouté au panier.'];
        header('Location: ' . BASE . '/panier');
        exit;
    }

    /**
     * Met à jour la quantité d'un article du panier (POST).
     */
    public function update(): void
    {
        $this->requireLogin();

        $cartItemId = (int) ($_POST['cart_item_id'] ?? 0);
        $qty        = (int) ($_POST['quantity']      ?? 0);

        if ($cartItemId > 0 && $qty > 0) {
            Cart::updateQuantity(getPDO(), $cartItemId, $qty);
        } elseif ($cartItemId > 0 && $qty <= 0) {
            Cart::remove(getPDO(), $cartItemId);
        }

        header('Location: ' . BASE . '/panier');
        exit;
    }

    /**
     * Supprime un article du panier (POST).
     */
    public function remove(): void
    {
        $this->requireLogin();

        $cartItemId = (int) ($_POST['cart_item_id'] ?? 0);

        if ($cartItemId > 0) {
            Cart::remove(getPDO(), $cartItemId);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Article retiré du panier.'];
        }

        header('Location: ' . BASE . '/panier');
        exit;
    }

    /**
     * Vérifie que l'utilisateur est connecté.
     */
    private function requireLogin(): void
    {
        if (!isLoggedIn()) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Veuillez vous connecter pour accéder au panier.'];
            header('Location: ' . BASE . '/connexion');
            exit;
        }
    }
}
