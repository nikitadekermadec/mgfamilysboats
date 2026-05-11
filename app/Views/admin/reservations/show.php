<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<?php $reservationStatus = (string) $reservation['status']; ?>
<?php $fullClientName = trim((string) $reservation['first_name'] . ' ' . $reservation['last_name']); ?>
<?php $paymentMethodLabel = match ((string) ($reservation['requested_payment_method'] ?? '')) {
    'bank_transfer', 'transfer' => 'Virement bancaire',
    'sumup_link' => 'Lien SumUp',
    default => 'Non renseigné',
}; ?>
<?php $paymentStatusLabel = match ((string) ($reservation['payment_status'] ?? 'pending')) {
    'request_sent' => 'Demande envoyée',
    'paid' => 'Payé',
    'refunded' => 'Remboursé',
    default => 'En attente',
}; ?>
<?php $paymentSummary = is_array($paymentSummary ?? null) ? $paymentSummary : []; ?>
<?php $actionSummary = 'Client : ' . $fullClientName . ' · Bateau : ' . (string) $reservation['boat_name'] . ' · Date : ' . (string) $reservation['slot_date'] . ' · Participants : ' . (string) $reservation['participants_count'] . ' · Paiement demandé : ' . $paymentMethodLabel . ' · Statut actuel : ' . $reservationStatus; ?>

