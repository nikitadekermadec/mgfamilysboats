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
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Demande de reservation recue</title>
</head>
<body style="margin:0; padding:24px; background:#f4f8fb; font-family:Arial, Helvetica, sans-serif; color:#163047;">
    <div style="max-width:640px; margin:0 auto; background:#ffffff; border-radius:16px; overflow:hidden; border:1px solid #d9e8f2;">
        <div style="padding:24px 28px; background:linear-gradient(135deg, #0d4265, #167aa9); color:#ffffff;">
            <h1 style="margin:0; font-size:24px;">Demande de reservation bien recue</h1>
            <p style="margin:12px 0 0; line-height:1.6;">Merci<?= $clientName !== '' ? ' ' . e($clientName) : ''; ?>, votre demande a bien ete enregistree.</p>
        </div>

        <div style="padding:28px;">
            <p style="margin:0 0 16px; line-height:1.7;">Notre equipe va maintenant verifier la disponibilite et revenir vers vous rapidement pour la suite.</p>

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

            <p style="margin:24px 0 0; line-height:1.7;">Vous n'avez rien d'autre a faire pour le moment. Si besoin, vous pouvez nous recontacter en rappelant votre reference.</p>
        </div>
    </div>
</body>
</html>
