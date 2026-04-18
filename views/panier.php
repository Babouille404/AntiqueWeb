<!-- Vue : panier de l'utilisateur -->
<section class="cart-section">
    <h1>Mon panier</h1>

    <?php if (empty($cartItems)): ?>
        <div class="empty-state">
            <p>Votre panier est vide.</p>
            <a href="<?= BASE ?>/catalogue" class="btn btn-primary">Découvrir notre catalogue</a>
        </div>
    <?php else: ?>

    <div class="cart-container">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix unitaire</th>
                    <th>Quantité</th>
                    <th>Sous-total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cartItems as $item): ?>
                <tr>
                    <td class="cart-product-name"><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= number_format($item['price'], 2, ',', ' ') ?> €</td>
                    <td>
                        <form action="<?= BASE ?>/panier/modifier" method="post"
                              class="qty-update-form">
                            <input type="hidden" name="cart_item_id" value="<?= (int) $item['id'] ?>">
                            <input type="number" name="quantity" value="<?= (int) $item['quantity'] ?>"
                                   min="1" max="<?= (int) $item['stock'] ?>" class="qty-input">
                            <button type="submit" class="btn btn-sm btn-secondary">OK</button>
                        </form>
                    </td>
                    <td><?= number_format($item['price'] * $item['quantity'], 2, ',', ' ') ?> €</td>
                    <td>
                        <form action="<?= BASE ?>/panier/supprimer" method="post">
                            <input type="hidden" name="cart_item_id" value="<?= (int) $item['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-danger">Retirer</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="cart-summary">
            <span class="cart-total-label">Total :</span>
            <span class="cart-total-amount"><?= number_format($total, 2, ',', ' ') ?> €</span>
        </div>

        <div class="cart-actions">
            <a href="<?= BASE ?>/catalogue" class="btn btn-secondary">
                Continuer mes achats
            </a>
            <a href="<?= BASE ?>/commande/valider" class="btn btn-primary">
                Valider ma commande
            </a>
        </div>
    </div>

    <?php endif; ?>
</section>
