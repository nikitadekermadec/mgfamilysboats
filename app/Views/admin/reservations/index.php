<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<section class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Réservations</h1>
        <p class="admin-page-subtitle">Suivi des réservations client par journée. Les statuts actifs conservent la journée bloquée, les statuts refusé et annulé la relibèrent.</p>
    </div>
</section>

<?php if (!empty($reservations)): ?>
    <section class="admin-table-card">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Client</th>
                    <th>Bateau</th>
                    <th>Journée</th>
                    <th>Participants</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservations as $reservation): ?>
                    <tr>
                        <td>
                            <div class="admin-cell-title"><?= e((string) $reservation['reference']); ?></div>
                            <span class="admin-cell-meta">Demande enregistrée le <?= e((string) substr((string) ($reservation['requested_at'] ?? ''), 0, 16)); ?></span>
                        </td>
                        <td>
                            <div class="admin-cell-title"><?= e((string) $reservation['first_name'] . ' ' . $reservation['last_name']); ?></div>
                            <span class="admin-cell-meta"><?= e((string) ($reservation['email'] ?? '')); ?></span>
                        </td>
                        <td>
                            <div class="admin-cell-title"><?= e((string) $reservation['boat_name']); ?></div>
                            <span class="admin-cell-meta">Réservation liée à une seule journée bateau</span>
                        </td>
                        <td>
                            <div class="admin-cell-title"><?= e((string) $reservation['slot_date']); ?></div>
                            <span class="admin-cell-meta">09:00 -> 16:00</span>
                        </td>
                        <td>
                            <div class="admin-cell-title"><?= e((string) $reservation['participants_count']); ?> personne<?= (int) $reservation['participants_count'] > 1 ? 's' : ''; ?></div>
                        </td>
                        <td><?php $status = $reservation['status']; $label = $reservation['status']; require VIEW_PATH . '/components/status_badge.php'; ?></td>
                        <td>
                            <a href="/admin/reservations/<?= e((string) $reservation['id']); ?>" class="admin-btn-link">Ouvrir le détail</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
<?php else: ?>
    <?php $title = 'Aucune réservation'; $message = 'Les demandes client apparaîtront ici dès la première réservation en attente.'; require VIEW_PATH . '/components/empty_state.php'; ?>
<?php endif; ?>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
