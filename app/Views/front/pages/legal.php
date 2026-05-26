<?php
$pageDescription = t('meta.legal.description');
$brandName = (string) site_setting('company_name', config('front.brand.name', "MG Family's Boats"));
$companyEmail = (string) site_setting('company_email', config('front.contact.email', 'contact@mgfamilysboats.fr'));
$companyPhone = (string) site_setting('company_phone', config('front.contact.phone', '0691 28 86 90'));
$companyWhatsapp = (string) site_setting('company_whatsapp', config('front.contact.whatsapp', $companyPhone));
$departurePort = (string) site_setting('departure_port', config('front.contact.address', 'Port de Saint-Louis, 97134 Marie-Galante — Guadeloupe — France'));
$businessHours = (string) site_setting('business_hours', t('common.business_hours_default'));
$legal = (array) config('front.legal', []);

$editor = [
    'operator_name' => (string) ($legal['operator_name'] ?? $brandName),
    'legal_form' => (string) ($legal['legal_form'] ?? ''),
    'share_capital' => (string) ($legal['share_capital'] ?? ''),
    'head_office' => (string) ($legal['head_office'] ?? ''),
    'rcs_city' => (string) ($legal['rcs_city'] ?? ''),
    'rcs_number' => (string) ($legal['rcs_number'] ?? ''),
    'siren' => (string) ($legal['siren'] ?? ''),
    'vat_number' => (string) ($legal['vat_number'] ?? ''),
    'publication_director' => (string) ($legal['publication_director'] ?? ''),
    'editorial_manager' => (string) ($legal['editorial_manager'] ?? ''),
    'host_name' => (string) ($legal['host_name'] ?? ''),
    'host_company' => (string) ($legal['host_company'] ?? ''),
    'host_address' => (string) ($legal['host_address'] ?? ''),
    'host_phone' => (string) ($legal['host_phone'] ?? ''),
];

$isFilled = static fn (string $value): bool => trim($value) !== '';

