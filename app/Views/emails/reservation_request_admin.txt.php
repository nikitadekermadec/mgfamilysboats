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
?>
Nouvelle demande de reservation en attente

Reference : <?= $reference . "\n"; ?>
Date de demande : <?= $requestedAt . "\n"; ?>
Bateau : <?= $boatName . "\n"; ?>
Sortie : <?= $slotDate; ?> de <?= $startTime; ?> a <?= $endTime . "\n"; ?>
Participants : <?= $participants . "\n"; ?>
Moyen de paiement : <?= (string) ($payment['method_label'] ?? 'Non renseigne') . "\n"; ?>
Montant : <?= (string) ($payment['amount_label'] ?? 'Montant a confirmer') . "\n"; ?>
Statut paiement : <?= (string) ($payment['status_label'] ?? 'En attente') . "\n"; ?>

Client : <?= $clientName . "\n"; ?>
Email : <?= $email . "\n"; ?>
Telephone : <?= $phone . "\n"; ?>
<?php if ($country !== ''): ?>
Pays : <?= $country . "\n"; ?>
<?php endif; ?>
<?php if ($specialRequests !== ''): ?>

Demandes particulieres :
<?= $specialRequests . "\n"; ?>
<?php endif; ?>
