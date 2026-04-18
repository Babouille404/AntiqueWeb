<?php
/**
 * Modèle Cart — gestion du panier persistant en base de données.
 * Toutes les requêtes utilisent des requêtes préparées PDO.
 */
class Cart
{
    /**
     * Retourne tous les articles du panier d'un utilisateur, avec les détails du produit.
     *
     * @param PDO $pdo
     * @param int $userId
     * @return array
     */
    public static function getByUser(PDO $pdo, int $userId): array
    {
        $stmt = $pdo->prepare(
            'SELECT ci.id, ci.quantity, p.id AS product_id, p.name, p.price, p.image, p.stock
             FROM cart_items ci
             JOIN products p ON p.id = ci.product_id
             WHERE ci.user_id = :user_id
             ORDER BY ci.added_at ASC'
        );
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Ajoute un produit au panier ou incrémente sa quantité s'il est déjà présent.
     *
     * @param PDO $pdo
     * @param int $userId
     * @param int $productId
     * @param int $qty
     * @return void
     */
    public static function add(PDO $pdo, int $userId, int $productId, int $qty = 1): void
    {
        // Vérifier si l'article est déjà dans le panier
        $stmt = $pdo->prepare(
            'SELECT id, quantity FROM cart_items WHERE user_id = :user_id AND product_id = :product_id LIMIT 1'
        );
        $stmt->execute([':user_id' => $userId, ':product_id' => $productId]);
        $existing = $stmt->fetch();

        if ($existing) {
            // Incrémenter la quantité existante
            $stmt = $pdo->prepare('UPDATE cart_items SET quantity = quantity + :qty WHERE id = :id');
            $stmt->execute([':qty' => $qty, ':id' => $existing['id']]);
        } else {
            // Insérer un nouvel article
            $stmt = $pdo->prepare(
                'INSERT INTO cart_items (user_id, product_id, quantity) VALUES (:user_id, :product_id, :qty)'
            );
            $stmt->execute([':user_id' => $userId, ':product_id' => $productId, ':qty' => $qty]);
        }
    }

    /**
     * Met à jour la quantité d'un article du panier.
     *
     * @param PDO $pdo
     * @param int $cartItemId
     * @param int $qty
     * @return void
     */
    public static function updateQuantity(PDO $pdo, int $cartItemId, int $qty): void
    {
        $stmt = $pdo->prepare('UPDATE cart_items SET quantity = :qty WHERE id = :id');
        $stmt->execute([':qty' => $qty, ':id' => $cartItemId]);
    }

    /**
     * Supprime un article du panier.
     *
     * @param PDO $pdo
     * @param int $cartItemId
     * @return void
     */
    public static function remove(PDO $pdo, int $cartItemId): void
    {
        $stmt = $pdo->prepare('DELETE FROM cart_items WHERE id = :id');
        $stmt->execute([':id' => $cartItemId]);
    }

    /**
     * Vide entièrement le panier d'un utilisateur.
     *
     * @param PDO $pdo
     * @param int $userId
     * @return void
     */
    public static function clear(PDO $pdo, int $userId): void
    {
        $stmt = $pdo->prepare('DELETE FROM cart_items WHERE user_id = :user_id');
        $stmt->execute([':user_id' => $userId]);
    }
}
