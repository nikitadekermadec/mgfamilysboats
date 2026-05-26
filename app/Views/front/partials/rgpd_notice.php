<?php
$context = (string) ($context ?? 'contact');
$consentField = (string) ($consentField ?? 'privacy_consent');
$isChecked = (bool) ($isChecked ?? false);
$title = $context === 'reservation'
    ? t('rgpd.reservation.title')
    : t('rgpd.contact.title');
$purpose = $context === 'reservation'
    ? t('rgpd.reservation.purpose')
    : t('rgpd.contact.purpose');
$privacyLink = '<a href="' . e(localized_path('/privacy')) . '">' . e(t('rgpd.privacy_link')) . '</a>';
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
        <?php foreach (t_array('rgpd.items') as $item): ?>
            <li><?= e((string) $item); ?></li>
        <?php endforeach; ?>
        <li><?= t('rgpd.detail', ['link' => $privacyLink]); ?></li>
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
        <span><?= e(t('rgpd.consent')); ?></span>
    </label>
</div>
