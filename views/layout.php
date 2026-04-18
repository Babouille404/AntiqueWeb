<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'AntiqueWeb — Cafés de caractère') ?></title>
    <link rel="stylesheet" href="<?= BASE ?>/public/css/style.css">
</head>
<body>

<!-- ===== NAVIGATION ===== -->
<header class="site-header">
    <div class="header-inner">
        <a href="<?= BASE ?>/" class="logo">
            ☕ AntiqueWeb
        </a>

        <nav class="main-nav">
            <a href="<?= BASE ?>/">Accueil</a>
            <a href="<?= BASE ?>/catalogue">Catalogue</a>

            <?php if (isLoggedIn()): ?>
                <a href="<?= BASE ?>/panier">Mon panier</a>
                <a href="<?= BASE ?>/commandes">Mes commandes</a>

                <?php if (isEmployee()): ?>
                    <a href="<?= BASE ?>/produit/ajouter">Ajouter un produit</a>
                    <a href="<?= BASE ?>/dashboard">Dashboard</a>
                <?php endif; ?>

                <span class="nav-user">
                    <?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>
                    (<?= htmlspecialchars($_SESSION['user_role'] ?? '') ?>)
                </span>
                <a href="<?= BASE ?>/deconnexion" class="btn-logout">Déconnexion</a>
            <?php else: ?>
                <a href="<?= BASE ?>/inscription">Inscription</a>
                <a href="<?= BASE ?>/connexion" class="btn-login">Connexion</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<!-- ===== MESSAGE FLASH ===== -->
<?php if (!empty($_SESSION['flash'])): ?>
    <?php $flash = $_SESSION['flash']; unset($_SESSION['flash']); ?>
    <div class="flash flash-<?= htmlspecialchars($flash['type']) ?>">
        <?= htmlspecialchars($flash['message']) ?>
    </div>
<?php endif; ?>

<!-- ===== CONTENU PRINCIPAL ===== -->
<main class="main-content">
    <?= $content ?? '' ?>
</main>

<!-- ===== PIED DE PAGE ===== -->
<footer class="site-footer">
    <p>&copy; <?= date('Y') ?> AntiqueWeb — Cafés de caractère. Tous droits réservés.</p>
</footer>

</body>
</html>
