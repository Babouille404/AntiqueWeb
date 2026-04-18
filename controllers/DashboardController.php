<?php
/**
 * Contrôleur Dashboard — statistiques réservées aux employés.
 */

require_once __DIR__ . '/../models/Order.php';

class DashboardController
{
    /**
     * Affiche le tableau de bord avec les statistiques de vente.
     */
    public function index(): void
    {
        if (!isEmployee()) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Accès réservé aux employés.'];
            header('Location: ' . BASE . '/connexion');
            exit;
        }

        $pdo   = getPDO();
        $stats = Order::getStats($pdo);
        $orders = Order::getAll($pdo);

        $pageTitle = 'Tableau de bord';
        ob_start();
        require __DIR__ . '/../views/dashboard.php';
        $content = ob_get_clean();
        require __DIR__ . '/../views/layout.php';
    }
}
