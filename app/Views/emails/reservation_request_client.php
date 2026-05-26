<?php
$clientName = trim((string) (($reservation['first_name'] ?? '') . ' ' . ($reservation['last_name'] ?? '')));
$boatName = (string) ($reservation['boat_name'] ?? 'votre bateau');
$slotDate = (string) ($reservation['slot_date'] ?? '');
$reference = (string) ($reservation['reference'] ?? '');
$participants = (int) ($reservation['participants_count'] ?? 0);
$specialRequests = trim((string) ($reservation['special_requests'] ?? ''));
$payment = is_array($reservation['payment'] ?? null) ? $reservation['payment'] : [];
$paymentUrl = trim((string) ($payment['payment_url'] ?? $payment['sumup_url'] ?? ''));

$formatDate = static function (string $date): string {
    try {
        $dateObject = new DateTimeImmutable($date);
        return $dateObject->format('d/m/Y');
    } catch (Throwable $e) {
        return $date;
    }
};

$displayDate = $formatDate($slotDate);
$displayHours = trim((string) site_setting('business_hours', config('front.offer.full_day_hours', '09h30 - 16h00')));

$emailTitle = 'Votre demande de réservation est bien reçue';
$emailHeadline = 'Votre demande de réservation est bien reçue';
$emailIntro = $clientName !== ''
    ? 'Merci ' . $clientName . ', nous avons bien reçu votre demande pour une sortie avec MG FAMILY’S BOATS.'
    : 'Nous avons bien reçu votre demande pour une sortie avec MG FAMILY’S BOATS.';

ob_start();
?>
<p style="margin:0 0 16px; line-height:1.7;">Merci pour votre confiance. Votre demande a bien été reçue.</p>

<div style="padding:20px; border-radius:14px; background:#f7fbfe; border:1px solid #dbeaf4;">
    <p style="margin:0 0 10px;"><strong>Référence :</strong> <?= e($reference); ?></p>
    <p style="margin:0 0 10px;"><strong>Bateau :</strong> <?= e($boatName); ?></p>
    <p style="margin:0 0 10px;"><strong>Date :</strong> <?= e($displayDate); ?></p>
    <p style="margin:0 0 10px;"><strong>Horaire :</strong> <?= e($displayHours); ?></p>
    <p style="margin:0 0 10px;"><strong>Participants :</strong> <?= e((string) $participants); ?></p>
    <p style="margin:0;"><strong>Montant :</strong> <?= e((string) ($payment['amount_label'] ?? 'Montant à confirmer')); ?></p>
</div>

<div style="margin-top:20px; padding:20px; border-radius:14px; background:#fff9f0; border:1px solid #f2dfb4;">
    <p style="margin:0 0 8px;"><strong>Prochaine étape</strong></p>
    <p style="margin:0 0 16px; line-height:1.7;">Pour finaliser votre réservation, vous pouvez effectuer le paiement via le lien sécurisé ci-dessous.</p>
    <p style="margin:0;">
        <a href="<?= e($paymentUrl); ?>" style="display:inline-block; padding:13px 22px; border-radius:999px; background:#061b33; color:#ffffff; text-decoration:none; font-weight:800;">Finaliser mon paiement</a>
    </p>
    <p style="margin:16px 0 0; line-height:1.7;">Votre réservation sera confirmée dès réception du paiement.</p>
</div>

<?php if ($specialRequests !== ''): ?>
    <div style="margin-top:20px; padding:18px; border-radius:14px; background:#fff9f0; border:1px solid #f2dfb4;">
        <p style="margin:0 0 8px;"><strong>Vos demandes particulieres</strong></p>
        <p style="margin:0; line-height:1.7;"><?= nl2br(e($specialRequests)); ?></p>
    </div>
<?php endif; ?>

<div style="margin-top:20px; padding:18px; border-radius:14px; background:#f4fbfb; border:1px solid #cfe9ec;">
    <p style="margin:0 0 8px;"><strong>Message de notre équipe</strong></p>
    <p style="margin:0; line-height:1.7;">Nous avons hâte de vous accueillir prochainement au port de Saint-Louis. Notre équipe revient vers vous rapidement pour confirmer les détails pratiques de votre sortie.</p>
</div>

<p style="margin:20px 0 0; line-height:1.7;">Pour toute question avant votre sortie, vous pouvez simplement nous recontacter en rappelant votre référence : <?= e($reference); ?>.</p>
<p style="margin:16px 0 0; line-height:1.7;">À très bientôt à bord,<br>L’équipe MG FAMILY’S BOATS</p>
<?php
$emailBodyHtml = (string) ob_get_clean();

require __DIR__ . '/partials/shell.php';
