<?php
$pageDescription = t('meta.privacy.description');
$brandName = (string) site_setting('company_name', config('front.brand.name', "MG Family Boats"));
$companyEmail = (string) site_setting('company_email', config('front.contact.email', 'contact@mgfamilysboats.fr'));
$companyPhone = (string) site_setting('company_phone', config('front.contact.phone', '+590 690 00 00 00'));
$privacy = (array) config('front.privacy', []);
$rightsEmail = trim((string) ($privacy['rights_contact_email'] ?? ''));
$rightsPostal = trim((string) ($privacy['rights_contact_postal'] ?? ''));
$effectiveDate = (string) ($privacy['effective_date'] ?? date('Y-m-d'));
$effectiveDateLabel = $effectiveDate;

try {
    $effectiveDateLabel = (new DateTimeImmutable($effectiveDate))->format('d/m/Y');
} catch (\Throwable $e) {
    $effectiveDateLabel = $effectiveDate;
}

if ($rightsEmail === '') {
    $rightsEmail = $companyEmail;
}

require VIEW_PATH . '/front/partials/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow"><?= e(t('privacy.hero.kicker')); ?></span>
            <h1 class="section-title"><?= e(t('privacy.hero.title')); ?></h1>
            <p class="section-copy"><?= e(t('privacy.hero.text')); ?></p>
            <p class="section-copy mb-0"><strong><?= e(t('privacy.updated')); ?></strong> <?= e($effectiveDateLabel); ?></p>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow"><?= e(t('privacy.controller.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('privacy.controller.title')); ?></h2>
                    <p class="section-copy"><?= e(t('privacy.controller.text', ['brand' => $brandName])); ?></p>
                    <dl class="legal-list">
                        <div><dt><?= e(t('privacy.contact_email')); ?></dt><dd><a href="mailto:<?= e($companyEmail); ?>"><?= e($companyEmail); ?></a></dd></div>
                        <div><dt><?= e(t('common.phone')); ?></dt><dd><?= e($companyPhone); ?></dd></div>
                    </dl>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow"><?= e(t('privacy.collected.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('privacy.collected.title')); ?></h2>
                    <ul class="legal-bullet-list">
                        <?php foreach (t_array('privacy.collected.items') as $item): ?>
                            <li><?= e((string) $item); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow"><?= e(t('privacy.purposes.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('privacy.purposes.title')); ?></h2>
                    <ul class="legal-bullet-list">
                        <?php foreach (t_array('privacy.purposes.items') as $item): ?>
                            <li><?= e((string) $item); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow"><?= e(t('privacy.legal_basis.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('privacy.legal_basis.title')); ?></h2>
                    <ul class="legal-bullet-list">
                        <?php foreach (t_array('privacy.legal_basis.items') as $item): ?>
                            <li><?= e((string) $item); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow"><?= e(t('privacy.recipients.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('privacy.recipients.title')); ?></h2>
                    <p class="section-copy"><?= e(t('privacy.recipients.text_1', ['brand' => $brandName])); ?></p>
                    <p class="section-copy mb-0"><?= e(t('privacy.recipients.text_2')); ?></p>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow"><?= e(t('privacy.retention.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('privacy.retention.title')); ?></h2>
                    <ul class="legal-bullet-list">
                        <?php foreach (t_array('privacy.retention.items') as $item): ?>
                            <li><?= e((string) $item); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow"><?= e(t('privacy.rights.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('privacy.rights.title')); ?></h2>
                    <p class="section-copy"><?= e(t('privacy.rights.text_1')); ?></p>
                    <?php $postalText = $rightsPostal !== '' ? t('privacy.rights.postal', ['postal' => $rightsPostal]) : ''; ?>
                    <p class="section-copy"><?= t('privacy.rights.text_2', ['email' => '<a href="mailto:' . e($rightsEmail) . '">' . e($rightsEmail) . '</a>', 'postal' => e($postalText)]); ?></p>
                    <p class="section-copy mb-0"><?= e(t('privacy.rights.text_3')); ?></p>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow"><?= e(t('privacy.security.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('privacy.security.title')); ?></h2>
                    <p class="section-copy"><?= e(t('privacy.security.text_1')); ?></p>
                    <p class="section-copy mb-0"><?= e(t('privacy.security.text_2')); ?></p>
                </article>
            </div>

            <div class="col-12">
                <article class="sea-card section-shell legal-card">
                    <span class="eyebrow"><?= e(t('privacy.cookies.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('privacy.cookies.title')); ?></h2>
                    <p class="section-copy"><?= e(t('privacy.cookies.text_1')); ?></p>
                    <p class="section-copy mb-0"><?= e(t('privacy.cookies.text_2')); ?></p>
                </article>
            </div>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/front/partials/footer.php'; ?>
