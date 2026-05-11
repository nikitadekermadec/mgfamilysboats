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
    'reservation_rejected' => 'Votre demande n’a pas pu être confirmée',
    'reservation_cancelled' => 'Votre réservation a été annulée',
    default => 'Mise à jour de votre réservation',
};

$intro = match ($eventType) {
    'reservation_confirmed' => 'Bonne nouvelle' . ($clientName !== '' ? ' ' . $clientName : '') . ', votre sortie avec MG FAMILY’S BOATS est bien confirmée.',
    'reservation_rejected' => 'Merci' . ($clientName !== '' ? ' ' . $clientName : '') . ', notre équipe revient vers vous avec une réponse claire concernant votre demande.',
    'reservation_cancelled' => 'Bonjour' . ($clientName !== '' ? ' ' . $clientName : '') . ', nous vous écrivons au sujet de votre sortie avec MG FAMILY’S BOATS.',
    default => 'Le suivi de votre réservation a été mis à jour par notre équipe.',
};

$mainMessage = match ($eventType) {
    'reservation_confirmed' => 'Toute notre équipe est ravie de vous accueillir prochainement à bord pour une belle journée en mer à Marie-Galante. Votre bateau est réservé pour la date choisie. Nous vous conseillons de conserver cet email, il contient votre référence de réservation.',
    'reservation_rejected' => 'Nous sommes désolés, la date demandée ne peut pas être confirmée dans les conditions actuelles. Si vous le souhaitez, nous pouvons vous aider à trouver une autre journée disponible.',
    'reservation_cancelled' => 'Votre réservation n’est plus active. Nous restons disponibles pour vous accompagner et répondre à vos questions si besoin.',
    default => 'Votre dossier a bien été mis à jour. Vous pouvez conserver cet email comme suivi de votre demande.',
};

$teamMessage = match ($eventType) {
    'reservation_confirmed' => 'Tout est prêt de notre côté.<br>Nous avons hâte de vous accueillir au port de Saint-Louis et de vous faire profiter d’un moment agréable sur l’eau.',
    'reservation_rejected' => 'Nous savons qu’une sortie en mer se prépare avec enthousiasme. Notre équipe reste à votre écoute pour vous proposer une alternative si une autre date peut vous convenir.',
    'reservation_cancelled' => 'Nous vous remercions pour votre compréhension. Si un échange est nécessaire avant la suite, vous pouvez nous répondre directement en rappelant votre référence.',
    default => 'Notre équipe reste disponible pour vous accompagner avec plaisir.',
};

$emailTitle = $headline;
$emailHeadline = $headline;
$emailIntro = $intro;

ob_start();
?>
<p style="margin:0 0 16px; line-height:1.7;"><?= e($mainMessage); ?></p>

<div style="padding:20px; border-radius:14px; background:#f7fbfe; border:1px solid #dbeaf4;">
    <p style="margin:0 0 10px;"><strong>Référence :</strong> <?= e($reference); ?></p>
    <p style="margin:0 0 10px;"><strong>Bateau :</strong> <?= e($boatName); ?></p>
    <p style="margin:0 0 10px;"><strong>Date :</strong> <?= e($displayDate); ?></p>
    <p style="margin:0 0 10px;"><strong>Horaire :</strong> <?= e($displayStartTime); ?> – <?= e($displayEndTime); ?></p>
    <p style="margin:0;"><strong>Participants :</strong> <?= e((string) $participants); ?></p>
</div>

<div style="margin-top:20px; padding:18px; border-radius:14px; background:#f4fbfb; border:1px solid #cfe9ec;">
    <p style="margin:0 0 8px;"><strong>Message de notre équipe</strong></p>
    <p style="margin:0; line-height:1.7;"><?= $teamMessage; ?></p>
</div>

<?php if ($decisionReason !== ''): ?>
    <div style="margin-top:20px; padding:18px; border-radius:14px; background:#fff9f0; border:1px solid #f2dfb4;">
        <p style="margin:0 0 8px;"><strong>Précision de notre équipe</strong></p>
        <p style="margin:0; line-height:1.7;"><?= nl2br(e($decisionReason)); ?></p>
    </div>
<?php endif; ?>

<p style="margin:20px 0 0; line-height:1.7;">Pour toute question avant votre sortie, vous pouvez simplement nous recontacter en rappelant votre référence : <?= e($reference); ?>.</p>
<p style="margin:16px 0 0; line-height:1.7;">À très bientôt à bord,<br>L’équipe MG FAMILY’S BOATS</p>
<?php
$emailBodyHtml = (string) ob_get_clean();

require __DIR__ . '/partials/shell.php';
