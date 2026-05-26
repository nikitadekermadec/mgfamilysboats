<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<?php
$brand = is_array($brand ?? null) ? $brand : [];
$images = is_array($images ?? null) ? $images : [];
$themeColor = (string) ($themeColor ?? '#0d4265');
?>

<section class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Theme</h1>
        <p class="admin-page-subtitle">Repères visuels actuellement utilisés sur le site public.</p>
    </div>
</section>

<section class="admin-info-grid">
    <article class="admin-info-card">
        <span class="admin-info-label">Nom affiché</span>
        <p class="admin-info-value"><?= e((string) ($brand['name'] ?? 'MG Family Boats')); ?></p>
        <p class="admin-info-helper"><?= e((string) ($brand['signature'] ?? '')); ?></p>
    </article>
    <article class="admin-info-card">
        <span class="admin-info-label">Couleur principale</span>
        <p class="admin-info-value"><?= e($themeColor); ?></p>
        <p class="admin-info-helper"><span style="display:inline-block;width:2.5rem;height:1rem;border-radius:999px;background:<?= e($themeColor); ?>;vertical-align:middle;"></span></p>
    </article>
</section>

<section class="admin-card" style="margin-top: 1rem;">
    <h2 class="admin-card-title">Images principales</h2>
    <p class="admin-card-subtitle">Ces fichiers alimentent les grands visuels du site public.</p>

    <div class="admin-table-card" style="margin-top: 1rem;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Emplacement</th>
                    <th>Fichier</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($images as $key => $path): ?>
                    <tr>
                        <td><div class="admin-cell-title"><?= e((string) $key); ?></div></td>
                        <td><span class="admin-cell-meta"><?= e((string) $path); ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
