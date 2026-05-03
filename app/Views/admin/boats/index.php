<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<?php
$formatPrice = static function (mixed $value): string {
    if (!is_numeric($value)) {
        return 'Sur demande';
    }

    return rtrim(rtrim(number_format((float) $value, 2, ',', ' '), '0'), ',') . ' €';
};

$statusLabels = [
    'active' => 'Disponible côté site',
    'inactive' => 'Masqué du site',
    'maintenance' => 'En maintenance',
];
?>

<section class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Bateaux</h1>
        <p class="admin-page-subtitle">Référentiel des bateaux proposés à la réservation. Cette vue aide à relire rapidement la capacité, le statut de publication et le tarif journée associé.</p>
        <p class="admin-page-subtitle">Un bateau désactivé n’apparaît plus dans les réservations, mais son historique est conservé.</p>
        <p class="admin-page-subtitle">Les compteurs permettent de savoir si un bateau possède déjà un historique.</p>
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
                    <th>Historique</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($boats as $boat): ?>
                    <?php
                    $boatStatus = (string) $boat['status'];
                    $statusLabel = $statusLabels[$boatStatus] ?? $boatStatus;
                    $isInactive = $boatStatus === 'inactive';
                    $actionLabel = $isInactive ? 'Réactiver' : 'Désactiver';
                    $confirmMessage = $isInactive
                        ? 'Réactiver ce bateau côté site ?'
                        : 'Désactiver ce bateau ? Il sera masqué des réservations, mais son historique sera conservé.';
                    ?>
                    <?php $media = boat_media($boat); ?>
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 0.85rem;">
                                <img src="<?= e((string) $media['src']); ?>" alt="<?= e((string) $media['alt']); ?>" style="width: 72px; height: 54px; object-fit: cover; border-radius: 0.65rem; border: 1px solid #e2e8f0;">
                                <div>
                                    <div class="admin-cell-title"><?= e((string) $boat['name']); ?></div>
                                    <span class="admin-cell-meta"><?= e((string) ($boat['short_description'] ?? 'Bateau administrable depuis ce tableau.')); ?></span>
                                    <?php if (!empty($boat['is_featured'])): ?>
                                        <span class="admin-cell-meta">Mis en avant côté site</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="admin-cell-title"><?= e((string) $boat['capacity']); ?> places</div>
                        </td>
                        <td>
                            <div class="admin-cell-title"><?= e($formatPrice($boat['price_full_day'] ?? null)); ?></div>
                            <span class="admin-cell-meta">Journée complète 09:00 - 16:00</span>
                        </td>
                        <td>
                            <div class="admin-cell-title">Disponibilités : <?= e((string) ($boat['availabilities_count'] ?? 0)); ?></div>
                            <span class="admin-cell-meta">Réservations : <?= e((string) ($boat['reservations_count'] ?? 0)); ?></span>
                        </td>
                        <td><?php $status = $boatStatus; $label = $statusLabel; require VIEW_PATH . '/components/status_badge.php'; ?></td>
                        <td>
                            <div class="admin-action-row">
                                <a href="/admin/boats/<?= e((string) $boat['id']); ?>/edit" class="admin-btn-secondary">Modifier</a>
                                <form method="post" action="/admin/boats/<?= e((string) $boat['id']); ?>/toggle-status" onsubmit="return confirm('<?= e($confirmMessage); ?>');">
                                    <?= csrf_field(); ?>
                                    <button type="submit" class="<?= $isInactive ? 'admin-btn-secondary' : 'admin-btn-danger'; ?>"><?= e($actionLabel); ?></button>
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
