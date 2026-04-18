<?php
/**
 * Contrôleur Produit — catalogue, création, modification, suppression.
 * Les actions create, edit, update, delete sont réservées aux employés.
 */

require_once __DIR__ . '/../models/Product.php';

class ProductController
{
    /**
     * Affiche le catalogue de produits (accessible à tous).
     */
    public function index(): void
    {
        $pdo      = getPDO();
        $category = $_GET['category'] ?? '';

        if ($category !== '') {
            $products = Product::getByCategory($pdo, $category);
        } else {
            $products = Product::getAll($pdo);
        }

        $stmt       = $pdo->query('SELECT DISTINCT category FROM products WHERE category != "" ORDER BY category ASC');
        $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $pageTitle = 'Catalogue — Cafés Antique';
        ob_start();
        require __DIR__ . '/../views/catalogue.php';
        $content = ob_get_clean();
        require __DIR__ . '/../views/layout.php';
    }

    /**
     * Affiche le formulaire d'ajout d'un produit (employé seulement).
     */
    public function create(): void
    {
        $this->requireEmployee();

        $pageTitle = 'Ajouter un produit';
        ob_start();
        require __DIR__ . '/../views/produit-ajouter.php';
        $content = ob_get_clean();
        require __DIR__ . '/../views/layout.php';
    }

    /**
     * Traite la soumission du formulaire d'ajout (POST, employé seulement).
     */
    public function store(): void
    {
        $this->requireEmployee();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE . '/produit/ajouter');
            exit;
        }

        $data = [
            'name'        => trim($_POST['name']        ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'price'       => (float) ($_POST['price']   ?? 0),
            'stock'       => (int)   ($_POST['stock']   ?? 0),
            'image'       => trim($_POST['image']       ?? ''),
            'category'    => trim($_POST['category']    ?? ''),
        ];

        if ($data['name'] === '' || $data['price'] <= 0) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Le nom et le prix sont obligatoires.'];
            header('Location: ' . BASE . '/produit/ajouter');
            exit;
        }

        Product::create(getPDO(), $data);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Produit ajouté avec succès.'];
        header('Location: ' . BASE . '/catalogue');
        exit;
    }

    /**
     * Affiche le formulaire de modification d'un produit (employé seulement).
     */
    public function edit(): void
    {
        $this->requireEmployee();

        $id      = (int) ($_GET['id'] ?? 0);
        $pdo     = getPDO();
        $product = Product::getById($pdo, $id);

        if (!$product) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Produit introuvable.'];
            header('Location: ' . BASE . '/catalogue');
            exit;
        }

        $pageTitle = 'Modifier ' . htmlspecialchars($product['name']);
        ob_start();
        require __DIR__ . '/../views/produit-modifier.php';
        $content = ob_get_clean();
        require __DIR__ . '/../views/layout.php';
    }

    /**
     * Traite la soumission du formulaire de modification (POST, employé seulement).
     */
    public function update(): void
    {
        $this->requireEmployee();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE . '/catalogue');
            exit;
        }

        $id   = (int) ($_POST['id'] ?? 0);
        $data = [
            'name'        => trim($_POST['name']        ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'price'       => (float) ($_POST['price']   ?? 0),
            'stock'       => (int)   ($_POST['stock']   ?? 0),
            'image'       => trim($_POST['image']       ?? ''),
            'category'    => trim($_POST['category']    ?? ''),
        ];

        if ($data['name'] === '' || $data['price'] <= 0) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Le nom et le prix sont obligatoires.'];
            header('Location: ' . BASE . '/produit/modifier/' . $id);
            exit;
        }

        Product::update(getPDO(), $id, $data);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Produit mis à jour avec succès.'];
        header('Location: ' . BASE . '/catalogue');
        exit;
    }

    /**
     * Supprime un produit (POST, employé seulement).
     */
    public function delete(): void
    {
        $this->requireEmployee();

        $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);

        if ($id > 0) {
            Product::delete(getPDO(), $id);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Produit supprimé.'];
        }

        header('Location: ' . BASE . '/catalogue');
        exit;
    }

    /**
     * Vérifie que l'utilisateur connecté est un employé.
     */
    private function requireEmployee(): void
    {
        if (!isEmployee()) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Accès réservé aux employés.'];
            header('Location: ' . BASE . '/connexion');
            exit;
        }
    }
}
