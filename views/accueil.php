<!-- Vue : page d'accueil -->

<!-- ===== HERO ===== -->
<section class="hero">
    <div class="hero-content">
        <h1>Des cafés d'exception,<br>sélectionnés avec passion</h1>
        <p class="hero-text">
            Découvrez notre collection de cafés rares et artisanaux,
            torréfiés avec soin pour révéler des arômes uniques.
        </p>
        <div class="hero-actions">
            <a href="<?= BASE ?>/catalogue" class="btn btn-primary btn-lg">
                Découvrir le catalogue
            </a>
            <?php if (!isLoggedIn()): ?>
                <a href="<?= BASE ?>/inscription" class="btn btn-secondary btn-lg">
                    Créer un compte
                </a>
            <?php endif; ?>
        </div>
    </div>
    <div class="hero-visual">☕</div>
</section>

<!-- ===== VALEURS ===== -->
<section class="values-section">
    <div class="value-card">
        <span class="value-icon">🌱</span>
        <h3>Origine contrôlée</h3>
        <p>Nos cafés proviennent de plantations sélectionnées pour leur qualité et leurs pratiques durables.</p>
    </div>
    <div class="value-card">
        <span class="value-icon">🔥</span>
        <h3>Torréfaction artisanale</h3>
        <p>Chaque lot est torréfié en petites quantités pour garantir une fraîcheur et des arômes optimaux.</p>
    </div>
    <div class="value-card">
        <span class="value-icon">📦</span>
        <h3>Livraison soignée</h3>
        <p>Vos cafés sont emballés avec soin et expédiés rapidement pour préserver toute leur saveur.</p>
    </div>
</section>

<!-- ===== PRODUITS PHARES ===== -->
<?php if (!empty($featuredProducts)): ?>
<section class="featured-section">
    <h2>Nos dernières nouveautés</h2>
    <div class="product-grid">
        <?php foreach ($featuredProducts as $product): ?>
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
                    <span class="product-stock in-stock">En stock</span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="featured-cta">
        <a href="<?= BASE ?>/catalogue" class="btn btn-primary btn-lg">
            Voir tout le catalogue
        </a>
    </div>
</section>
<?php endif; ?>
