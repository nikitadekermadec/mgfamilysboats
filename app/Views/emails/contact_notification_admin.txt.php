<?php
$fullName = trim((string) ($contact['full_name'] ?? ''));
$subject = trim((string) ($contact['subject'] ?? ''));
$message = trim((string) ($contact['message'] ?? ''));
$email = trim((string) ($contact['email'] ?? ''));
$phone = trim((string) ($contact['phone'] ?? ''));
?>
Nouveau message de contact

Nom : <?= $fullName . "\n"; ?>
Email : <?= $email . "\n"; ?>
<?php if ($phone !== ''): ?>
Téléphone : <?= $phone . "\n"; ?>
<?php endif; ?>
<?php if ($subject !== ''): ?>
Sujet : <?= $subject . "\n"; ?>
<?php endif; ?>

Message :
<?= $message . "\n"; ?>
