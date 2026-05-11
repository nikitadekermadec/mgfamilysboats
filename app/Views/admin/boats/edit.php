<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<?php
$coverImage = is_array($boat['cover_image'] ?? null) ? $boat['cover_image'] : null;
$coverPath = (string) ($coverImage['file_path'] ?? '');
$coverSrc = $coverPath !== '' ? (str_starts_with($coverPath, 'http') ? $coverPath : url(ltrim($coverPath, '/'))) : '';
$coverAlt = (string) ($coverImage['alt_text'] ?? $boat['name'] ?? 'Image bateau');
?>

<h1>Modifier le bateau</h1>
<form method="post" action="/admin/boats/<?= e((string) $boat['id']); ?>/update" enctype="multipart/form-data" style="display: grid; gap: 0.8rem; max-width: 760px;">
    <?= csrf_field(); ?>
    <label>
        Nom du bateau
        <input type="text" name="name" value="<?= e((string) old('name', $boat['name'])); ?>" required>
    </label>
    <label>
        Adresse de la fiche
        <input type="text" name="slug" value="<?= e((string) old('slug', $boat['slug'])); ?>" required>
    </label>
    <label>
        Capacité
        <input type="number" name="capacity" min="1" step="1" value="<?= e((string) old('capacity', $boat['capacity'])); ?>" required>
    </label>
    <label>
        Description courte
        <input type="text" name="short_description" maxlength="255" value="<?= e((string) old('short_description', $boat['short_description'] ?? '')); ?>">
    </label>
    <label>
        Description complète
        <textarea name="description" rows="4"><?= e((string) old('description', $boat['description'] ?? '')); ?></textarea>
    </label>
    <label>
        Prix journée par bateau
        <input type="number" name="price_full_day" min="0" step="0.01" value="<?= e((string) old('price_full_day', $boat['price_full_day'] ?? '')); ?>">
        <span class="admin-cell-meta">Prix affiché pour une location journée complète 09h30 - 16h00.</span>
    </label>
    <div>
        <div class="admin-cell-title">Image actuelle</div>
        <?php if ($coverSrc !== ''): ?>
            <img src="<?= e($coverSrc); ?>" alt="<?= e($coverAlt); ?>" style="width: 180px; height: 120px; object-fit: cover; border-radius: 0.75rem; border: 1px solid #e2e8f0; margin: 0.5rem 0;">
        <?php else: ?>
            <p class="admin-cell-meta">Aucune image principale pour ce bateau. Le site utilise une image par défaut.</p>
        <?php endif; ?>
    </div>
    <label>
        Remplacer l’image principale
        <input type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-boat-image-input>
        <span class="admin-cell-meta">Format JPG, PNG ou WEBP. Taille maximale : 2 Mo.</span>
    </label>
    <div data-boat-image-preview-wrap style="display: none;">
        <div class="admin-cell-title">Aperçu de la nouvelle image</div>
        <img src="" alt="Aperçu de la nouvelle image principale" data-boat-image-preview style="width: 180px; height: 120px; object-fit: cover; border-radius: 0.75rem; border: 1px solid #e2e8f0; margin: 0.5rem 0;">
    </div>
    <select name="status" required>
        <?php $currentStatus = (string) old('status', $boat['status']); ?>
        <option value="active" <?= $currentStatus === 'active' ? 'selected' : ''; ?>>Disponible côté site</option>
        <option value="inactive" <?= $currentStatus === 'inactive' ? 'selected' : ''; ?>>Masqué du site</option>
        <option value="maintenance" <?= $currentStatus === 'maintenance' ? 'selected' : ''; ?>>En maintenance</option>
    </select>
    <label style="display: flex; align-items: center; gap: 0.5rem;">
        <input type="checkbox" name="is_featured" value="1" <?= old('is_featured', (string) ($boat['is_featured'] ?? '0')) === '1' ? 'checked' : ''; ?>>
        Mettre en avant côté site
    </label>
    <label>
        Position dans la liste
        <input type="number" name="sort_order" min="0" step="1" value="<?= e((string) old('sort_order', $boat['sort_order'] ?? 0)); ?>">
        <span class="admin-cell-meta">Plus le chiffre est petit, plus le bateau apparaît haut dans la liste.</span>
    </label>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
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
