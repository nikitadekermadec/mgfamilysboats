<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<?php $reservationStatus = (string) $reservation['status']; ?>
<?php $fullClientName = trim((string) $reservation['first_name'] . ' ' . $reservation['last_name']); ?>
<?php $paymentMethodLabel = match ((string) ($reservation['requested_payment_method'] ?? '')) {
    'bank_transfer', 'transfer', 'sumup_link' => 'Lien de paiement à transmettre',
    'payment_link' => 'Lien de paiement à transmettre',
    default => 'Non renseigné',
}; ?>
<?php $paymentStatusLabel = match ((string) ($reservation['payment_status'] ?? 'pending')) {
    'request_sent' => 'Demande envoyée',
    'paid' => 'Payé',
    'refunded' => 'Remboursé',
    default => 'En attente',
}; ?>
<?php $paymentSummary = is_array($paymentSummary ?? null) ? $paymentSummary : []; ?>

<style>
    .admin-reservation-payment-card {
        margin-top: 2rem;
    }
</style>

<section class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Réservation <?= e((string) $reservation['reference']); ?></h1>
        <p class="admin-page-subtitle">Lecture d’une réservation journée : client, bateau, date, participants et suivi du paiement.</p>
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
        <span class="admin-info-label">Paiement</span>
        <p class="admin-info-value"><?= e($paymentMethodLabel); ?></p>
        <p class="admin-info-helper">Statut paiement : <?= e($paymentStatusLabel); ?></p>
    </article>
    <article class="admin-info-card admin-info-card--payment">
        <span class="admin-info-label">Montant</span>
        <p class="admin-info-value"><?= e((string) ($paymentSummary['amount_label'] ?? 'Montant à confirmer')); ?></p>
        <p class="admin-info-helper">Demande envoyée : <?= e((string) ($reservation['payment_request_sent_at'] ?? 'Non')); ?> · Reçu : <?= e((string) ($reservation['payment_received_at'] ?? 'Non')); ?></p>
    </article>
</section>

<section class="admin-card admin-reservation-payment-card">
    <h2 class="admin-card-title">Suivi paiement</h2>
    <p class="admin-card-subtitle">Le paiement reste manuel. Le client doit recevoir le lien de paiement par email après validation de la réservation.</p>

    <?php if (($reservation['requested_payment_method'] ?? '') === 'sumup_link'): ?>
        <p class="admin-cell-meta">Lien de paiement : <?php if (!empty($paymentSummary['sumup_url'])): ?><a href="<?= e((string) $paymentSummary['sumup_url']); ?>" target="_blank" rel="noopener"><?= e((string) ($paymentSummary['sumup_label'] ?: $paymentSummary['sumup_url'])); ?></a><?php else: ?>Lien de paiement à transmettre au client après validation.<?php endif; ?></p>
        <?php if (!empty($paymentSummary['sumup_missing'])): ?>
            <p class="admin-readonly-note">Aucun lien de paiement actif ne correspond au montant <?= e((string) ($paymentSummary['amount_label'] ?? '')); ?>. Ajoutez ou activez le lien correspondant dans “Liens de paiement”.</p>
        <?php endif; ?>
    <?php else: ?>
        <p class="admin-cell-meta">Lien de paiement à transmettre au client par email après validation. Aucun choix de paiement n’est demandé dans le parcours public.</p>
    <?php endif; ?>

</section>

<?php if (!empty($reservation['special_requests'])): ?>
    <section class="admin-card">
        <h2 class="admin-card-title">Demandes du client</h2>
        <p class="admin-card-subtitle"><?= nl2br(e((string) $reservation['special_requests'])); ?></p>
    </section>
<?php endif; ?>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
