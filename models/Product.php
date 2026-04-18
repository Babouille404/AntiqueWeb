<?php
/**
 * Modèle Product — gestion des produits (cafés) en base de données.
 * Toutes les requêtes utilisent des requêtes préparées PDO.
 */
class Product
{
    /**
     * Retourne tous les produits, triés par nom.
     *
     * @param PDO $pdo
     * @return array
     */
    public static function getAll(PDO $pdo): array
    {
        $stmt = $pdo->query('SELECT * FROM products ORDER BY name ASC');
        return $stmt->fetchAll();
    }

    /**
     * Retourne un produit par son identifiant.
     *
     * @param PDO $pdo
     * @param int $id
     * @return array|false
     */
    public static function getById(PDO $pdo, int $id): array|false
    {
        $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Retourne les produits d'une catégorie donnée.
     *
     * @param PDO    $pdo
     * @param string $category
     * @return array
     */
    public static function getByCategory(PDO $pdo, string $category): array
    {
        $stmt = $pdo->prepare('SELECT * FROM products WHERE category = :category ORDER BY name ASC');
        $stmt->execute([':category' => $category]);
        return $stmt->fetchAll();
    }

    /**
     * Crée un nouveau produit en base.
     *
     * @param PDO    $pdo
     * @param array  $data  Clés : name, description, price, stock, image, category
     * @return int   Identifiant du produit créé
     */
    public static function create(PDO $pdo, array $data): int
    {
        $stmt = $pdo->prepare(
            'INSERT INTO products (name, description, price, stock, image, category)
             VALUES (:name, :description, :price, :stock, :image, :category)'
        );
        $stmt->execute([
            ':name'        => $data['name'],
            ':description' => $data['description'] ?? '',
            ':price'       => $data['price'],
            ':stock'       => $data['stock'],
            ':image'       => $data['image'] ?? '',
            ':category'    => $data['category'] ?? '',
        ]);
        return (int) $pdo->lastInsertId();
    }

    /**
     * Met à jour un produit existant.
     *
     * @param PDO   $pdo
     * @param int   $id
     * @param array $data  Clés : name, description, price, stock, image, category
     * @return void
     */
    public static function update(PDO $pdo, int $id, array $data): void
    {
        $stmt = $pdo->prepare(
            'UPDATE products
             SET name = :name, description = :description, price = :price,
                 stock = :stock, image = :image, category = :category
             WHERE id = :id'
        );
        $stmt->execute([
            ':name'        => $data['name'],
            ':description' => $data['description'] ?? '',
            ':price'       => $data['price'],
            ':stock'       => $data['stock'],
            ':image'       => $data['image'] ?? '',
            ':category'    => $data['category'] ?? '',
            ':id'          => $id,
        ]);
    }

    /**
     * Supprime un produit par son identifiant.
     *
     * @param PDO $pdo
     * @param int $id
     * @return void
     */
    public static function delete(PDO $pdo, int $id): void
    {
        $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    /**
     * Décrémente le stock d'un produit d'une quantité donnée.
     *
     * @param PDO $pdo
     * @param int $id
     * @param int $qty
     * @return void
     */
    public static function decrementStock(PDO $pdo, int $id, int $qty): void
    {
        $stmt = $pdo->prepare('UPDATE products SET stock = stock - :qty WHERE id = :id');
        $stmt->execute([':qty' => $qty, ':id' => $id]);
    }
}
