<!-- Vue : formulaire d'ajout d'un produit (employé) -->
<section class="form-section">
    <h1>Ajouter un produit</h1>

    <form action="<?= BASE ?>/produit/ajouter" method="post" class="product-form">
        <div class="form-group">
            <label for="name">Nom du produit <span class="required">*</span></label>
            <input type="text" id="name" name="name" required maxlength="255"
                   placeholder="Ex : Arabica Éthiopie">
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"
                      placeholder="Notes aromatiques, origine, torréfaction…"></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="price">Prix (€) <span class="required">*</span></label>
                <input type="number" id="price" name="price" required min="0.01" step="0.01"
                       placeholder="12.90">
            </div>

            <div class="form-group">
                <label for="stock">Stock <span class="required">*</span></label>
                <input type="number" id="stock" name="stock" required min="0"
                       placeholder="50">
            </div>
        </div>

        <div class="form-group">
            <label for="category">Catégorie</label>
            <input type="text" id="category" name="category" maxlength="100"
                   placeholder="Ex : Arabica, Robusta, Blend…">
        </div>

        <div class="form-group">
            <label for="image">URL de l'image</label>
            <input type="text" id="image" name="image" maxlength="255"
                   placeholder="public/images/mon-cafe.jpg">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Ajouter le produit</button>
            <a href="<?= BASE ?>/catalogue" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</section>
