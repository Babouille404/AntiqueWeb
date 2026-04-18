<!-- Vue : tableau de bord employé -->
<section class="dashboard-section">
    <h1>Tableau de bord</h1>

    <!-- ===== CARTES STATISTIQUES ===== -->
    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-icon">💰</span>
            <div class="stat-body">
                <span class="stat-value"><?= number_format($stats['total_revenue'], 2, ',', ' ') ?> €</span>
                <span class="stat-label">Chiffre d'affaires</span>
            </div>
        </div>

        <div class="stat-card">
            <span class="stat-icon">📦</span>
            <div class="stat-body">
                <span class="stat-value"><?= (int) $stats['order_count'] ?></span>
                <span class="stat-label">Commandes</span>
            </div>
        </div>
    </div>

    <!-- ===== TOP 5 PRODUITS ===== -->
    <div class="dashboard-block">
        <h2>Top 5 produits vendus</h2>

        <?php if (empty($stats['top_products'])): ?>
            <p class="empty-state">Aucune vente enregistrée.</p>
        <?php else: ?>
        <table class="orders-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Produit</th>
                    <th>Quantité vendue</th>
                    <th>Chiffre d'affaires</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stats['top_products'] as $i => $product): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($product['name']) ?></td>
                    <td><?= (int) $product['total_sold'] ?></td>
                    <td><?= number_format($product['revenue'], 2, ',', ' ') ?> €</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>

    <!-- ===== LISTE DES COMMANDES ===== -->
    <div class="dashboard-block">
        <h2>Toutes les commandes</h2>

        <?php if (empty($orders)): ?>
            <p class="empty-state">Aucune commande pour le moment.</p>
        <?php else: ?>
        <table class="orders-table">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Client</th>
                    <th>Email</th>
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
                    <td><?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></td>
                    <td><?= htmlspecialchars($order['email']) ?></td>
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
    </div>
</section>
