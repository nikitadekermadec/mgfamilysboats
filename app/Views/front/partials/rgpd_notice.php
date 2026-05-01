<?php
$context = (string) ($context ?? 'contact');
$consentField = (string) ($consentField ?? 'privacy_consent');
$isChecked = (bool) ($isChecked ?? false);
$title = $context === 'reservation'
    ? 'Protection de vos données pour la réservation'
    : 'Protection de vos données pour votre message';
$purpose = $context === 'reservation'
    ? 'Vos informations sont utilisées uniquement pour traiter votre demande de réservation, vous recontacter, préparer la sortie et assurer le suivi administratif associé.'
    : 'Vos informations sont utilisées uniquement pour traiter votre demande de contact et vous répondre dans de bonnes conditions.';
?>
<div class="rgpd-card">
    <div class="rgpd-card__header">
        <span class="icon-bubble icon-bubble-sm"><i class="bi bi-shield-check"></i></span>
        <div>
            <strong><?= e($title); ?></strong>
            <p><?= e($purpose); ?></p>
        </div>
    </div>

    <ul class="rgpd-list">
        <li>Base légale : votre demande explicite via ce formulaire.</li>
        <li>Destinataire : l’équipe MG Family Boats en charge des demandes clients.</li>
        <li>Droits : accès, rectification et suppression sur simple demande.</li>
        <li>Détail : consultez notre <a href="/privacy">politique de confidentialité</a>.</li>
    </ul>

    <label class="rgpd-consent" for="<?= e($consentField); ?>">
        <input
            type="checkbox"
            id="<?= e($consentField); ?>"
            name="<?= e($consentField); ?>"
            value="1"
            <?= $isChecked ? 'checked' : ''; ?>
            required
        >
        <span>J’ai lu les informations sur le traitement de mes données et j’accepte leur utilisation pour le traitement de ma demande.</span>
    </label>
</div>
