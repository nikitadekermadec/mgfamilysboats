<?php
$fullName = trim((string) ($contact['full_name'] ?? ''));
$subject = trim((string) ($contact['subject'] ?? ''));
$message = trim((string) ($contact['message'] ?? ''));
$email = trim((string) ($contact['email'] ?? ''));
$phone = trim((string) ($contact['phone'] ?? ''));

$emailTitle = 'Nouveau message de contact';
$emailHeadline = 'Nouveau message de contact';
$emailIntro = 'Un nouveau message est arrivé depuis le formulaire de contact.';

ob_start();
?>
<div style="padding:20px; border-radius:14px; background:#f7fbfe; border:1px solid #dbeaf4;">
    <p style="margin:0 0 10px;"><strong>Nom :</strong> <?= e($fullName); ?></p>
    <p style="margin:0 0 10px;"><strong>Email :</strong> <?= e($email); ?></p>
    <?php if ($phone !== ''): ?>
        <p style="margin:0 0 10px;"><strong>Téléphone :</strong> <?= e($phone); ?></p>
    <?php endif; ?>
    <?php if ($subject !== ''): ?>
        <p style="margin:0;"><strong>Sujet :</strong> <?= e($subject); ?></p>
    <?php endif; ?>
</div>

<div style="margin-top:20px; padding:18px; border-radius:14px; background:#fff9f0; border:1px solid #f2dfb4;">
    <p style="margin:0 0 8px;"><strong>Message</strong></p>
    <p style="margin:0; line-height:1.7;"><?= nl2br(e($message)); ?></p>
</div>
<?php
$emailBodyHtml = (string) ob_get_clean();

require __DIR__ . '/partials/shell.php';
