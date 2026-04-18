<?php
/**
 * Contrôleur Commande — checkout, historique, détail.
 * Toutes les actions nécessitent d'être connecté.
 */

require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Cart.php';

class OrderController
{
    /**
     * Affiche la page de confirmation avant validation du panier.
     */
    public function checkout(): void
    {
        $this->requireLogin();

        $pdo       = getPDO();
        $userId    = (int) $_SESSION['user_id'];
        $cartItems = Cart::getByUser($pdo, $userId);

        if (empty($cartItems)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Votre panier est vide.'];
            header('Location: ' . BASE . '/panier');
            exit;
        }

        $total = 0.0;
        foreach ($cartItems as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $pageTitle = 'Valider ma commande';
        ob_start();
        require __DIR__ . '/../views/commande-valider.php';
        $content = ob_get_clean();
        require __DIR__ . '/../views/layout.php';
    }

    /**
     * Valide la commande : transforme le panier en commande (POST).
     */
    public function confirm(): void
    {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE . '/commande/valider');
            exit;
        }

        $pdo       = getPDO();
        $userId    = (int) $_SESSION['user_id'];
        $cartItems = Cart::getByUser($pdo, $userId);

        if (empty($cartItems)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Votre panier est vide.'];
            header('Location: ' . BASE . '/panier');
            exit;
        }

        $orderId = Order::create($pdo, $userId, $cartItems);
        Cart::clear($pdo, $userId);

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Commande #' . $orderId . ' validée avec succès !'];
        header('Location: ' . BASE . '/commandes');
        exit;
    }

    /**
     * Affiche l'historique des commandes de l'utilisateur connecté.
     */
    public function index(): void
    {
        $this->requireLogin();

        $pdo    = getPDO();
        $userId = (int) $_SESSION['user_id'];
        $orders = Order::getByUser($pdo, $userId);

        $pageTitle = 'Mes commandes';
        ob_start();
        require __DIR__ . '/../views/commandes.php';
        $content = ob_get_clean();
        require __DIR__ . '/../views/layout.php';
    }

    /**
     * Affiche le détail d'une commande.
     */
    public function show(): void
    {
        $this->requireLogin();

        $orderId = (int) ($_GET['id'] ?? 0);
        $pdo     = getPDO();
        $order   = Order::getById($pdo, $orderId);

        if (!$order || ($order['user_id'] !== (int) $_SESSION['user_id'] && !isEmployee())) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Commande introuvable.'];
            header('Location: ' . BASE . '/commandes');
            exit;
        }

        $pageTitle = 'Commande #' . $orderId;
        ob_start();
        require __DIR__ . '/../views/commande-detail.php';
        $content = ob_get_clean();
        require __DIR__ . '/../views/layout.php';
    }

    /**
     * Vérifie que l'utilisateur est connecté.
     */
    private function requireLogin(): void
    {
        if (!isLoggedIn()) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Veuillez vous connecter.'];
            header('Location: ' . BASE . '/connexion');
            exit;
        }
    }
}
