<?php
$clientName = trim((string) (($reservation['first_name'] ?? '') . ' ' . ($reservation['last_name'] ?? '')));
$boatName = (string) ($reservation['boat_name'] ?? '');
$slotDate = (string) ($reservation['slot_date'] ?? '');
$reference = (string) ($reservation['reference'] ?? '');
$participants = (int) ($reservation['participants_count'] ?? 0);
$payment = is_array($reservation['payment'] ?? null) ? $reservation['payment'] : [];
$paymentUrl = trim((string) ($payment['payment_url'] ?? $payment['sumup_url'] ?? ''));
$email = (string) ($reservation['email'] ?? '');
$phone = (string) ($reservation['phone'] ?? '');
$country = trim((string) ($reservation['country'] ?? ''));
$specialRequests = trim((string) ($reservation['special_requests'] ?? ''));
$requestedAt = (string) ($reservation['requested_at'] ?? '');
$displayHours = trim((string) site_setting('business_hours', config('front.offer.full_day_hours', '09h30 - 16h00')));
?>
Nouvelle demande de reservation en attente

Reference : <?= $reference . "\n"; ?>
Date de demande : <?= $requestedAt . "\n"; ?>
Bateau : <?= $boatName . "\n"; ?>
Sortie : <?= $slotDate; ?> · <?= $displayHours . "\n"; ?>
Participants : <?= $participants . "\n"; ?>
Paiement : Lien de paiement sécurisé joint à l’email client
Montant : <?= (string) ($payment['amount_label'] ?? 'Montant a confirmer') . "\n"; ?>
Statut paiement : <?= (string) ($payment['status_label'] ?? 'En attente') . "\n"; ?>

Le lien de paiement sécurisé a été joint à l’email client.
<?php if ($paymentUrl !== ''): ?>
Lien : <?= $paymentUrl . "\n"; ?>
<?php endif; ?>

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
