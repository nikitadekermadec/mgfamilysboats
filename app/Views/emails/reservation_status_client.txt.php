<?php
$clientName = trim((string) (($reservation['first_name'] ?? '') . ' ' . ($reservation['last_name'] ?? '')));
$boatName = (string) ($reservation['boat_name'] ?? 'votre bateau');
$slotDate = (string) ($reservation['slot_date'] ?? '');
$startTime = (string) ($reservation['start_time'] ?? '');
$endTime = (string) ($reservation['end_time'] ?? '');
$reference = (string) ($reservation['reference'] ?? '');
$participants = (int) ($reservation['participants_count'] ?? 0);
$decisionReason = trim((string) ($reservation['decision_reason'] ?? ''));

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

$headline = match ($eventType) {
    'reservation_confirmed' => 'Votre réservation est confirmée',
    'reservation_rejected' => 'Votre demande de réservation n’a pas pu être confirmée',
    'reservation_cancelled' => 'Votre réservation a été annulée',
    default => 'Mise à jour de votre réservation',
};

$mainMessage = match ($eventType) {
    'reservation_confirmed' => 'Bonne nouvelle, votre sortie avec MG FAMILY’S BOATS est bien confirmée. Toute notre équipe est ravie de vous accueillir prochainement à bord pour une belle journée en mer à Marie-Galante.',
    'reservation_rejected' => 'Nous sommes désolés, la date demandée ne peut pas être confirmée dans les conditions actuelles. Notre équipe reste disponible pour vous aider à trouver une autre journée.',
    'reservation_cancelled' => 'Votre réservation n’est plus active. Nous restons disponibles pour vous accompagner et répondre à vos questions si besoin.',
    default => 'Votre dossier a bien été mis à jour par notre équipe.',
};

$teamMessage = match ($eventType) {
    'reservation_confirmed' => 'Tout est prêt de notre côté. Nous avons hâte de vous accueillir au port de Saint-Louis et de vous faire profiter d’un moment agréable sur l’eau.',
    'reservation_rejected' => 'Notre équipe reste à votre écoute pour vous proposer une alternative si une autre date peut vous convenir.',
    'reservation_cancelled' => 'Merci pour votre compréhension. Si un échange est nécessaire, vous pouvez nous répondre directement en rappelant votre référence.',
    default => 'Notre équipe reste disponible pour vous accompagner avec plaisir.',
};
?>
Bonjour<?= $clientName !== '' ? ' ' . $clientName : ''; ?>,

<?= $headline . "\n\n"; ?>
<?= $mainMessage . "\n\n"; ?>
Référence : <?= $reference . "\n"; ?>
Bateau : <?= $boatName . "\n"; ?>
Date : <?= $displayDate . "\n"; ?>
Horaire : <?= $displayStartTime; ?> – <?= $displayEndTime . "\n"; ?>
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
