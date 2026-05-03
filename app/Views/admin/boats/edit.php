<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<h1>Modifier le bateau</h1>
<form method="post" action="/admin/boats/<?= e((string) $boat['id']); ?>/update" style="display: grid; gap: 0.8rem; max-width: 760px;">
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
        Motorisation
        <input type="text" name="engine_power" maxlength="50" value="<?= e((string) old('engine_power', $boat['engine_power'] ?? '')); ?>">
    </label>
    <label>
        Tarif journée complète
        <input type="number" name="price_full_day" min="0" step="0.01" value="<?= e((string) old('price_full_day', $boat['price_full_day'] ?? '')); ?>">
    </label>
    <label>
        Tarif demi-journée
        <input type="number" name="price_half_day" min="0" step="0.01" value="<?= e((string) old('price_half_day', $boat['price_half_day'] ?? '')); ?>">
    </label>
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
        Ordre d’affichage
        <input type="number" name="sort_order" min="0" step="1" value="<?= e((string) old('sort_order', $boat['sort_order'] ?? 0)); ?>">
    </label>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
</form>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
