<!-- Vue : historique des commandes -->
<section class="orders-section">
    <h1>Mes commandes</h1>

    <?php if (empty($orders)): ?>
        <div class="empty-state">
            <p>Vous n'avez pas encore passé de commande.</p>
            <a href="<?= BASE ?>/catalogue" class="btn btn-primary">Découvrir notre catalogue</a>
        </div>
    <?php else: ?>
    <table class="orders-table">
        <thead>
            <tr>
                <th>N° commande</th>
                <th>Date</th>
                <th>Total</th>
                <th>Statut</th>
                <th>Détail</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td>#<?= (int) $order['id'] ?></td>
                <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($order['created_at']))) ?></td>
                <td><?= number_format($order['total'], 2, ',', ' ') ?> €</td>
                <td>
                    <span class="status-badge status-<?= htmlspecialchars($order['status']) ?>">
                        <?= htmlspecialchars(ucfirst(str_replace('_', ' ', $order['status']))) ?>
                    </span>
                </td>
                <td>
                    <a href="<?= BASE ?>/commande/<?= (int) $order['id'] ?>"
                       class="btn btn-sm btn-secondary">Voir</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</section>
