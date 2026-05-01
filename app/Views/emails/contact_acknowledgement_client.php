<?php
$fullName = trim((string) ($contact['full_name'] ?? ''));
$subject = trim((string) ($contact['subject'] ?? ''));
$message = trim((string) ($contact['message'] ?? ''));

$emailTitle = 'Message bien recu';
$emailHeadline = 'Votre message a bien ete recu';
$emailIntro = $fullName !== ''
    ? 'Merci ' . $fullName . ', notre equipe a bien reçu votre message.'
    : 'Notre equipe a bien reçu votre message.';

ob_start();
?>
<p style="margin:0 0 16px; line-height:1.7;">Nous reviendrons vers vous rapidement avec une réponse personnalisée.</p>

<?php if ($subject !== ''): ?>
    <div style="padding:20px; border-radius:14px; background:#f7fbfe; border:1px solid #dbeaf4;">
        <p style="margin:0 0 10px;"><strong>Sujet :</strong> <?= e($subject); ?></p>
        <p style="margin:0; line-height:1.7;"><strong>Votre message :</strong><br><?= nl2br(e($message)); ?></p>
    </div>
<?php else: ?>
    <div style="padding:20px; border-radius:14px; background:#f7fbfe; border:1px solid #dbeaf4;">
        <p style="margin:0; line-height:1.7;"><strong>Votre message :</strong><br><?= nl2br(e($message)); ?></p>
    </div>
<?php endif; ?>

<p style="margin:20px 0 0; line-height:1.7;">Si votre demande concerne une réservation, vous pouvez simplement répondre à cet email ou nous recontacter par téléphone.</p>
<?php
$emailBodyHtml = (string) ob_get_clean();

require __DIR__ . '/partials/shell.php';
