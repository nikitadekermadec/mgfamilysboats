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
?>
Bonjour<?= $clientName !== '' ? ' ' . $clientName : ''; ?>,

Merci pour votre confiance. Votre demande de réservation a bien été reçue par MG FAMILY’S BOATS.

Référence : <?= $reference . "\n"; ?>
Bateau : <?= $boatName . "\n"; ?>
Date : <?= $displayDate . "\n"; ?>
Horaire : <?= $displayHours . "\n"; ?>
Participants : <?= $participants . "\n"; ?>
Montant : <?= (string) ($payment['amount_label'] ?? 'Montant à confirmer') . "\n"; ?>

Prochaine étape :
Pour finaliser votre réservation, vous pouvez effectuer le paiement via le lien sécurisé ci-dessous.

Finaliser mon paiement : <?= $paymentUrl . "\n"; ?>
Votre réservation sera confirmée dès réception du paiement.

<?php if ($specialRequests !== ''): ?>

Demandes particulières :
<?= $specialRequests . "\n"; ?>
<?php endif; ?>

Message de notre équipe :
Nous avons hâte de vous accueillir prochainement au port de Saint-Louis. Notre équipe revient vers vous rapidement pour confirmer les détails pratiques de votre sortie.

Pour toute question avant votre sortie, vous pouvez simplement nous recontacter en rappelant votre référence : <?= $reference . "\n"; ?>

À très bientôt à bord,
L’équipe MG FAMILY’S BOATS
