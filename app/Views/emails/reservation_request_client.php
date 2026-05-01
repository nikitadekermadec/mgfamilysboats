<?php
$clientName = trim((string) (($reservation['first_name'] ?? '') . ' ' . ($reservation['last_name'] ?? '')));
$boatName = (string) ($reservation['boat_name'] ?? 'votre bateau');
$slotDate = (string) ($reservation['slot_date'] ?? '');
$startTime = (string) ($reservation['start_time'] ?? '');
$endTime = (string) ($reservation['end_time'] ?? '');
$reference = (string) ($reservation['reference'] ?? '');
$participants = (int) ($reservation['participants_count'] ?? 0);
$specialRequests = trim((string) ($reservation['special_requests'] ?? ''));

$emailTitle = 'Demande de reservation recue';
$emailHeadline = 'Demande de reservation bien recue';
$emailIntro = $clientName !== ''
    ? 'Merci ' . $clientName . ', votre demande a bien ete enregistrée.'
    : 'Votre demande a bien ete enregistrée.';

ob_start();
?>
<p style="margin:0 0 16px; line-height:1.7;">Notre équipe va maintenant vérifier la disponibilité et revenir vers vous rapidement pour la suite.</p>

<div style="padding:20px; border-radius:14px; background:#f7fbfe; border:1px solid #dbeaf4;">
    <p style="margin:0 0 10px;"><strong>Reference :</strong> <?= e($reference); ?></p>
    <p style="margin:0 0 10px;"><strong>Bateau :</strong> <?= e($boatName); ?></p>
    <p style="margin:0 0 10px;"><strong>Date :</strong> <?= e($slotDate); ?></p>
    <p style="margin:0 0 10px;"><strong>Horaire :</strong> <?= e($startTime); ?> - <?= e($endTime); ?></p>
    <p style="margin:0;"><strong>Participants :</strong> <?= e((string) $participants); ?></p>
</div>

<?php if ($specialRequests !== ''): ?>
    <div style="margin-top:20px; padding:18px; border-radius:14px; background:#fff9f0; border:1px solid #f2dfb4;">
        <p style="margin:0 0 8px;"><strong>Vos demandes particulieres</strong></p>
        <p style="margin:0; line-height:1.7;"><?= nl2br(e($specialRequests)); ?></p>
    </div>
<?php endif; ?>

<p style="margin:20px 0 0; line-height:1.7;">Vous n'avez rien d'autre a faire pour le moment. Si besoin, vous pouvez nous recontacter en rappelant votre référence.</p>
<?php
$emailBodyHtml = (string) ob_get_clean();

require __DIR__ . '/partials/shell.php';
