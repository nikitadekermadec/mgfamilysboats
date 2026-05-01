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
    'reservation_rejected' => 'Votre demande n\'a pas pu etre confirmee',
    'reservation_cancelled' => 'Votre reservation a ete annulee',
    default => 'Mise a jour de votre reservation',
};

$intro = match ($eventType) {
    'reservation_confirmed' => 'Bonne nouvelle' . ($clientName !== '' ? ' ' . $clientName : '') . ', votre sortie est bien validée.',
    'reservation_rejected' => 'Merci' . ($clientName !== '' ? ' ' . $clientName : '') . ', nous revenons vers vous au sujet de votre demande.',
    'reservation_cancelled' => 'Votre dossier a été mis à jour' . ($clientName !== '' ? ', ' . $clientName : '') . '.',
    default => 'Le statut de votre réservation a été mis à jour.',
};

$mainMessage = match ($eventType) {
    'reservation_confirmed' => 'Votre bateau est réservé pour la date choisie. Nous vous conseillons de conserver cet email avec votre référence.',
    'reservation_rejected' => 'Le créneau demandé n\'a pas pu être confirmé. Si vous le souhaitez, nous pouvons vous aider à trouver une autre date.',
    'reservation_cancelled' => 'La réservation n\'est plus active. Si cette annulation n\'était pas attendue, contactez-nous pour vérifier la situation.',
    default => 'Votre dossier a été mis à jour.',
};

$emailTitle = $headline;
$emailHeadline = $headline;
$emailIntro = $intro;

ob_start();
?>
<p style="margin:0 0 16px; line-height:1.7;"><?= e($mainMessage); ?></p>

<div style="padding:20px; border-radius:14px; background:#f7fbfe; border:1px solid #dbeaf4;">
    <p style="margin:0 0 10px;"><strong>Reference :</strong> <?= e($reference); ?></p>
    <p style="margin:0 0 10px;"><strong>Bateau :</strong> <?= e($boatName); ?></p>
    <p style="margin:0 0 10px;"><strong>Date :</strong> <?= e($slotDate); ?></p>
    <p style="margin:0 0 10px;"><strong>Horaire :</strong> <?= e($startTime); ?> - <?= e($endTime); ?></p>
    <p style="margin:0;"><strong>Participants :</strong> <?= e((string) $participants); ?></p>
</div>

<?php if ($decisionReason !== ''): ?>
    <div style="margin-top:20px; padding:18px; border-radius:14px; background:#fff9f0; border:1px solid #f2dfb4;">
        <p style="margin:0 0 8px;"><strong>Précision de notre équipe</strong></p>
        <p style="margin:0; line-height:1.7;"><?= nl2br(e($decisionReason)); ?></p>
    </div>
<?php endif; ?>

<p style="margin:20px 0 0; line-height:1.7;">Pour toute question, il suffit de nous recontacter en rappelant la référence <?= e($reference); ?>.</p>
<?php
$emailBodyHtml = (string) ob_get_clean();

require __DIR__ . '/partials/shell.php';