<style>
    .admin-reservation-action-grid {
        display: grid;
        gap: 1rem;
        margin-top: 1rem;
    }

    .admin-reservation-action-card {
        display: grid;
        gap: 0.75rem;
        padding: 1rem;
        border: 1px solid var(--admin-border);
        border-radius: 0.95rem;
        background: #fff;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.05);
    }

    .admin-reservation-action-card:not(.admin-reservation-action-card--danger) {
        border-left: 6px solid var(--admin-primary);
    }

    .admin-reservation-action-card--danger {
        border-color: #fca5a5;
        border-left: 6px solid var(--admin-danger);
        background: linear-gradient(180deg, #fff 0%, #fef2f2 100%);
        box-shadow: 0 12px 28px rgba(185, 28, 28, 0.08);
    }

    .admin-reservation-action-card--danger .admin-card-title {
        color: var(--admin-danger);
    }

    .admin-reservation-action-card textarea {
        width: 100%;
        min-height: 6rem;
        padding: 0.8rem 0.9rem;
        border-radius: 0.85rem;
        border: 1px solid var(--admin-border-strong);
        background: #fff;
        color: var(--admin-text);
        resize: vertical;
    }
</style>

<section class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Réservation <?= e((string) $reservation['reference']); ?></h1>
        <p class="admin-page-subtitle">Lecture complète d’une réservation journée : client, bateau, date, participants et historique de décisions. Les actions proposées ci-dessous respectent les transitions autorisées.</p>
    </div>
    <div><?php $status = $reservation['status']; $label = $reservation['status']; require VIEW_PATH . '/components/status_badge.php'; ?></div>
</section>

<section class="admin-info-grid admin-reservation-info-grid">
    <article class="admin-info-card admin-info-card--client">
        <span class="admin-info-label">Client</span>
        <p class="admin-info-value"><?= e($fullClientName); ?></p>
        <p class="admin-info-helper"><?= e((string) $reservation['email']); ?><?php if (!empty($reservation['phone'])): ?> · <?= e((string) $reservation['phone']); ?><?php endif; ?></p>
    </article>
    <article class="admin-info-card admin-info-card--boat">
        <span class="admin-info-label">Bateau</span>
        <p class="admin-info-value"><?= e((string) $reservation['boat_name']); ?></p>
        <p class="admin-info-helper">Une réservation = une journée bateau.</p>
    </article>
    <article class="admin-info-card admin-info-card--date">
        <span class="admin-info-label">Journée réservée</span>
        <p class="admin-info-value"><?= e((string) $reservation['slot_date']); ?></p>
        <p class="admin-info-helper"><?= e((string) $reservation['start_time']); ?> -> <?= e((string) $reservation['end_time']); ?></p>
    </article>
    <article class="admin-info-card admin-info-card--participants">
        <span class="admin-info-label">Participants</span>
        <p class="admin-info-value"><?= e((string) $reservation['participants_count']); ?> personne<?= (int) $reservation['participants_count'] > 1 ? 's' : ''; ?></p>
        <p class="admin-info-helper">Le nombre reste informatif mais doit respecter la capacité du bateau.</p>
    </article>
    <article class="admin-info-card admin-info-card--payment">
        <span class="admin-info-label">Paiement demandé</span>
        <p class="admin-info-value"><?= e($paymentMethodLabel); ?></p>
        <p class="admin-info-helper">Statut paiement : <?= e($paymentStatusLabel); ?></p>
    </article>
    <article class="admin-info-card admin-info-card--payment">
        <span class="admin-info-label">Montant</span>
        <p class="admin-info-value"><?= e((string) ($paymentSummary['amount_label'] ?? 'Montant à confirmer')); ?></p>
        <p class="admin-info-helper">Demande envoyée : <?= e((string) ($reservation['payment_request_sent_at'] ?? 'Non')); ?> · Reçu : <?= e((string) ($reservation['payment_received_at'] ?? 'Non')); ?></p>
    </article>
</section>

<section class="admin-card">
    <h2 class="admin-card-title">Suivi paiement</h2>
    <p class="admin-card-subtitle">Le paiement reste manuel. La réservation ne devient confirmée qu’après action admin.</p>

    <?php if (($reservation['requested_payment_method'] ?? '') === 'sumup_link'): ?>
        <p class="admin-cell-meta">Lien SumUp : <?php if (!empty($paymentSummary['sumup_url'])): ?><a href="<?= e((string) $paymentSummary['sumup_url']); ?>" target="_blank" rel="noopener"><?= e((string) ($paymentSummary['sumup_label'] ?: $paymentSummary['sumup_url'])); ?></a><?php else: ?>Lien de paiement en préparation, l’équipe vous le transmettra rapidement.<?php endif; ?></p>
        <?php if (!empty($paymentSummary['sumup_missing'])): ?>
            <p class="admin-readonly-note">Aucun lien SumUp actif ne correspond au montant <?= e((string) ($paymentSummary['amount_label'] ?? '')); ?>. Ajoutez ou activez le lien correspondant dans “Liens SumUp”.</p>
        <?php endif; ?>
    <?php else: ?>
        <p class="admin-cell-meta">Titulaire : <?= e((string) ($paymentSummary['bank_account_holder'] ?? 'Non configuré')); ?></p>
        <p class="admin-cell-meta">IBAN/RIB : <?= e((string) ($paymentSummary['bank_iban'] ?? 'Non configuré')); ?></p>
        <p class="admin-cell-meta">BIC : <?= e((string) ($paymentSummary['bank_bic'] ?? 'Non configuré')); ?></p>
    <?php endif; ?>

    <div class="admin-action-row" style="margin-top: 1rem;">
        <form method="post" action="/admin/reservations/<?= e((string) $reservation['id']); ?>/payment-request-sent">
            <?= csrf_field(); ?>
            <button class="admin-btn-secondary" type="submit">Marquer demande de paiement envoyée</button>
        </form>
        <form method="post" action="/admin/reservations/<?= e((string) $reservation['id']); ?>/payment-received">
            <?= csrf_field(); ?>
            <button class="admin-btn-primary" type="submit">Marquer paiement reçu</button>
        </form>
    </div>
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
        <div class="admin-reservation-action-grid">
            <?php if ($reservationStatus === 'pending'): ?>
                <form method="post" action="/admin/reservations/<?= e((string) $reservation['id']); ?>/confirm" class="admin-reservation-action-card" onsubmit="return confirm('Confirmer cette réservation client ? Le système vérifiera une dernière fois la journée et enverra un email client.');">
                    <?= csrf_field(); ?>
                    <div>
                        <h3 class="admin-card-title">Confirmer la réservation</h3>
                        <p class="admin-card-subtitle">Vous allez confirmer la réservation de <?= e($fullClientName); ?> pour <?= e((string) $reservation['participants_count']); ?> participant<?= (int) $reservation['participants_count'] > 1 ? 's' : ''; ?>, le <?= e((string) $reservation['slot_date']); ?>, bateau <?= e((string) $reservation['boat_name']); ?>, journée <?= e((string) $reservation['start_time']); ?> -> <?= e((string) $reservation['end_time']); ?>. Paiement demandé : <?= e($paymentMethodLabel); ?>.</p>
                        <p class="admin-cell-meta">Avant validation, le système revérifie le bateau, la date, la disponibilité liée et les conflits actifs. Un email de confirmation sera envoyé au client.</p>
                    </div>
                    <?php if ((string) ($reservation['payment_status'] ?? 'pending') !== 'paid'): ?>
                        <label class="admin-cell-meta">
                            <input type="checkbox" name="force_confirm_without_payment" value="1" required>
                            Je confirme explicitement malgré un paiement non marqué comme reçu.
                        </label>
                    <?php endif; ?>
                    <button class="admin-btn-primary" type="submit">Confirmer et envoyer l’email client</button>
                </form>

                <form method="post" action="/admin/reservations/<?= e((string) $reservation['id']); ?>/reject" class="admin-reservation-action-card admin-reservation-action-card--danger" onsubmit="return confirm('Refuser cette demande ? La journée sera libérée et un email client sera envoyé avec votre message.');">
                    <?= csrf_field(); ?>
                    <div>
                        <h3 class="admin-card-title">Refuser la demande</h3>
                        <p class="admin-card-subtitle"><?= e($actionSummary); ?></p>
                        <p class="admin-cell-meta">Après validation : la demande passera en refusée, la journée liée sera libérée si elle était bloquée par cette demande, et un email client sera envoyé.</p>
                    </div>
                    <label>
                        Message envoyé au client
                        <textarea name="note" required placeholder="Bonjour, nous sommes désolés, votre réservation du <?= e((string) $reservation['slot_date']); ?> ne peut pas être confirmée car ..."></textarea>
                    </label>
                    <button class="admin-btn-danger" type="submit">Refuser et envoyer le message</button>
                </form>
            <?php endif; ?>

            <?php if ($reservationStatus === 'confirmed'): ?>
                <form method="post" action="/admin/reservations/<?= e((string) $reservation['id']); ?>/complete" class="admin-reservation-action-card" onsubmit="return confirm('Clôturer cette journée ? Aucun email client automatique n’est prévu pour cette action.');">
                    <?= csrf_field(); ?>
                    <div>
                        <h3 class="admin-card-title">Clôturer la journée</h3>
                        <p class="admin-card-subtitle"><?= e($actionSummary); ?></p>
                        <p class="admin-cell-meta">Après validation : la réservation passera en clôturée. Aucun email client automatique n’est prévu pour cette action.</p>
                    </div>
                    <button class="admin-btn-link" type="submit">Clôturer la journée</button>
                </form>
            <?php endif; ?>

            <form method="post" action="/admin/reservations/<?= e((string) $reservation['id']); ?>/cancel" class="admin-reservation-action-card admin-reservation-action-card--danger" onsubmit="return confirm('Annuler cette réservation ? La journée sera libérée et un email client sera envoyé avec votre message.');">
                <?= csrf_field(); ?>
                <div>
                    <h3 class="admin-card-title">Annuler la réservation</h3>
                    <p class="admin-card-subtitle"><?= e($actionSummary); ?></p>
                    <p class="admin-cell-meta">Après validation : la réservation passera en annulée, la journée liée sera libérée, et un email client sera envoyé.</p>
                </div>
                <label>
                    Message envoyé au client
                    <textarea name="note" required placeholder="Bonjour, nous sommes désolés, votre réservation du <?= e((string) $reservation['slot_date']); ?> doit être annulée car ..."></textarea>
                </label>
                <button class="admin-btn-secondary" type="submit">Annuler et envoyer le message</button>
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
