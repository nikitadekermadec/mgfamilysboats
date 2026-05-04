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
?>
Bonjour<?= $clientName !== '' ? ' ' . $clientName : ''; ?>,

Votre demande de reservation a bien ete recue par MG FAMILY'S BOATS.
Elle est actuellement en attente de paiement.

Reference : <?= $reference . "\n"; ?>
Bateau : <?= $boatName . "\n"; ?>
Date : <?= $slotDate . "\n"; ?>
Horaire : <?= $startTime; ?> - <?= $endTime . "\n"; ?>
Participants : <?= $participants . "\n"; ?>
Montant : <?= (string) ($payment['amount_label'] ?? 'Montant a confirmer') . "\n"; ?>
<?php if ($paymentMethod === 'bank_transfer'): ?>

Pour confirmer votre reservation, merci d'effectuer le virement avec les informations bancaires ci-dessous.
Sans reception du paiement, la reservation ne pourra pas etre confirmee.

Titulaire : <?= (string) ($payment['bank_account_holder'] ?? '') . "\n"; ?>
IBAN/RIB : <?= (string) ($payment['bank_iban'] ?? '') . "\n"; ?>
BIC : <?= (string) ($payment['bank_bic'] ?? '') . "\n"; ?>
Reference a indiquer : <?= $reference . "\n"; ?>
<?= trim((string) ($payment['bank_instructions'] ?? '')) . "\n"; ?>
<?php elseif ($paymentMethod === 'sumup_link'): ?>

Pour confirmer votre reservation, merci de regler via le lien SumUp ci-dessous.
Sans reception du paiement, la reservation ne pourra pas etre confirmee.

<?php if (!empty($payment['sumup_url'])): ?>
Lien SumUp : <?= (string) $payment['sumup_url'] . "\n"; ?>
<?php else: ?>
Lien de paiement en preparation, l'equipe vous le transmettra rapidement.
<?php endif; ?>
Reference reservation : <?= $reference . "\n"; ?>
<?php endif; ?>
<?php if ($specialRequests !== ''): ?>

Demandes particulieres :
<?= $specialRequests . "\n"; ?>
<?php endif; ?>

Notre equipe confirmera manuellement la reservation apres reception du paiement.
