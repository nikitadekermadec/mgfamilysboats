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
?>
Bonjour<?= $clientName !== '' ? ' ' . $clientName : ''; ?>,

Merci pour votre confiance. Votre demande de réservation a bien été reçue par MG FAMILY’S BOATS.
Elle est actuellement en attente de paiement. Notre équipe la suivra avec attention pour vous accompagner jusqu’à la confirmation finale.

Référence : <?= $reference . "\n"; ?>
Bateau : <?= $boatName . "\n"; ?>
Date : <?= $displayDate . "\n"; ?>
Horaire : <?= $displayStartTime; ?> – <?= $displayEndTime . "\n"; ?>
Participants : <?= $participants . "\n"; ?>
Montant : <?= (string) ($payment['amount_label'] ?? 'Montant à confirmer') . "\n"; ?>
<?php if ($paymentMethod === 'bank_transfer'): ?>

Pour confirmer votre réservation, merci d’effectuer le virement avec les informations bancaires ci-dessous.
Sans réception du paiement, la réservation ne pourra pas être confirmée.

Titulaire : <?= (string) ($payment['bank_account_holder'] ?? '') . "\n"; ?>
IBAN/RIB : <?= (string) ($payment['bank_iban'] ?? '') . "\n"; ?>
BIC : <?= (string) ($payment['bank_bic'] ?? '') . "\n"; ?>
Référence à indiquer : <?= $reference . "\n"; ?>
<?= trim((string) ($payment['bank_instructions'] ?? '')) . "\n"; ?>
<?php elseif ($paymentMethod === 'sumup_link'): ?>

Pour confirmer votre réservation, merci de régler via le lien SumUp ci-dessous.
Sans réception du paiement, la réservation ne pourra pas être confirmée.

<?php if (!empty($payment['sumup_url'])): ?>
Lien SumUp : <?= (string) $payment['sumup_url'] . "\n"; ?>
<?php else: ?>
Lien de paiement en préparation, l’équipe vous le transmettra rapidement.
<?php endif; ?>
Référence réservation : <?= $reference . "\n"; ?>
<?php endif; ?>
<?php if ($specialRequests !== ''): ?>

Demandes particulières :
<?= $specialRequests . "\n"; ?>
<?php endif; ?>

Message de notre équipe :
Nous avons hâte de vous accueillir prochainement au port de Saint-Louis. Dès réception du paiement, notre équipe pourra finaliser la confirmation de votre sortie.

Pour toute question avant votre sortie, vous pouvez simplement nous recontacter en rappelant votre référence : <?= $reference . "\n"; ?>

À très bientôt à bord,
L’équipe MG FAMILY’S BOATS
