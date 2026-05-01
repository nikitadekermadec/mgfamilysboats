<?php
$clientName = trim((string) (($reservation['first_name'] ?? '') . ' ' . ($reservation['last_name'] ?? '')));
$boatName = (string) ($reservation['boat_name'] ?? 'votre bateau');
$slotDate = (string) ($reservation['slot_date'] ?? '');
$startTime = (string) ($reservation['start_time'] ?? '');
$endTime = (string) ($reservation['end_time'] ?? '');
$reference = (string) ($reservation['reference'] ?? '');
$participants = (int) ($reservation['participants_count'] ?? 0);
$decisionReason = trim((string) ($reservation['decision_reason'] ?? ''));

$headline = match ($eventType) {
    'reservation_confirmed' => 'Votre reservation est confirmee',
    'reservation_rejected' => 'Votre demande de reservation n\'a pas pu etre confirmee',
    'reservation_cancelled' => 'Votre reservation a ete annulee',
    default => 'Mise a jour de votre reservation',
};

$mainMessage = match ($eventType) {
    'reservation_confirmed' => 'Votre bateau est reserve pour la date choisie.',
    'reservation_rejected' => 'Le créneau demandé n\'a pas pu etre confirme.',
    'reservation_cancelled' => 'La reservation n\'est plus active.',
    default => 'Votre dossier a ete mis a jour.',
};
?>
Bonjour<?= $clientName !== '' ? ' ' . $clientName : ''; ?>,

<?= $headline . "\n\n"; ?>
<?= $mainMessage . "\n\n"; ?>
Reference : <?= $reference . "\n"; ?>
Bateau : <?= $boatName . "\n"; ?>
Date : <?= $slotDate . "\n"; ?>
Horaire : <?= $startTime; ?> - <?= $endTime . "\n"; ?>
Participants : <?= $participants . "\n"; ?>
<?php if ($decisionReason !== ''): ?>

Précision de notre équipe :
<?= $decisionReason . "\n"; ?>
<?php endif; ?>

Pour toute question, il suffit de nous recontacter en rappelant cette référence.
