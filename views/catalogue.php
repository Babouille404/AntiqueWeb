<!-- Vue : catalogue des produits -->
<section class="catalogue-section">
    <div class="section-header">
        <h1>Notre sélection de cafés</h1>

        <!-- Filtre par catégorie -->
        <?php if (!empty($categories)): ?>
        <div class="category-filter">
            <a href="<?= BASE ?>/catalogue"
               class="btn btn-filter <?= $category === '' ? 'active' : '' ?>">Tous</a>
            <?php foreach ($categories as $cat): ?>
                <a href="<?= BASE ?>/catalogue?category=<?= urlencode($cat) ?>"
                   class="btn btn-filter <?= $category === $cat ? 'active' : '' ?>">
                    <?= htmlspecialchars($cat) ?>
                </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <?php if (empty($products)): ?>
        <p class="empty-state">Aucun produit disponible pour le moment.</p>
    <?php else: ?>
    <div class="product-grid">
        <?php foreach ($products as $product): ?>
        <div class="product-card">
            <?php if (!empty($product['image'])): ?>
                <img src="<?= htmlspecialchars($product['image']) ?>"
                     alt="<?= htmlspecialchars($product['name']) ?>"
                     class="product-img">
            <?php else: ?>
                <div class="product-img-placeholder">☕</div>
            <?php endif; ?>

            <div class="product-info">
                <span class="product-category"><?= htmlspecialchars($product['category']) ?></span>
                <h2 class="product-name"><?= htmlspecialchars($product['name']) ?></h2>
                <p class="product-desc"><?= htmlspecialchars($product['description']) ?></p>
                <div class="product-footer">
                    <span class="product-price"><?= number_format($product['price'], 2, ',', ' ') ?> €</span>
                    <span class="product-stock <?= $product['stock'] > 0 ? 'in-stock' : 'out-stock' ?>">
                        <?= $product['stock'] > 0 ? 'En stock (' . $product['stock'] . ')' : 'Rupture' ?>
                    </span>
                </div>

                <?php if ($product['stock'] > 0 && isLoggedIn() && !isEmployee()): ?>
                <form action="<?= BASE ?>/panier/ajouter" method="post" class="add-to-cart-form">
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                    <input type="number" name="quantity" value="1" min="1"
                           max="<?= (int) $product['stock'] ?>" class="qty-input">
                    <button type="submit" class="btn btn-primary">Ajouter au panier</button>
                </form>
                <?php endif; ?>

                <?php if (isEmployee()): ?>
                <div class="product-actions">
                    <a href="<?= BASE ?>/produit/modifier/<?= (int) $product['id'] ?>"
                       class="btn btn-secondary">Modifier</a>
                    <form action="<?= BASE ?>/produit/supprimer" method="post"
                          onsubmit="return confirm('Supprimer ce produit ?')">
                        <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</section>
