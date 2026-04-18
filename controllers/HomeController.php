<?php
/**
 * Contrôleur de la page d'accueil.
 */

require_once __DIR__ . '/../models/Product.php';

class HomeController
{
    /**
     * Affiche la page d'accueil avec les produits phares.
     */
    public function index(): void
    {
        $pdo = getPDO();

        // Récupération des 4 derniers produits pour la mise en avant
        $stmt = $pdo->query(
            'SELECT * FROM products WHERE stock > 0 ORDER BY created_at DESC LIMIT 4'
        );
        $featuredProducts = $stmt->fetchAll();

        $pageTitle = 'AntiqueWeb — Cafés de caractère';
        ob_start();
        require __DIR__ . '/../views/accueil.php';
        $content = ob_get_clean();
        require __DIR__ . '/../views/layout.php';
    }
}
