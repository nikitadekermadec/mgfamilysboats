<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<h1>Nouveau bateau</h1>
<form method="post" action="/admin/boats" style="display: grid; gap: 0.8rem; max-width: 760px;">
    <?= csrf_field(); ?>
    <input type="text" name="name" placeholder="Nom" value="<?= e((string) old('name', '')); ?>" required>
    <input type="text" name="slug" placeholder="Slug" value="<?= e((string) old('slug', '')); ?>" required>
    <input type="number" name="capacity" placeholder="Capacité" value="<?= e((string) old('capacity', '')); ?>" required>
    <input type="text" name="short_description" placeholder="Description courte" value="<?= e((string) old('short_description', '')); ?>">
    <textarea name="description" rows="4" placeholder="Description complète"><?= e((string) old('description', '')); ?></textarea>
    <select name="status" required>
        <option value="active">Actif</option>
        <option value="inactive">Inactif</option>
        <option value="maintenance">Maintenance</option>
    </select>
    <input type="number" name="sort_order" placeholder="Ordre" value="<?= e((string) old('sort_order', '0')); ?>">
    <button type="submit" class="btn btn-primary">Créer</button>
</form>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
