<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<h1>Nouveau bateau</h1>
<form method="post" action="/admin/boats" enctype="multipart/form-data" style="display: grid; gap: 0.8rem; max-width: 760px;">
    <?= csrf_field(); ?>
    <label>
        Nom du bateau
        <input type="text" name="name" placeholder="Ex. Ti Mouss" value="<?= e((string) old('name', '')); ?>" required>
    </label>
    <label>
        Adresse de la fiche
        <input type="text" name="slug" placeholder="ex. ti-mouss" value="<?= e((string) old('slug', '')); ?>" required>
    </label>
    <label>
        Capacité
        <input type="number" name="capacity" min="1" step="1" placeholder="Nombre de personnes" value="<?= e((string) old('capacity', '')); ?>" required>
    </label>
    <label>
        Description courte
        <input type="text" name="short_description" maxlength="255" placeholder="Phrase courte affichée sur les cartes" value="<?= e((string) old('short_description', '')); ?>">
    </label>
    <label>
        Description complète
        <textarea name="description" rows="4" placeholder="Texte affiché sur la fiche bateau"><?= e((string) old('description', '')); ?></textarea>
    </label>
    <label>
        Prix journée par bateau
        <input type="number" name="price_full_day" min="0" step="0.01" placeholder="Ex. 420" value="<?= e((string) old('price_full_day', '')); ?>">
        <span class="admin-cell-meta">Prix affiché pour une location journée complète 09h30 - 16h00.</span>
    </label>
    <label>
        Image principale
        <input type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-boat-image-input>
        <span class="admin-cell-meta">Format JPG, PNG ou WEBP. Taille maximale : 2 Mo.</span>
    </label>
    <div data-boat-image-preview-wrap style="display: none;">
        <div class="admin-cell-title">Aperçu de l’image sélectionnée</div>
        <img src="" alt="Aperçu de l’image principale" data-boat-image-preview style="width: 180px; height: 120px; object-fit: cover; border-radius: 0.75rem; border: 1px solid #e2e8f0; margin: 0.5rem 0;">
    </div>
    <select name="status" required>
        <?php $currentStatus = (string) old('status', 'active'); ?>
        <option value="active" <?= $currentStatus === 'active' ? 'selected' : ''; ?>>Disponible côté site</option>
        <option value="inactive" <?= $currentStatus === 'inactive' ? 'selected' : ''; ?>>Masqué du site</option>
        <option value="maintenance" <?= $currentStatus === 'maintenance' ? 'selected' : ''; ?>>En maintenance</option>
    </select>
    <label style="display: flex; align-items: center; gap: 0.5rem;">
        <input type="checkbox" name="is_featured" value="1" <?= old('is_featured', '') === '1' ? 'checked' : ''; ?>>
        Mettre en avant côté site
    </label>
    <label>
        Position dans la liste
        <input type="number" name="sort_order" min="0" step="1" placeholder="Ex. 0" value="<?= e((string) old('sort_order', '0')); ?>">
        <span class="admin-cell-meta">Plus le chiffre est petit, plus le bateau apparaît haut dans la liste.</span>
    </label>
    <button type="submit" class="btn btn-primary">Créer</button>
</form>

<script>
    (function () {
        const input = document.querySelector("[data-boat-image-input]");
        const previewWrap = document.querySelector("[data-boat-image-preview-wrap]");
        const preview = document.querySelector("[data-boat-image-preview]");

        if (!input || !previewWrap || !preview) {
            return;
        }

        input.addEventListener("change", function () {
            const file = input.files && input.files[0] ? input.files[0] : null;
            if (!file) {
                preview.removeAttribute("src");
                previewWrap.style.display = "none";
                return;
            }

            preview.src = URL.createObjectURL(file);
            previewWrap.style.display = "block";
        });
    })();
</script>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
