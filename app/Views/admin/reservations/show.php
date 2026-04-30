<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<?php $reservationStatus = (string) $reservation['status']; ?>
<?php $fullClientName = trim((string) $reservation['first_name'] . ' ' . $reservation['last_name']); ?>

<section class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Réservation <?= e((string) $reservation['reference']); ?></h1>
        <p class="admin-page-subtitle">Lecture complète d’une réservation journée : client, bateau, date, participants et historique de décisions. Les actions proposées ci-dessous respectent les transitions autorisées.</p>
    </div>
    <div><?php $status = $reservation['status']; $label = $reservation['status']; require VIEW_PATH . '/components/status_badge.php'; ?></div>
</section>

<section class="admin-info-grid">
    <article class="admin-info-card">
        <span class="admin-info-label">Client</span>
        <p class="admin-info-value"><?= e($fullClientName); ?></p>
        <p class="admin-info-helper"><?= e((string) $reservation['email']); ?><?php if (!empty($reservation['phone'])): ?> · <?= e((string) $reservation['phone']); ?><?php endif; ?></p>
    </article>
    <article class="admin-info-card">
        <span class="admin-info-label">Bateau</span>
        <p class="admin-info-value"><?= e((string) $reservation['boat_name']); ?></p>
        <p class="admin-info-helper">Une réservation = une journée bateau.</p>
    </article>
    <article class="admin-info-card">
        <span class="admin-info-label">Journée réservée</span>
        <p class="admin-info-value"><?= e((string) $reservation['slot_date']); ?></p>
        <p class="admin-info-helper"><?= e((string) $reservation['start_time']); ?> -> <?= e((string) $reservation['end_time']); ?></p>
    </article>
    <article class="admin-info-card">
        <span class="admin-info-label">Participants</span>
        <p class="admin-info-value"><?= e((string) $reservation['participants_count']); ?> personne<?= (int) $reservation['participants_count'] > 1 ? 's' : ''; ?></p>
        <p class="admin-info-helper">Le nombre reste informatif mais doit respecter la capacité du bateau.</p>
    </article>
</section>

<?php if (!empty($reservation['special_requests'])): ?>
    <section class="admin-card">
        <h2 class="admin-card-title">Demandes du client</h2>
        <p class="admin-card-subtitle"><?= nl2br(e((string) $reservation['special_requests'])); ?></p>
    </section>
<?php endif; ?>

<section class="admin-card">
    <h2 class="admin-card-title">Actions disponibles</h2>
    <p class="admin-card-subtitle">Seules les transitions autorisées par le moteur de réservation sont proposées ici. Une réservation déjà clôturée, refusée ou annulée devient en lecture seule.</p>

    <?php if ($reservationStatus === 'pending' || $reservationStatus === 'confirmed'): ?>
        <div class="admin-action-row" style="margin-top: 1rem;">
            <?php if ($reservationStatus === 'pending'): ?>
                <form method="post" action="/admin/reservations/<?= e((string) $reservation['id']); ?>/confirm">
                    <?= csrf_field(); ?>
                    <button class="admin-btn-primary" type="submit">Confirmer la réservation</button>
                </form>
                <form method="post" action="/admin/reservations/<?= e((string) $reservation['id']); ?>/reject">
                    <?= csrf_field(); ?>
                    <button class="admin-btn-danger" type="submit">Refuser la réservation</button>
                </form>
            <?php endif; ?>

            <?php if ($reservationStatus === 'confirmed'): ?>
                <form method="post" action="/admin/reservations/<?= e((string) $reservation['id']); ?>/complete">
                    <?= csrf_field(); ?>
                    <button class="admin-btn-link" type="submit">Clôturer la journée</button>
                </form>
            <?php endif; ?>

            <form method="post" action="/admin/reservations/<?= e((string) $reservation['id']); ?>/cancel">
                <?= csrf_field(); ?>
                <button class="admin-btn-secondary" type="submit">Annuler la réservation</button>
            </form>
        </div>
    <?php else: ?>
        <div class="admin-readonly-note" style="margin-top: 1rem;">Lecture seule · aucune action complémentaire n’est disponible sur ce statut terminal.</div>
    <?php endif; ?>
</section>

<?php if (!empty($history)): ?>
    <section class="admin-card">
        <h2 class="admin-card-title">Historique de la réservation</h2>
        <p class="admin-card-subtitle">Trace chronologique des changements de statut et des interventions administratives.</p>

        <ul class="admin-history" style="margin-top: 1rem;">
            <?php foreach ($history as $entry): ?>
                <?php $actor = $entry['admin_name'] ?? 'Front-office / système'; ?>
                <li class="admin-history-item">
                    <div class="admin-action-row" style="justify-content: space-between;">
                        <div>
                            <?php $status = $entry['new_status']; $label = $entry['new_status']; require VIEW_PATH . '/components/status_badge.php'; ?>
                            <?php if (!empty($entry['old_status'])): ?>
                                <span class="admin-table-note">Depuis <?= e((string) $entry['old_status']); ?></span>
                            <?php endif; ?>
                        </div>
                        <span class="admin-cell-meta"><?= e((string) $entry['created_at']); ?></span>
                    </div>
                    <div class="admin-history-meta">Par <?= e((string) $actor); ?></div>
                    <?php if (!empty($entry['change_note'])): ?>
                        <div class="admin-history-meta"><?= e((string) $entry['change_note']); ?></div>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
