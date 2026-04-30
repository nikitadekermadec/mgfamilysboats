<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<h1>Modifier le bateau</h1>
<form method="post" action="/admin/boats/<?= e((string) $boat['id']); ?>/update" style="display: grid; gap: 0.8rem; max-width: 760px;">
    <?= csrf_field(); ?>
    <input type="text" name="name" value="<?= e((string) $boat['name']); ?>" required>
    <input type="text" name="slug" value="<?= e((string) $boat['slug']); ?>" required>
    <input type="number" name="capacity" value="<?= e((string) $boat['capacity']); ?>" required>
    <input type="text" name="short_description" value="<?= e((string) ($boat['short_description'] ?? '')); ?>">
    <textarea name="description" rows="4"><?= e((string) ($boat['description'] ?? '')); ?></textarea>
    <select name="status" required>
        <option value="active" <?= $boat['status'] === 'active' ? 'selected' : ''; ?>>Actif</option>
        <option value="inactive" <?= $boat['status'] === 'inactive' ? 'selected' : ''; ?>>Inactif</option>
        <option value="maintenance" <?= $boat['status'] === 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
    </select>
    <input type="number" name="sort_order" value="<?= e((string) ($boat['sort_order'] ?? 0)); ?>">
    <button type="submit" class="btn btn-primary">Enregistrer</button>
</form>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
