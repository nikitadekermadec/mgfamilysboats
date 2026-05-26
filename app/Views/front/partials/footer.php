<?php
$brandName = (string) site_setting('company_name', config('front.brand.name', "MG Family Boats"));
$brandLogo = asset('images/brand/mg-family-boats-logo.png');
$companyEmail = (string) site_setting('company_email', config('front.contact.email', 'contact@mgfamilysboats.fr'));
$companyPhone = (string) site_setting('company_phone', config('front.contact.phone', '+590 690 00 00 00'));
$companyWhatsapp = (string) site_setting('company_whatsapp', config('front.contact.whatsapp', $companyPhone));
$departurePort = (string) site_setting('departure_port', config('front.contact.address', 'Port de Saint-Louis, Marie-Galante'));
$businessHours = (string) site_setting('business_hours', t('common.business_hours_default'));
$instagramUrl = trim((string) site_setting('instagram_url', config('front.social.instagram_url', '')));
$phoneHref = preg_replace('/[^+\d]/', '', $companyPhone) ?: $companyPhone;
$whatsappHref = preg_replace('/[^\d]/', '', $companyWhatsapp) ?: $companyWhatsapp;
$appJsPath = public_path('assets/js/app.js');
$appJsVersion = is_file($appJsPath) ? (string) filemtime($appJsPath) : (string) time();
$frontPremiumJsPath = public_path('assets/js/front-premium.js');
$frontPremiumJsVersion = is_file($frontPremiumJsPath) ? (string) filemtime($frontPremiumJsPath) : (string) time();
$hasMarineAmbient = (bool) ($marineAmbient ?? false);
$marineAmbientJsPath = public_path('assets/js/marine-ambient.js');
$marineAmbientJsVersion = is_file($marineAmbientJsPath) ? (string) filemtime($marineAmbientJsPath) : (string) time();
?>
</main>

<footer id="contact" class="site-footer premium-footer">
    <div class="container">
        <div class="footer-cta sea-card premium-footer-cta" data-reveal>
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="eyebrow"><?= e(t('footer.cta.kicker')); ?></span>
                    <h2 class="section-title mb-3"><?= e(t('footer.cta.title')); ?></h2>
                    <p class="section-copy mb-4"><?= e(t('footer.cta.text')); ?></p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="<?= e(localized_path('/reservation')); ?>" class="btn btn-dark btn-lg rounded-pill px-4"><?= e(t('common.book_now')); ?></a>
                        <?php if ($whatsappHref !== ''): ?>
                            <a href="https://wa.me/<?= e($whatsappHref); ?>" class="btn btn-outline-dark btn-lg rounded-pill px-4" target="_blank" rel="noopener noreferrer"><?= e(t('common.whatsapp')); ?></a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="footer-cta-media">
                        <img src="<?= e(asset((string) config('front.images.footer_card', 'images/site/mangrove-shore.jpeg'))); ?>" alt="<?= e(t('home.reassurance.title')); ?>">
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 footer-grid premium-footer-grid">
            <div class="col-lg-5">
                <a class="site-brand site-brand-footer" href="<?= e(localized_path('/')); ?>" aria-label="<?= e($brandName); ?>">
                    <img class="site-brand-logo" src="<?= e($brandLogo); ?>" alt="<?= e($brandName); ?>">
                </a>
                <p class="footer-copy"><?= e(t('footer.copy')); ?></p>
                <p class="footer-copy footer-offer-copy"><?= e(t('footer.offer')); ?></p>
                <?php if ($instagramUrl !== ''): ?>
                    <a class="footer-social-link" href="<?= e($instagramUrl); ?>" target="_blank" rel="noopener noreferrer">
                        <i class="bi bi-instagram"></i>
                        <?= e(t('footer.instagram')); ?>
                    </a>
                <?php endif; ?>
            </div>

            <div class="col-6 col-lg-2">
                <h3 class="footer-heading"><?= e(t('footer.services')); ?></h3>
                <ul class="footer-links">
                    <li><a href="<?= e(localized_path('/boats')); ?>"><?= e(t('footer.boats')); ?></a></li>
                    <li><a href="<?= e(localized_path('/reservation')); ?>"><?= e(t('common.book')); ?></a></li>
                    <li><a href="<?= e(localized_path('/about')); ?>"><?= e(t('footer.about')); ?></a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-2">
                <h3 class="footer-heading"><?= e(t('footer.contact')); ?></h3>
                <ul class="footer-links">
                    <li><a href="mailto:<?= e($companyEmail); ?>"><?= e($companyEmail); ?></a></li>
                    <li><a href="tel:<?= e($phoneHref); ?>"><?= e($companyPhone); ?></a></li>
                    <li><a href="https://wa.me/<?= e($whatsappHref); ?>" target="_blank" rel="noreferrer"><?= e(t('common.whatsapp')); ?></a></li>
                    <?php if ($instagramUrl !== ''): ?>
                        <li><a href="<?= e($instagramUrl); ?>" target="_blank" rel="noopener noreferrer"><?= e(t('common.instagram')); ?></a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="col-12 col-lg-3">
                <h3 class="footer-heading"><?= e(t('footer.info')); ?></h3>
                <ul class="footer-links footer-links-wide">
                    <li><?= e($departurePort); ?></li>
                    <li><?= e($businessHours); ?></li>
                    <li><a href="<?= e(localized_path('/legal')); ?>"><?= e(t('footer.legal')); ?></a></li>
                    <li><a href="<?= e(localized_path('/privacy')); ?>"><?= e(t('footer.privacy')); ?></a></li>
                </ul>
            </div>
        </div>

        <div class="site-footer-bottom">
            <span>&copy; <span data-current-year><?= e((string) date('Y')); ?></span> <?= e($brandName); ?></span>
            <span><?= e(t('footer.location')); ?></span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
window.MG_FRONT_I18N = <?= json_encode([
    'locale' => (string) (locale_info()['intl'] ?? 'fr-FR'),
    'translations' => t_array('js'),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
</script>
<script src="<?= e(asset('js/app.js') . '?v=' . $appJsVersion); ?>"></script>
<script src="<?= e(asset('js/front-premium.js') . '?v=' . $frontPremiumJsVersion); ?>" defer></script>
<?php if ($hasMarineAmbient): ?>
    <script src="<?= e(asset('js/marine-ambient.js') . '?v=' . $marineAmbientJsVersion); ?>" defer></script>
<?php endif; ?>
<div class="mobile-sticky-cta" aria-label="Actions rapides">
    <a href="<?= e(localized_path('/reservation')); ?>" class="mobile-sticky-cta__primary"><?= e(t('common.book')); ?></a>
    <?php if ($whatsappHref !== ''): ?>
        <a href="https://wa.me/<?= e($whatsappHref); ?>" class="mobile-sticky-cta__secondary" target="_blank" rel="noopener noreferrer">
            <i class="bi bi-whatsapp"></i>
            <?= e(t('common.whatsapp')); ?>
        </a>
    <?php endif; ?>
</div>
</body>
</html>
