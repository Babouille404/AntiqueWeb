<!-- Vue : formulaire de connexion -->
<section class="auth-section">
    <div class="auth-card">
        <h1>Connexion</h1>
        <p class="auth-subtitle">Accédez à votre espace client AntiqueWeb.</p>

        <form action="<?= BASE ?>/connexion" method="post" class="auth-form">
            <div class="form-group">
                <label for="email">Adresse email</label>
                <input type="email" id="email" name="email" required autofocus
                       placeholder="votre@email.com">
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required
                       placeholder="••••••••">
            </div>

            <button type="submit" class="btn btn-primary btn-full">Se connecter</button>
        </form>

        <p class="auth-footer">Pas encore de compte ? <a href="<?= BASE ?>/inscription">Créer un compte</a></p>
    </div>
</section>
