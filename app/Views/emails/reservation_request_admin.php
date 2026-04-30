<?php
$clientName = trim((string) (($reservation['first_name'] ?? '') . ' ' . ($reservation['last_name'] ?? '')));
$boatName = (string) ($reservation['boat_name'] ?? '');
$slotDate = (string) ($reservation['slot_date'] ?? '');
$startTime = (string) ($reservation['start_time'] ?? '');
$endTime = (string) ($reservation['end_time'] ?? '');
$reference = (string) ($reservation['reference'] ?? '');
$participants = (int) ($reservation['participants_count'] ?? 0);
$email = (string) ($reservation['email'] ?? '');
$phone = (string) ($reservation['phone'] ?? '');
$country = trim((string) ($reservation['country'] ?? ''));
$specialRequests = trim((string) ($reservation['special_requests'] ?? ''));
$requestedAt = (string) ($reservation['requested_at'] ?? '');
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Nouvelle demande de reservation</title>
</head>
<body style="margin:0; padding:24px; background:#f4f8fb; font-family:Arial, Helvetica, sans-serif; color:#163047;">
    <div style="max-width:680px; margin:0 auto; background:#ffffff; border-radius:16px; overflow:hidden; border:1px solid #d9e8f2;">
        <div style="padding:24px 28px; background:linear-gradient(135deg, #0d4265, #167aa9); color:#ffffff;">
            <h1 style="margin:0; font-size:24px;">Nouvelle demande de reservation</h1>
            <p style="margin:12px 0 0; line-height:1.6;">Une reservation est maintenant en attente dans le back-office.</p>
        </div>

        <div style="padding:28px;">
            <div style="padding:20px; border-radius:14px; background:#f7fbfe; border:1px solid #dbeaf4;">
                <p style="margin:0 0 10px;"><strong>Reference :</strong> <?= e($reference); ?></p>
                <p style="margin:0 0 10px;"><strong>Date de demande :</strong> <?= e($requestedAt); ?></p>
                <p style="margin:0 0 10px;"><strong>Bateau :</strong> <?= e($boatName); ?></p>
                <p style="margin:0 0 10px;"><strong>Sortie :</strong> <?= e($slotDate); ?> de <?= e($startTime); ?> a <?= e($endTime); ?></p>
                <p style="margin:0;"><strong>Participants :</strong> <?= e((string) $participants); ?></p>
            </div>

            <div style="margin-top:20px; padding:20px; border-radius:14px; background:#ffffff; border:1px solid #dbeaf4;">
                <p style="margin:0 0 10px;"><strong>Client :</strong> <?= e($clientName); ?></p>
                <p style="margin:0 0 10px;"><strong>Email :</strong> <?= e($email); ?></p>
                <p style="margin:0 0 10px;"><strong>Telephone :</strong> <?= e($phone); ?></p>
                <?php if ($country !== ''): ?>
                    <p style="margin:0;"><strong>Pays :</strong> <?= e($country); ?></p>
                <?php endif; ?>
            </div>

            <?php if ($specialRequests !== ''): ?>
                <div style="margin-top:20px; padding:18px; border-radius:14px; background:#fff9f0; border:1px solid #f2dfb4;">
                    <p style="margin:0 0 8px;"><strong>Demandes particulieres</strong></p>
                    <p style="margin:0; line-height:1.7;"><?= nl2br(e($specialRequests)); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
