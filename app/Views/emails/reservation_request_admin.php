<?php
$clientName = trim((string) (($reservation['first_name'] ?? '') . ' ' . ($reservation['last_name'] ?? '')));
$boatName = (string) ($reservation['boat_name'] ?? '');
$slotDate = (string) ($reservation['slot_date'] ?? '');
$startTime = (string) ($reservation['start_time'] ?? '');
$endTime = (string) ($reservation['end_time'] ?? '');
$reference = (string) ($reservation['reference'] ?? '');
$participants = (int) ($reservation['participants_count'] ?? 0);
$payment = is_array($reservation['payment'] ?? null) ? $reservation['payment'] : [];
$email = (string) ($reservation['email'] ?? '');
$phone = (string) ($reservation['phone'] ?? '');
$country = trim((string) ($reservation['country'] ?? ''));
$specialRequests = trim((string) ($reservation['special_requests'] ?? ''));
$requestedAt = (string) ($reservation['requested_at'] ?? '');

$emailTitle = 'Nouvelle demande de reservation';
$emailHeadline = 'Nouvelle demande de reservation';
$emailIntro = 'Une réservation est maintenant en attente dans le back-office.';

ob_start();
?>
<div style="padding:20px; border-radius:14px; background:#f7fbfe; border:1px solid #dbeaf4;">
    <p style="margin:0 0 10px;"><strong>Reference :</strong> <?= e($reference); ?></p>
    <p style="margin:0 0 10px;"><strong>Date de demande :</strong> <?= e($requestedAt); ?></p>
    <p style="margin:0 0 10px;"><strong>Bateau :</strong> <?= e($boatName); ?></p>
    <p style="margin:0 0 10px;"><strong>Sortie :</strong> <?= e($slotDate); ?> de <?= e($startTime); ?> a <?= e($endTime); ?></p>
    <p style="margin:0 0 10px;"><strong>Participants :</strong> <?= e((string) $participants); ?></p>
    <p style="margin:0 0 10px;"><strong>Moyen de paiement :</strong> <?= e((string) ($payment['method_label'] ?? 'Non renseigné')); ?></p>
    <p style="margin:0 0 10px;"><strong>Montant :</strong> <?= e((string) ($payment['amount_label'] ?? 'Montant à confirmer')); ?></p>
    <p style="margin:0;"><strong>Statut paiement :</strong> <?= e((string) ($payment['status_label'] ?? 'En attente')); ?></p>
</div>

<div style="margin-top:20px; padding:20px; border-radius:14px; background:#ffffff; border:1px solid #dbeaf4;">
    <p style="margin:0 0 10px;"><strong>Client :</strong> <?= e($clientName); ?></p>
    <p style="margin:0 0 10px;"><strong>Email :</strong> <?= e($email); ?></p>
    <p style="margin:0 0 10px;"><strong>Téléphone :</strong> <?= e($phone); ?></p>
    <?php if ($country !== ''): ?>
        <p style="margin:0;"><strong>Pays :</strong> <?= e($country); ?></p>
    <?php endif; ?>
</div>

<?php if ($specialRequests !== ''): ?>
    <div style="margin-top:20px; padding:18px; border-radius:14px; background:#fff9f0; border:1px solid #f2dfb4;">
        <p style="margin:0 0 8px;"><strong>Demandes particulieres</strong></p>
        <p style="margin:0; line-height:1.7;"><?= nl2br(e($specialRequests)); ?></p>
    </div>
<?php endif; ?>
<?php
$emailBodyHtml = (string) ob_get_clean();

require __DIR__ . '/partials/shell.php';
