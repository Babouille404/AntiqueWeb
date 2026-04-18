<!-- Vue : détail d'une commande -->
<section class="order-detail-section">
    <h1>Commande #<?= (int) $order['id'] ?></h1>

    <div class="order-meta">
        <p><strong>Date :</strong> <?= htmlspecialchars(date('d/m/Y à H:i', strtotime($order['created_at']))) ?></p>
        <p><strong>Statut :</strong>
            <span class="status-badge status-<?= htmlspecialchars($order['status']) ?>">
                <?= htmlspecialchars(ucfirst(str_replace('_', ' ', $order['status']))) ?>
            </span>
        </p>
    </div>

    <table class="cart-table">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Prix unitaire</th>
                <th>Quantité</th>
                <th>Sous-total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($order['items'] as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= number_format($item['unit_price'], 2, ',', ' ') ?> €</td>
                <td><?= (int) $item['quantity'] ?></td>
                <td><?= number_format($item['unit_price'] * $item['quantity'], 2, ',', ' ') ?> €</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="cart-summary">
        <span class="cart-total-label">Total :</span>
        <span class="cart-total-amount"><?= number_format($order['total'], 2, ',', ' ') ?> €</span>
    </div>

    <div class="form-actions">
        <a href="<?= BASE ?>/commandes" class="btn btn-secondary">
            ← Retour aux commandes
        </a>
    </div>
</section>
