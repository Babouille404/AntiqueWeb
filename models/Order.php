<?php
/**
 * Modèle Order — gestion des commandes en base de données.
 * Toutes les requêtes utilisent des requêtes préparées PDO.
 */
class Order
{
    /**
     * Crée une commande à partir des articles du panier.
     * Insère dans orders + order_items, puis vide le panier et décrémente les stocks.
     *
     * @param PDO   $pdo
     * @param int   $userId
     * @param array $cartItems  Résultat de Cart::getByUser()
     * @return int  Identifiant de la commande créée
     */
    public static function create(PDO $pdo, int $userId, array $cartItems): int
    {
        // Calcul du total
        $total = 0.0;
        foreach ($cartItems as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Insertion de la commande
        $stmt = $pdo->prepare(
            'INSERT INTO orders (user_id, total) VALUES (:user_id, :total)'
        );
        $stmt->execute([':user_id' => $userId, ':total' => $total]);
        $orderId = (int) $pdo->lastInsertId();

        // Insertion des lignes de commande
        $stmtItem = $pdo->prepare(
            'INSERT INTO order_items (order_id, product_id, quantity, unit_price)
             VALUES (:order_id, :product_id, :quantity, :unit_price)'
        );
        $stmtStock = $pdo->prepare(
            'UPDATE products SET stock = stock - :qty WHERE id = :id'
        );

        foreach ($cartItems as $item) {
            $stmtItem->execute([
                ':order_id'   => $orderId,
                ':product_id' => $item['product_id'],
                ':quantity'   => $item['quantity'],
                ':unit_price' => $item['price'],
            ]);
            // Décrémentation du stock
            $stmtStock->execute([':qty' => $item['quantity'], ':id' => $item['product_id']]);
        }

        return $orderId;
    }

    /**
     * Retourne l'historique des commandes d'un utilisateur.
     *
     * @param PDO $pdo
     * @param int $userId
     * @return array
     */
    public static function getByUser(PDO $pdo, int $userId): array
    {
        $stmt = $pdo->prepare(
            'SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC'
        );
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Retourne toutes les commandes (usage employé).
     *
     * @param PDO $pdo
     * @return array
     */
    public static function getAll(PDO $pdo): array
    {
        $stmt = $pdo->query(
            'SELECT o.*, u.first_name, u.last_name, u.email
             FROM orders o
             JOIN users u ON u.id = o.user_id
             ORDER BY o.created_at DESC'
        );
        return $stmt->fetchAll();
    }

    /**
     * Retourne une commande avec ses lignes de détail.
     *
     * @param PDO $pdo
     * @param int $orderId
     * @return array|false
     */
    public static function getById(PDO $pdo, int $orderId): array|false
    {
        $stmt = $pdo->prepare('SELECT * FROM orders WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $orderId]);
        $order = $stmt->fetch();

        if ($order) {
            $stmtItems = $pdo->prepare(
                'SELECT oi.*, p.name
                 FROM order_items oi
                 JOIN products p ON p.id = oi.product_id
                 WHERE oi.order_id = :order_id'
            );
            $stmtItems->execute([':order_id' => $orderId]);
            $order['items'] = $stmtItems->fetchAll();
        }

        return $order;
    }

    /**
     * Retourne les statistiques pour le dashboard employé.
     * Chiffre d'affaires, nombre de commandes, top 5 produits.
     *
     * @param PDO $pdo
     * @return array  Clés : total_revenue, order_count, top_products
     */
    public static function getStats(PDO $pdo): array
    {
        // Chiffre d'affaires total et nombre de commandes
        $stmt = $pdo->query("SELECT SUM(total) AS total_revenue, COUNT(*) AS order_count FROM orders WHERE status != 'annulee'");
        $summary = $stmt->fetch();

        // Top 5 produits les plus vendus (par quantité)
        $stmtTop = $pdo->query(
            'SELECT p.name, SUM(oi.quantity) AS total_sold, SUM(oi.quantity * oi.unit_price) AS revenue
             FROM order_items oi
             JOIN products p ON p.id = oi.product_id
             GROUP BY oi.product_id, p.name
             ORDER BY total_sold DESC
             LIMIT 5'
        );
        $topProducts = $stmtTop->fetchAll();

        return [
            'total_revenue' => $summary['total_revenue'] ?? 0,
            'order_count'   => $summary['order_count']   ?? 0,
            'top_products'  => $topProducts,
        ];
    }
}
