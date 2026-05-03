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
        Motorisation
        <input type="text" name="engine_power" maxlength="50" placeholder="Ex. Motorisation électrique" value="<?= e((string) old('engine_power', '')); ?>">
    </label>
    <label>
        Tarif journée complète
        <input type="number" name="price_full_day" min="0" step="0.01" placeholder="Ex. 420" value="<?= e((string) old('price_full_day', '')); ?>">
    </label>
    <label>
        Tarif demi-journée
        <input type="number" name="price_half_day" min="0" step="0.01" placeholder="Optionnel" value="<?= e((string) old('price_half_day', '')); ?>">
    </label>
    <label>
        Image principale
        <input type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
        <span class="admin-cell-meta">Format JPG, PNG ou WEBP. Taille maximale : 2 Mo.</span>
    </label>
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
        Ordre d’affichage
        <input type="number" name="sort_order" min="0" step="1" placeholder="Ordre" value="<?= e((string) old('sort_order', '0')); ?>">
    </label>
    <button type="submit" class="btn btn-primary">Créer</button>
</form>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
