<?php
$fullName = trim((string) ($contact['full_name'] ?? ''));
$subject = trim((string) ($contact['subject'] ?? ''));
$message = trim((string) ($contact['message'] ?? ''));
?>
Bonjour<?= $fullName !== '' ? ' ' . $fullName : ''; ?>,

Votre message a bien ete recu par MG FAMILY'S BOATS.

<?php if ($subject !== ''): ?>
Sujet : <?= $subject . "\n"; ?>
<?php endif; ?>

Message :
<?= $message . "\n"; ?>

Nous reviendrons vers vous rapidement avec une réponse personnalisée.
