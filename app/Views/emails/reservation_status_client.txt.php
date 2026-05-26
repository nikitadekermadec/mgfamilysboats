<?php
$clientName = trim((string) (($reservation['first_name'] ?? '') . ' ' . ($reservation['last_name'] ?? '')));
$boatName = (string) ($reservation['boat_name'] ?? 'votre bateau');
$slotDate = (string) ($reservation['slot_date'] ?? '');
$reference = (string) ($reservation['reference'] ?? '');
$participants = (int) ($reservation['participants_count'] ?? 0);
$decisionReason = trim((string) ($reservation['decision_reason'] ?? ''));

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

$headline = 'Mise à jour de votre réservation';
$mainMessage = 'Votre dossier a bien été mis à jour par notre équipe.';
$teamMessage = 'Notre équipe reste disponible pour vous accompagner avec plaisir.';

if ($eventType === 'reservation_confirmed') {
    $headline = 'Votre réservation est confirmée';
    $mainMessage = 'Bonne nouvelle, votre sortie avec MG FAMILY’S BOATS est bien confirmée. Toute notre équipe est ravie de vous accueillir prochainement à bord pour une belle journée en mer à Marie-Galante.';
    $teamMessage = 'Tout est prêt de notre côté. Nous avons hâte de vous accueillir au port de Saint-Louis et de vous faire profiter d’un moment agréable sur l’eau.';
} elseif ($eventType === 'reservation_rejected') {
    $headline = 'Votre demande de réservation n’a pas pu être confirmée';
    $mainMessage = 'Nous sommes désolés, la date demandée ne peut pas être confirmée dans les conditions actuelles. Notre équipe reste disponible pour vous aider à trouver une autre journée.';
    $teamMessage = 'Notre équipe reste à votre écoute pour vous proposer une alternative si une autre date peut vous convenir.';
} elseif ($eventType === 'reservation_cancelled') {
    $headline = 'Votre réservation a été annulée';
    $mainMessage = 'Votre réservation n’est plus active. Nous restons disponibles pour vous accompagner et répondre à vos questions si besoin.';
    $teamMessage = 'Merci pour votre compréhension. Si un échange est nécessaire, vous pouvez nous répondre directement en rappelant votre référence.';
}
?>
Bonjour<?= $clientName !== '' ? ' ' . $clientName : ''; ?>,

<?= $headline . "\n\n"; ?>
<?= $mainMessage . "\n\n"; ?>
Référence : <?= $reference . "\n"; ?>
Bateau : <?= $boatName . "\n"; ?>
Date : <?= $displayDate . "\n"; ?>
Horaire : <?= $displayHours . "\n"; ?>
Participants : <?= $participants . "\n"; ?>

Message de notre équipe :
<?= $teamMessage . "\n"; ?>
<?php if ($decisionReason !== ''): ?>

Précision de notre équipe :
<?= $decisionReason . "\n"; ?>
<?php endif; ?>

Pour toute question avant votre sortie, vous pouvez simplement nous recontacter en rappelant votre référence : <?= $reference . "\n"; ?>

À très bientôt à bord,
L’équipe MG FAMILY’S BOATS
