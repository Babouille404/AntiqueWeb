<!-- Vue : page de confirmation de commande -->
<section class="checkout-section">
    <h1>Valider ma commande</h1>
    <p class="checkout-intro">Vérifiez votre commande avant de la confirmer.</p>

    <div class="checkout-summary">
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
                <?php foreach ($cartItems as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= number_format($item['price'], 2, ',', ' ') ?> €</td>
                    <td><?= (int) $item['quantity'] ?></td>
                    <td><?= number_format($item['price'] * $item['quantity'], 2, ',', ' ') ?> €</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="cart-summary">
            <span class="cart-total-label">Total à payer :</span>
            <span class="cart-total-amount"><?= number_format($total, 2, ',', ' ') ?> €</span>
        </div>
    </div>

    <div class="checkout-actions">
        <a href="<?= BASE ?>/panier" class="btn btn-secondary">
            Modifier le panier
        </a>
        <form action="<?= BASE ?>/commande/confirmer" method="post" style="display:inline">
            <button type="submit" class="btn btn-primary">Confirmer la commande</button>
        </form>
    </div>
</section>