require VIEW_PATH . '/front/partials/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow"><?= e(t('legal.hero.kicker')); ?></span>
            <h1 class="section-title"><?= e(t('legal.hero.title')); ?></h1>
            <p class="section-copy"><?= e(t('legal.hero.text')); ?></p>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow"><?= e(t('legal.editor.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('legal.editor.title')); ?></h2>
                    <dl class="legal-list">
                        <div><dt><?= e(t('legal.labels.name')); ?></dt><dd><?= e($editor['operator_name']); ?></dd></div>
                        <div><dt><?= e(t('legal.labels.activity')); ?></dt><dd><?= e(t('legal.activity_value')); ?></dd></div>
                        <?php if ($isFilled($editor['legal_form'])): ?><div><dt><?= e(t('legal.labels.legal_form')); ?></dt><dd><?= e($editor['legal_form']); ?></dd></div><?php endif; ?>
                        <?php if ($isFilled($editor['share_capital'])): ?><div><dt><?= e(t('legal.labels.capital')); ?></dt><dd><?= e($editor['share_capital']); ?></dd></div><?php endif; ?>
                        <?php if ($isFilled($editor['head_office'])): ?><div><dt><?= e(t('legal.labels.address')); ?></dt><dd><?= e($editor['head_office']); ?></dd></div><?php endif; ?>
                        <?php if ($isFilled($editor['siren'])): ?><div><dt>SIREN / SIRET</dt><dd><?= e($editor['siren']); ?></dd></div><?php endif; ?>
                        <?php if ($isFilled(trim($editor['rcs_city'] . ' ' . $editor['rcs_number']))): ?><div><dt>RCS</dt><dd><?= e(trim($editor['rcs_city'] . ' ' . $editor['rcs_number'])); ?></dd></div><?php endif; ?>
                        <?php if ($isFilled($editor['vat_number'])): ?><div><dt><?= e(t('legal.labels.vat')); ?></dt><dd><?= e($editor['vat_number']); ?></dd></div><?php endif; ?>
                    </dl>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow"><?= e(t('legal.publication.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('legal.publication.title')); ?></h2>
                    <dl class="legal-list">
                        <?php if ($isFilled($editor['publication_director'])): ?><div><dt><?= e(t('legal.labels.publication_director')); ?></dt><dd><?= e($editor['publication_director']); ?></dd></div><?php endif; ?>
                        <?php if ($editor['editorial_manager'] !== ''): ?>
                            <div><dt><?= e(t('legal.labels.editorial_manager')); ?></dt><dd><?= e($editor['editorial_manager']); ?></dd></div>
                        <?php endif; ?>
                        <div><dt><?= e(t('common.email')); ?></dt><dd><a href="mailto:<?= e($companyEmail); ?>"><?= e($companyEmail); ?></a></dd></div>
                        <div><dt><?= e(t('common.phone')); ?></dt><dd><?= e($companyPhone); ?></dd></div>
                        <div><dt><?= e(t('common.whatsapp')); ?></dt><dd><?= e($companyWhatsapp); ?></dd></div>
                        <div><dt><?= e(t('legal.labels.address')); ?></dt><dd><?= e($departurePort); ?></dd></div>
                        <div><dt><?= e(t('common.hours')); ?></dt><dd><?= e($businessHours); ?></dd></div>
                    </dl>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow"><?= e(t('legal.host.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('legal.host.title')); ?></h2>
                    <dl class="legal-list">
                        <?php if ($isFilled($editor['host_name'])): ?><div><dt><?= e(t('legal.labels.host_name')); ?></dt><dd><?= e($editor['host_name']); ?></dd></div><?php endif; ?>
                        <?php if ($isFilled($editor['host_company'])): ?><div><dt><?= e(t('legal.labels.host_company')); ?></dt><dd><?= e($editor['host_company']); ?></dd></div><?php endif; ?>
                        <?php if ($isFilled($editor['host_address'])): ?><div><dt><?= e(t('legal.labels.address')); ?></dt><dd><?= e($editor['host_address']); ?></dd></div><?php endif; ?>
                        <?php if ($isFilled($editor['host_phone'])): ?><div><dt><?= e(t('common.phone')); ?></dt><dd><?= e($editor['host_phone']); ?></dd></div><?php endif; ?>
                    </dl>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow"><?= e(t('legal.activity.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('legal.activity.title')); ?></h2>
                    <p class="section-copy"><?= e(t('legal.activity.text_1', ['brand' => $brandName])); ?></p>
                    <p class="section-copy mb-0"><?= e(t('legal.activity.text_2')); ?></p>
                </article>
            </div>

            <div class="col-12">
                <article class="sea-card section-shell legal-card">
                    <span class="eyebrow"><?= e(t('legal.booking.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('legal.booking.title')); ?></h2>
                    <p class="section-copy"><?= e(t('legal.booking.text_1')); ?></p>
                    <p class="section-copy"><?= e(t('legal.booking.text_2')); ?></p>
                    <p class="section-copy mb-0"><?= e(t('legal.booking.text_3', ['brand' => $brandName])); ?></p>
                </article>
            </div>

            <div class="col-12">
                <article class="sea-card section-shell legal-card">
                    <span class="eyebrow"><?= e(t('legal.liability.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('legal.liability.title')); ?></h2>
                    <p class="section-copy"><?= e(t('legal.liability.text_1', ['brand' => $brandName])); ?></p>
                    <p class="section-copy mb-0"><?= e(t('legal.liability.text_2')); ?></p>
                </article>
            </div>

            <div class="col-12">
                <article class="sea-card section-shell legal-card">
                    <span class="eyebrow"><?= e(t('legal.ip.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('legal.ip.title')); ?></h2>
                    <p class="section-copy"><?= e(t('legal.ip.text_1')); ?></p>
                    <p class="section-copy mb-0"><?= e(t('legal.ip.text_2')); ?></p>
                </article>
            </div>

            <div class="col-12">
                <article class="sea-card section-shell legal-card">
                    <span class="eyebrow"><?= e(t('legal.data.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('legal.data.title')); ?></h2>
                    <p class="section-copy"><?= e(t('legal.data.text_1', ['brand' => $brandName])); ?></p>
                    <p class="section-copy"><?= e(t('legal.data.text_2')); ?></p>
                    <p class="section-copy mb-0"><?= t('legal.data.text_3', ['email' => '<a href="mailto:' . e($companyEmail) . '">' . e($companyEmail) . '</a>']); ?></p>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow"><?= e(t('legal.cookies.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('legal.cookies.title')); ?></h2>
                    <p class="section-copy mb-0"><?= e(t('legal.cookies.text')); ?></p>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow"><?= e(t('legal.law.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('legal.law.title')); ?></h2>
                    <p class="section-copy mb-0"><?= e(t('legal.law.text')); ?></p>
                </article>
            </div>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/front/partials/footer.php'; ?>
