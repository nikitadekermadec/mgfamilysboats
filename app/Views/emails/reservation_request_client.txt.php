<?php
$clientName = trim((string) (($reservation['first_name'] ?? '') . ' ' . ($reservation['last_name'] ?? '')));
$boatName = (string) ($reservation['boat_name'] ?? 'votre bateau');
$slotDate = (string) ($reservation['slot_date'] ?? '');
$startTime = (string) ($reservation['start_time'] ?? '');
$endTime = (string) ($reservation['end_time'] ?? '');
$reference = (string) ($reservation['reference'] ?? '');
$participants = (int) ($reservation['participants_count'] ?? 0);
$specialRequests = trim((string) ($reservation['special_requests'] ?? ''));
?>
Bonjour<?= $clientName !== '' ? ' ' . $clientName : ''; ?>,

Votre demande de reservation a bien ete recue par MG FAMILY'S BOATS.

Reference : <?= $reference . "\n"; ?>
Bateau : <?= $boatName . "\n"; ?>
Date : <?= $slotDate . "\n"; ?>
Horaire : <?= $startTime; ?> - <?= $endTime . "\n"; ?>
Participants : <?= $participants . "\n"; ?>
<?php if ($specialRequests !== ''): ?>

Demandes particulieres :
<?= $specialRequests . "\n"; ?>
<?php endif; ?>

Notre equipe va revenir vers vous rapidement pour confirmer la suite.
