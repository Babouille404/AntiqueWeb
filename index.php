<?php
/**
 * Routeur principal — URLs propres.
 * Toutes les requêtes passent par ce fichier grâce au .htaccess.
 *
 * Exemples d'URLs :
 *   /AntiqueWeb/                → page d'accueil
 *   /AntiqueWeb/catalogue       → liste des produits
 *   /AntiqueWeb/connexion       → formulaire de connexion
 *   /AntiqueWeb/inscription     → formulaire d'inscription
 *   /AntiqueWeb/panier          → panier de l'utilisateur
 *   /AntiqueWeb/commandes       → historique des commandes
 *   /AntiqueWeb/commande/5      → détail de la commande n°5
 *   /AntiqueWeb/dashboard       → tableau de bord employé
 */

session_start();

// ── Base de l'application (détectée automatiquement selon le dossier de déploiement) ──
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
define('BASE', $base);

// ── Chargement ──
require_once __DIR__ . '/config/database.php';

function isLoggedIn(): bool
{
    return !empty($_SESSION['user_id']);
}

function isEmployee(): bool
{
    return !empty($_SESSION['user_role']) && $_SESSION['user_role'] === 'employe';
}

require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/controllers/CartController.php';
require_once __DIR__ . '/controllers/OrderController.php';
require_once __DIR__ . '/controllers/DashboardController.php';

// ── Récupération du chemin demandé ──
$requestUri = $_SERVER['REQUEST_URI'];
$path = parse_url($requestUri, PHP_URL_PATH);

// Retirer la base de l'URL pour ne garder que la route
$route = str_replace(BASE, '', $path);
$route = trim($route, '/');   // ex: "catalogue", "commande/5", ""

// ── Routage simple ──
switch (true) {

    // ── PAGE D'ACCUEIL ──
    case $route === '':
        (new HomeController())->index();
        break;

    // ── CATALOGUE ──
    case $route === 'catalogue':
        (new ProductController())->index();
        break;

    // ── PRODUITS (employé) ──
    case $route === 'produit/ajouter' && $_SERVER['REQUEST_METHOD'] === 'GET':
        (new ProductController())->create();
        break;
    case $route === 'produit/ajouter' && $_SERVER['REQUEST_METHOD'] === 'POST':
        (new ProductController())->store();
        break;
    case preg_match('#^produit/modifier/(\d+)$#', $route, $m) === 1 && $_SERVER['REQUEST_METHOD'] === 'GET':
        $_GET['id'] = $m[1];
        (new ProductController())->edit();
        break;
    case $route === 'produit/modifier' && $_SERVER['REQUEST_METHOD'] === 'POST':
        (new ProductController())->update();
        break;
    case $route === 'produit/supprimer' && $_SERVER['REQUEST_METHOD'] === 'POST':
        (new ProductController())->delete();
        break;

    // ── AUTHENTIFICATION ──
    case $route === 'connexion':
        (new AuthController())->login();
        break;
    case $route === 'inscription':
        (new AuthController())->register();
        break;
    case $route === 'deconnexion':
        (new AuthController())->logout();
        break;

    // ── PANIER ──
    case $route === 'panier':
        (new CartController())->index();
        break;
    case $route === 'panier/ajouter' && $_SERVER['REQUEST_METHOD'] === 'POST':
        (new CartController())->add();
        break;
    case $route === 'panier/modifier' && $_SERVER['REQUEST_METHOD'] === 'POST':
        (new CartController())->update();
        break;
    case $route === 'panier/supprimer' && $_SERVER['REQUEST_METHOD'] === 'POST':
        (new CartController())->remove();
        break;

    // ── COMMANDES ──
    case $route === 'commandes':
        (new OrderController())->index();
        break;
    case $route === 'commande/valider' && $_SERVER['REQUEST_METHOD'] === 'GET':
        (new OrderController())->checkout();
        break;
    case $route === 'commande/confirmer' && $_SERVER['REQUEST_METHOD'] === 'POST':
        (new OrderController())->confirm();
        break;
    case preg_match('#^commande/(\d+)$#', $route, $m) === 1:
        $_GET['id'] = $m[1];
        (new OrderController())->show();
        break;

    // ── DASHBOARD ──
    case $route === 'dashboard':
        (new DashboardController())->index();
        break;

    // ── 404 — route inconnue ──
    default:
        header('Location: ' . BASE . '/');
        exit;
}
