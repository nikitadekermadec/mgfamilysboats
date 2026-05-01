<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<?php
$statusLabels = [
    'pending' => 'En attente',
    'sent' => 'Envoyé',
    'failed' => 'Échec',
];

$eventLabels = [
    'reservation_request_client' => 'Demande de réservation client',
    'reservation_request_admin' => 'Notification admin nouvelle réservation',
    'reservation_confirmed' => 'Réservation confirmée',
    'reservation_rejected' => 'Réservation refusée',
    'reservation_cancelled' => 'Réservation annulée',
    'contact_notification' => 'Notification admin contact',
    'contact_acknowledgement' => 'Accusé client contact',
    'manual' => 'Manuel',
];
?>

<section class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Diagnostic emails</h1>
        <p class="admin-page-subtitle">Écran de maintenance pour vérifier les notifications et relancer un email si besoin. Le renvoi ne modifie jamais la réservation ni la disponibilité.</p>
    </div>
</section>

<section class="admin-card">
    <form method="get" action="/admin/emails" class="admin-form-grid">
        <label>
            <span class="admin-info-label">Statut</span>
            <select name="status">
                <?php foreach ($statuses as $value => $label): ?>
                    <option value="<?= e((string) $value); ?>" <?= (string) ($filters['status'] ?? '') === (string) $value ? 'selected' : ''; ?>><?= e((string) $label); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            <span class="admin-info-label">Événement</span>
            <select name="event_type">
                <?php foreach ($eventTypes as $value => $label): ?>
                    <option value="<?= e((string) $value); ?>" <?= (string) ($filters['event_type'] ?? '') === (string) $value ? 'selected' : ''; ?>><?= e((string) $label); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            <span class="admin-info-label">Destinataire</span>
            <input type="search" name="recipient" value="<?= e((string) ($filters['recipient'] ?? '')); ?>" placeholder="email@exemple.com">
        </label>
        <div class="admin-action-row" style="align-items: flex-end;">
            <button type="submit" class="admin-btn-primary">Filtrer</button>
            <a href="/admin/emails" class="admin-btn-secondary">Réinitialiser</a>
        </div>
    </form>
</section>

<?php if (!empty($emailLogs)): ?>
    <section class="admin-table-card">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Événement</th>
                    <th>Destinataire</th>
                    <th>Statut</th>
                    <th>Réservation / client</th>
                    <th>Erreur</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($emailLogs as $emailLog): ?>
                    <?php
                    $canResend = $retryService->canResend($emailLog);
                    $clientName = trim((string) (($emailLog['client_first_name'] ?? '') . ' ' . ($emailLog['client_last_name'] ?? '')));
                    $statusValue = (string) ($emailLog['status'] ?? '');
                    ?>
                    <tr>
                        <td>
                            <div class="admin-cell-title"><?= e((string) substr((string) ($emailLog['created_at'] ?? ''), 0, 16)); ?></div>
                            <?php if (!empty($emailLog['sent_at'])): ?>
                                <div class="admin-cell-meta">Envoyé le <?= e((string) substr((string) $emailLog['sent_at'], 0, 16)); ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php $eventType = (string) ($emailLog['event_type'] ?? ''); ?>
                            <div class="admin-cell-title"><?= e((string) ($eventLabels[$eventType] ?? $eventType)); ?></div>
                            <div class="admin-cell-meta"><?= e((string) ($emailLog['subject'] ?? '')); ?></div>
                        </td>
                        <td>
                            <div class="admin-cell-title"><?= e((string) ($emailLog['recipient_email'] ?? '')); ?></div>
                        </td>
                        <td>
                            <?php $status = $statusValue; $label = $statusLabels[$statusValue] ?? $statusValue; require VIEW_PATH . '/components/status_badge.php'; ?>
                        </td>
                        <td>
                            <?php if (!empty($emailLog['related_reservation_id'])): ?>
                                <a class="admin-cell-title" href="/admin/reservations/<?= e((string) $emailLog['related_reservation_id']); ?>">
                                    <?= e((string) ($emailLog['reservation_reference'] ?? ('#' . $emailLog['related_reservation_id']))); ?>
                                </a>
                                <?php if ($clientName !== ''): ?>
                                    <div class="admin-cell-meta"><?= e($clientName); ?> · <?= e((string) ($emailLog['client_email'] ?? '')); ?></div>
                                <?php endif; ?>
                                <?php if (!empty($emailLog['boat_name'])): ?>
                                    <div class="admin-cell-meta"><?= e((string) $emailLog['boat_name']); ?> · <?= e((string) ($emailLog['reservation_slot_date'] ?? '')); ?></div>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="admin-readonly-note">Aucune réservation liée</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($emailLog['error_message'])): ?>
                                <div class="admin-cell-meta" style="max-width: 24rem; color: var(--admin-danger);"><?= e((string) $emailLog['error_message']); ?></div>
                            <?php else: ?>
                                <span class="admin-cell-meta">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($canResend): ?>
                                <form method="post" action="/admin/emails/<?= e((string) $emailLog['id']); ?>/resend">
                                    <?= csrf_field(); ?>
                                    <button type="submit" class="admin-btn-secondary">Renvoyer</button>
                                </form>
                            <?php elseif (in_array($statusValue, ['failed', 'pending'], true)): ?>
                                <span class="admin-readonly-note">Renvoi indisponible</span>
                            <?php else: ?>
                                <span class="admin-readonly-note">Aucune action</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
<?php else: ?>
    <?php $title = 'Aucun email'; $message = 'Aucun log email ne correspond aux filtres sélectionnés.'; require VIEW_PATH . '/components/empty_state.php'; ?>
<?php endif; ?>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
