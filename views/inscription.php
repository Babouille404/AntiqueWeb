<!-- Vue : formulaire d'inscription -->
<section class="auth-section">
    <div class="auth-card">
        <h1>Créer un compte</h1>
        <p class="auth-subtitle">Rejoignez AntiqueWeb pour commander nos cafés d'exception.</p>

        <form action="<?= BASE ?>/inscription" method="post" class="auth-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">Prénom <span class="required">*</span></label>
                    <input type="text" id="first_name" name="first_name" required
                           placeholder="Jean"
                           value="<?= htmlspecialchars($formData['first_name'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="last_name">Nom <span class="required">*</span></label>
                    <input type="text" id="last_name" name="last_name" required
                           placeholder="Dupont"
                           value="<?= htmlspecialchars($formData['last_name'] ?? '') ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="email">Adresse email <span class="required">*</span></label>
                <input type="email" id="email" name="email" required
                       placeholder="votre@email.com"
                       value="<?= htmlspecialchars($formData['email'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="password">Mot de passe <span class="required">*</span></label>
                <input type="password" id="password" name="password" required
                       placeholder="6 caractères minimum" minlength="6">
            </div>

            <div class="form-group">
                <label for="password_confirm">Confirmer le mot de passe <span class="required">*</span></label>
                <input type="password" id="password_confirm" name="password_confirm" required
                       placeholder="••••••••" minlength="6">
            </div>

            <button type="submit" class="btn btn-primary btn-full">Créer mon compte</button>
        </form>

        <p class="auth-footer">Déjà un compte ? <a href="<?= BASE ?>/connexion">Se connecter</a></p>
    </div>
</section>
