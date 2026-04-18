<!-- Vue : formulaire de modification d'un produit (employé) -->
<section class="form-section">
    <h1>Modifier un produit</h1>

    <form action="<?= BASE ?>/produit/modifier" method="post" class="product-form">
        <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">

        <div class="form-group">
            <label for="name">Nom du produit <span class="required">*</span></label>
            <input type="text" id="name" name="name" required maxlength="255"
                   value="<?= htmlspecialchars($product['name']) ?>">
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"><?= htmlspecialchars($product['description']) ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="price">Prix (€) <span class="required">*</span></label>
                <input type="number" id="price" name="price" required min="0.01" step="0.01"
                       value="<?= htmlspecialchars($product['price']) ?>">
            </div>

            <div class="form-group">
                <label for="stock">Stock <span class="required">*</span></label>
                <input type="number" id="stock" name="stock" required min="0"
                       value="<?= (int) $product['stock'] ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="category">Catégorie</label>
            <input type="text" id="category" name="category" maxlength="100"
                   value="<?= htmlspecialchars($product['category']) ?>">
        </div>

        <div class="form-group">
            <label for="image">URL de l'image</label>
            <input type="text" id="image" name="image" maxlength="255"
                   value="<?= htmlspecialchars($product['image']) ?>">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            <a href="<?= BASE ?>/catalogue" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</section>
