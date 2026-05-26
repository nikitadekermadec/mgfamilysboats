<?php
$pageDescription = t('meta.contact.description');
$companyEmail = (string) site_setting('company_email', config('front.contact.email', 'contact@mgfamilysboats.fr'));
$companyPhone = (string) site_setting('company_phone', config('front.contact.phone', '+590 690 00 00 00'));
$companyWhatsapp = (string) site_setting('company_whatsapp', config('front.contact.whatsapp', $companyPhone));
$departurePort = (string) site_setting('departure_port', config('front.contact.address', 'Port de Saint-Louis, Marie-Galante'));
$businessHours = (string) site_setting('business_hours', t('common.business_hours_default'));
$instagramUrl = trim((string) site_setting('instagram_url', config('front.social.instagram_url', '')));
$phoneHref = preg_replace('/[^+\d]/', '', $companyPhone) ?: $companyPhone;
$whatsappHref = preg_replace('/[^\d]/', '', $companyWhatsapp) ?: $companyWhatsapp;
require VIEW_PATH . '/front/partials/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="row g-5 align-items-end">
            <div class="col-lg-5">
                <span class="eyebrow"><?= e(t('contact.hero.kicker')); ?></span>
                <h1 class="section-title"><?= e(t('contact.hero.title')); ?></h1>
                <p class="hero-subtitle"><?= e(t('contact.hero.subtitle')); ?></p>
                <p class="section-copy"><?= e(t('contact.hero.text')); ?></p>
            </div>

            <div class="col-lg-7">
                <div class="media-frame page-hero-media">
                    <img src="<?= e(asset((string) config('front.images.contact_hero', 'images/site/pontoon-beach.jpg'))); ?>" alt="<?= e(t('contact.hero.title')); ?>">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-5">
                <div class="sea-card section-shell h-100">
                    <span class="eyebrow"><?= e(t('contact.team.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('contact.team.title')); ?></h2>
                    <p class="section-copy"><?= e(t('contact.team.text')); ?></p>

                    <div class="contact-list">
                        <div class="contact-tile">
                            <span class="icon-bubble icon-bubble-sm"><i class="bi bi-envelope"></i></span>
                            <div>
                                <strong><?= e(t('common.email')); ?></strong>
                                <a href="mailto:<?= e($companyEmail); ?>"><?= e($companyEmail); ?></a>
                            </div>
                        </div>

                        <div class="contact-tile">
                            <span class="icon-bubble icon-bubble-sm"><i class="bi bi-telephone"></i></span>
                            <div>
                                <strong><?= e(t('common.phone')); ?></strong>
                                <a href="tel:<?= e($phoneHref); ?>"><?= e($companyPhone); ?></a>
                            </div>
                        </div>

                        <div class="contact-tile">
                            <span class="icon-bubble icon-bubble-sm"><i class="bi bi-chat-dots"></i></span>
                            <div>
                                <strong><?= e(t('common.whatsapp')); ?></strong>
                                <a href="https://wa.me/<?= e($whatsappHref); ?>" target="_blank" rel="noreferrer"><?= e($companyWhatsapp); ?></a>
                            </div>
                        </div>

                        <div class="contact-tile">
                            <span class="icon-bubble icon-bubble-sm"><i class="bi bi-geo-alt"></i></span>
                            <div>
                                <strong><?= e(t('common.departure')); ?></strong>
                                <span class="contact-detail"><?= e($departurePort); ?></span>
                            </div>
                        </div>

                        <div class="contact-tile">
                            <span class="icon-bubble icon-bubble-sm"><i class="bi bi-clock"></i></span>
                            <div>
                                <strong><?= e(t('common.hours')); ?></strong>
                                <span class="contact-detail"><?= e($businessHours); ?></span>
                            </div>
                        </div>

                        <?php if ($instagramUrl !== ''): ?>
                            <div class="contact-tile">
                                <span class="icon-bubble icon-bubble-sm"><i class="bi bi-instagram"></i></span>
                                <div>
                                    <strong><?= e(t('common.instagram')); ?></strong>
                                    <a href="<?= e($instagramUrl); ?>" target="_blank" rel="noopener noreferrer"><?= e(t('contact.instagram')); ?></a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="sea-card section-shell">
                    <span class="eyebrow"><?= e(t('contact.message.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('contact.message.title')); ?></h2>

                    <form method="post" action="<?= e(localized_path('/contact')); ?>" class="row g-3 mt-1">
                        <?= csrf_field(); ?>
                        <?= language_field(); ?>

                        <div class="col-md-6">
                            <label class="field-label" for="full_name"><?= e(t('contact.form.full_name')); ?></label>
                            <input type="text" id="full_name" name="full_name" maxlength="150" value="<?= e((string) old('full_name', '')); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="field-label" for="email"><?= e(t('contact.form.email')); ?></label>
                            <input type="email" id="email" name="email" maxlength="190" value="<?= e((string) old('email', '')); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="field-label" for="phone"><?= e(t('contact.form.phone')); ?></label>
                            <input type="text" id="phone" name="phone" maxlength="30" value="<?= e((string) old('phone', '')); ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="field-label" for="subject"><?= e(t('contact.form.subject')); ?></label>
                            <input type="text" id="subject" name="subject" maxlength="190" value="<?= e((string) old('subject', '')); ?>">
                        </div>

                        <div class="col-12">
                            <label class="field-label" for="message"><?= e(t('contact.form.message')); ?></label>
                            <textarea id="message" name="message" rows="6" maxlength="3000" required><?= e((string) old('message', '')); ?></textarea>
                        </div>

                        <div class="col-12">
                            <?php
                            $context = 'contact';
                            $consentField = 'privacy_consent';
                            $isChecked = old('privacy_consent', '') === '1';
                            require VIEW_PATH . '/front/partials/rgpd_notice.php';
                            ?>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-dark btn-lg rounded-pill px-4"><?= e(t('contact.form.submit')); ?></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/front/partials/footer.php'; ?>
