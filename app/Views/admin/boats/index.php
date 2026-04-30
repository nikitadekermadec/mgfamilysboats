<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<?php
$formatPrice = static function (mixed $value): string {
    if (!is_numeric($value)) {
        return 'Sur demande';
    }

    return rtrim(rtrim(number_format((float) $value, 2, ',', ' '), '0'), ',') . ' €';
};
?>

<section class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Bateaux</h1>
        <p class="admin-page-subtitle">Référentiel des bateaux proposés à la réservation. Cette vue aide à relire rapidement la capacité, le statut de publication et le tarif journée associé.</p>
    </div>
    <div>
        <a href="/admin/boats/create" class="admin-btn-link">Ajouter un bateau</a>
    </div>
</section>

<?php if (!empty($boats)): ?>
    <section class="admin-table-card">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Bateau</th>
                    <th>Capacité</th>
                    <th>Tarif journée</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($boats as $boat): ?>
                    <tr>
                        <td>
                            <div class="admin-cell-title"><?= e((string) $boat['name']); ?></div>
                            <span class="admin-cell-meta"><?= e((string) ($boat['short_description'] ?? 'Bateau administrable depuis ce tableau.')); ?></span>
                        </td>
                        <td>
                            <div class="admin-cell-title"><?= e((string) $boat['capacity']); ?> places</div>
                        </td>
                        <td>
                            <div class="admin-cell-title"><?= e($formatPrice($boat['price_full_day'] ?? null)); ?></div>
                            <span class="admin-cell-meta">Référence affichée côté réservation journée</span>
                        </td>
                        <td><?php $status = $boat['status']; $label = $boat['status']; require VIEW_PATH . '/components/status_badge.php'; ?></td>
                        <td>
                            <div class="admin-action-row">
                                <a href="/admin/boats/<?= e((string) $boat['id']); ?>/edit" class="admin-btn-secondary">Modifier</a>
                                <form method="post" action="/admin/boats/<?= e((string) $boat['id']); ?>/delete" onsubmit="return confirm('Supprimer ce bateau ?');">
                                    <?= csrf_field(); ?>
                                    <button type="submit" class="admin-btn-danger">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
<?php else: ?>
    <?php $title = 'Aucun bateau'; $message = 'Commencez par créer votre premier bateau.'; require VIEW_PATH . '/components/empty_state.php'; ?>
<?php endif; ?>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
