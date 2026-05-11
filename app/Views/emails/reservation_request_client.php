<?php
$clientName = trim((string) (($reservation['first_name'] ?? '') . ' ' . ($reservation['last_name'] ?? '')));
$boatName = (string) ($reservation['boat_name'] ?? 'votre bateau');
$slotDate = (string) ($reservation['slot_date'] ?? '');
$startTime = (string) ($reservation['start_time'] ?? '');
$endTime = (string) ($reservation['end_time'] ?? '');
$reference = (string) ($reservation['reference'] ?? '');
$participants = (int) ($reservation['participants_count'] ?? 0);
$specialRequests = trim((string) ($reservation['special_requests'] ?? ''));
$payment = is_array($reservation['payment'] ?? null) ? $reservation['payment'] : [];
$paymentMethod = (string) ($payment['method'] ?? '');

$formatDate = static function (string $date): string {
    try {
        $dateObject = new DateTimeImmutable($date);
        return $dateObject->format('d/m/Y');
    } catch (Throwable) {
        return $date;
    }
};

$formatTime = static function (string $time): string {
    $time = substr($time, 0, 5);
    return $time !== '' ? str_replace(':', 'h', $time) : '';
};

$displayDate = $formatDate($slotDate);
$displayStartTime = $formatTime($startTime);
$displayEndTime = $formatTime($endTime);

$emailTitle = 'Votre demande de réservation est bien reçue';
$emailHeadline = 'Votre demande de réservation est bien reçue';
$emailIntro = $clientName !== ''
    ? 'Merci ' . $clientName . ', nous avons bien reçu votre demande pour une sortie avec MG FAMILY’S BOATS.'
    : 'Nous avons bien reçu votre demande pour une sortie avec MG FAMILY’S BOATS.';

ob_start();
?>
<p style="margin:0 0 16px; line-height:1.7;">Merci pour votre confiance. Votre demande est bien enregistrée et actuellement en attente de paiement. Notre équipe la suivra avec attention pour vous accompagner jusqu’à la confirmation finale.</p>

<div style="padding:20px; border-radius:14px; background:#f7fbfe; border:1px solid #dbeaf4;">
    <p style="margin:0 0 10px;"><strong>Référence :</strong> <?= e($reference); ?></p>
    <p style="margin:0 0 10px;"><strong>Bateau :</strong> <?= e($boatName); ?></p>
    <p style="margin:0 0 10px;"><strong>Date :</strong> <?= e($displayDate); ?></p>
    <p style="margin:0 0 10px;"><strong>Horaire :</strong> <?= e($displayStartTime); ?> – <?= e($displayEndTime); ?></p>
    <p style="margin:0 0 10px;"><strong>Participants :</strong> <?= e((string) $participants); ?></p>
    <p style="margin:0;"><strong>Montant :</strong> <?= e((string) ($payment['amount_label'] ?? 'Montant à confirmer')); ?></p>
</div>

<div style="margin-top:20px; padding:20px; border-radius:14px; background:#fff9f0; border:1px solid #f2dfb4;">
    <?php if ($paymentMethod === 'bank_transfer'): ?>
        <p style="margin:0 0 12px; line-height:1.7;">Pour confirmer votre réservation, merci d’effectuer le virement avec les informations bancaires ci-dessous. Sans réception du paiement, la réservation ne pourra pas être confirmée.</p>
        <?php if (!empty($payment['bank_account_holder'])): ?><p style="margin:0 0 8px;"><strong>Titulaire :</strong> <?= e((string) $payment['bank_account_holder']); ?></p><?php endif; ?>
        <?php if (!empty($payment['bank_iban'])): ?><p style="margin:0 0 8px;"><strong>IBAN/RIB :</strong> <?= e((string) $payment['bank_iban']); ?></p><?php endif; ?>
        <?php if (!empty($payment['bank_bic'])): ?><p style="margin:0 0 8px;"><strong>BIC :</strong> <?= e((string) $payment['bank_bic']); ?></p><?php endif; ?>
        <p style="margin:0 0 8px;"><strong>Référence à indiquer :</strong> <?= e($reference); ?></p>
        <?php if (!empty($payment['bank_instructions'])): ?><p style="margin:0; line-height:1.7;"><?= nl2br(e((string) $payment['bank_instructions'])); ?></p><?php endif; ?>
    <?php elseif ($paymentMethod === 'sumup_link'): ?>
        <p style="margin:0 0 12px; line-height:1.7;">Pour confirmer votre réservation, merci de régler via le lien SumUp ci-dessous. Sans réception du paiement, la réservation ne pourra pas être confirmée.</p>
        <?php if (!empty($payment['sumup_url'])): ?>
            <p style="margin:0 0 8px;"><strong>Lien SumUp :</strong> <a href="<?= e((string) $payment['sumup_url']); ?>"><?= e((string) $payment['sumup_url']); ?></a></p>
        <?php else: ?>
            <p style="margin:0 0 8px;">Lien de paiement en préparation, l’équipe vous le transmettra rapidement.</p>
        <?php endif; ?>
        <p style="margin:0;"><strong>Référence réservation :</strong> <?= e($reference); ?></p>
    <?php endif; ?>
</div>

<?php if ($specialRequests !== ''): ?>
    <div style="margin-top:20px; padding:18px; border-radius:14px; background:#fff9f0; border:1px solid #f2dfb4;">
        <p style="margin:0 0 8px;"><strong>Vos demandes particulieres</strong></p>
        <p style="margin:0; line-height:1.7;"><?= nl2br(e($specialRequests)); ?></p>
    </div>
<?php endif; ?>

<div style="margin-top:20px; padding:18px; border-radius:14px; background:#f4fbfb; border:1px solid #cfe9ec;">
    <p style="margin:0 0 8px;"><strong>Message de notre équipe</strong></p>
    <p style="margin:0; line-height:1.7;">Nous avons hâte de vous accueillir prochainement au port de Saint-Louis. Dès réception du paiement, notre équipe pourra finaliser la confirmation de votre sortie.</p>
</div>

<p style="margin:20px 0 0; line-height:1.7;">Pour toute question avant votre sortie, vous pouvez simplement nous recontacter en rappelant votre référence : <?= e($reference); ?>.</p>
<p style="margin:16px 0 0; line-height:1.7;">À très bientôt à bord,<br>L’équipe MG FAMILY’S BOATS</p>
<?php
$emailBodyHtml = (string) ob_get_clean();

require __DIR__ . '/partials/shell.php';
