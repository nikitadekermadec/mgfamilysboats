<?php
$pageDescription = t('meta.home.description');
$pageTitle = t('meta.home.title');
$boats = is_array($boats ?? null) ? $boats : [];
$fullCrewPrice = (int) config('front.offer.full_crew_price', 300);
$maxCapacity = (int) config('front.offer.max_capacity', 9);
$perPersonPrice = $maxCapacity > 0 ? (int) ceil($fullCrewPrice / $maxCapacity) : 35;
$fullDayHours = (string) config('front.offer.full_day_hours', '09h30 - 16h00');
$companyPhone = (string) site_setting('company_phone', config('front.contact.phone', '+590 690 00 00 00'));
$companyWhatsapp = (string) site_setting('company_whatsapp', config('front.contact.whatsapp', $companyPhone));
$whatsappHref = preg_replace('/[^\d]/', '', $companyWhatsapp) ?: $companyWhatsapp;
$marineAmbient = true;

$includedItems = t_array('home.included.items');
$homeSteps = t_array('home.steps.items');
$weekdays = t_array('home.weekdays', ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim']);

require VIEW_PATH . '/front/partials/header.php';
?>

<section class="premium-hero marine-hero" data-marine-ambient>
    <img class="premium-hero__image" src="<?= e(asset((string) config('front.images.home_hero', 'images/site/saint-louis-bay.webp'))); ?>" alt="<?= e(t('meta.home.title')); ?>" fetchpriority="high">
    <div class="premium-hero__overlay" aria-hidden="true"></div>
    <div class="marine-ambient marine-ambient-static" aria-hidden="true">
        <span class="marine-fish fish-1"><svg viewBox="0 0 88 36" focusable="false"><path d="M52.7 18.1c-8.9 8.5-22.4 10.7-34.6 5.5C11 20.6 4.9 18 1.7 18c3.2 0 9.3-2.6 16.4-5.6 12.2-5.1 25.7-2.9 34.6 5.7Zm0 0c9.3-7.4 21.2-9.2 33.1-1.5-11.9 8-23.8 6.2-33.1 1.5Zm-26.6-4.7a2.7 2.7 0 1 0 0 5.4 2.7 2.7 0 0 0 0-5.4Z"/></svg></span>
        <span class="turtle-1"><svg viewBox="0 0 110 70" focusable="false"><path d="M54.6 11.3c18.8 0 32.6 10.2 32.6 24.3S73.4 59.8 54.6 59.8 22 49.6 22 35.6s13.8-24.3 32.6-24.3Zm35.7 13.3c8.7-5 15.7-3.5 18.7 2.3-5.2 2.8-11.3 2.2-17.9-1.7l-.8-.6ZM18.7 24.5c-7.5 4.6-13.8 4-18.1-.1 4.8-5.1 11.2-5.5 18.1.1Zm12.4 32.2c-6.1 5-11.4 6-15.8 3.1 2.4-5.6 7.4-7.8 15.8-3.1Zm46.8 0c8.4-4.7 13.4-2.5 15.8 3.1-4.4 2.9-9.8 1.9-15.8-3.1Z"/></svg></span>
        <span class="bubble bubble-1"></span>
        <span class="bubble bubble-2"></span>
        <span class="bubble bubble-3"></span>
    </div>

    <div class="container premium-hero__content">
        <div class="premium-hero__copy" data-reveal>
            <span class="premium-kicker"><?= e(t('home.hero.kicker')); ?></span>
            <h1 class="premium-hero__title">
                <span><?= e(t('home.hero.title_top')); ?></span>
                <?= t('home.hero.title_main'); ?>
            </h1>
            <p class="premium-hero__lead"><?= e(t('home.hero.lead')); ?></p>

            <div class="premium-hero__actions">
                <a href="<?= e(localized_path('/reservation')); ?>" class="premium-btn premium-btn--gold"><?= e(t('common.book_now')); ?> <i class="bi bi-arrow-right"></i></a>
                <?php if ($whatsappHref !== ''): ?>
                    <a href="https://wa.me/<?= e($whatsappHref); ?>" class="premium-btn premium-btn--ghost" target="_blank" rel="noopener noreferrer"><i class="bi bi-whatsapp"></i> <?= e(t('common.book_whatsapp')); ?></a>
                <?php endif; ?>
            </div>

            <div class="premium-hero__chips" aria-label="<?= e(t('common.key_arguments')); ?>">
                <span><?= e(t('common.no_license')); ?></span>
                <span><?= e(t('common.up_to_people', ['count' => (string) $maxCapacity])); ?></span>
                <span><?= e(t('common.safety_briefing')); ?></span>
                <span><?= e(t('common.equipment_included')); ?></span>
            </div>
        </div>

        <aside class="premium-price-card" data-reveal>
            <span><?= e(t('home.hero.price_label')); ?></span>
            <strong><?= e((string) $fullCrewPrice); ?> €</strong>
            <small><?= e(t('home.hero.price_note')); ?></small>
            <p><?= e(t('home.hero.price_per_person', ['price' => (string) $perPersonPrice, 'capacity' => (string) $maxCapacity])); ?></p>
        </aside>
    </div>
</section>

<section class="premium-trust">
    <div class="container">
        <div class="premium-trust__card" data-reveal>
            <article>
                <i class="bi bi-person-check"></i>
                <strong><?= e(t('common.no_license')); ?></strong>
                <span><?= e(t('home.trust.no_license.text')); ?></span>
            </article>
            <article>
                <i class="bi bi-people"></i>
                <strong><?= e(t('common.up_to_people', ['count' => (string) $maxCapacity])); ?></strong>
                <span><?= e(t('home.trust.capacity.text')); ?></span>
            </article>
            <article>
                <i class="bi bi-shield-check"></i>
                <strong><?= e(t('common.safety_briefing')); ?></strong>
                <span><?= e(t('home.trust.safety.text')); ?></span>
            </article>
            <article>
                <i class="bi bi-geo-alt"></i>
                <strong><?= e(t('home.trust.departure.title')); ?></strong>
                <span><?= e(t('home.trust.departure.text')); ?></span>
            </article>
        </div>
    </div>
</section>

<section id="included" class="premium-section premium-section--navy">
    <div class="container">
        <div class="premium-included-banner" data-reveal>
            <div>
                <span class="premium-kicker"><?= e(t('home.included.kicker')); ?></span>
                <h2><?= e(t('home.included.title')); ?></h2>
            </div>
            <strong><?= e($fullDayHours); ?></strong>
        </div>

        <div class="premium-included-grid">
            <?php foreach ($includedItems as $item): ?>
                <article class="premium-included-card" data-reveal>
                    <i class="<?= e((string) $item['icon']); ?>"></i>
                    <h3><?= e((string) $item['title']); ?></h3>
                    <p><?= e((string) $item['text']); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="availability" class="premium-section premium-section--sand">
    <div class="container">
        <div class="premium-section-heading premium-section-heading--split" data-reveal>
            <div>
                <span class="premium-kicker"><?= e(t('home.availability.kicker')); ?></span>
                <h2><?= e(t('home.availability.title')); ?></h2>
            </div>
            <p><?= e(t('home.availability.text')); ?></p>
        </div>

        <?php if ($boats === []): ?>
            <div class="premium-empty-state" data-reveal>
                <i class="bi bi-calendar2-plus"></i>
                <h3><?= e(t('home.availability.empty_title')); ?></h3>
                <p><?= e(t('home.availability.empty_text')); ?></p>
                <?php if ($whatsappHref !== ''): ?>
                    <a href="https://wa.me/<?= e($whatsappHref); ?>" class="premium-btn premium-btn--navy" target="_blank" rel="noopener noreferrer"><?= e(t('common.contact_whatsapp')); ?></a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div
                class="premium-home-calendar sea-card"
                data-home-availability-calendar
                data-endpoint="/reservation/availability-dates"
                data-reservation-url="<?= e(localized_path('/reservation')); ?>"
                data-month-start="<?= e(date('Y-m-01')); ?>"
                data-locale="<?= e((string) (locale_info()['intl'] ?? 'fr-FR')); ?>"
                data-reveal
            >
                <div class="reservation-calendar__toolbar">
                    <button type="button" class="reservation-calendar__nav" data-home-calendar-prev aria-label="<?= e(t('common.previous_month')); ?>">‹</button>
                    <div>
                        <p class="reservation-calendar__label"><?= e(t('home.calendar.label')); ?></p>
                        <h3 class="reservation-calendar__month" data-home-calendar-month></h3>
                    </div>
                    <button type="button" class="reservation-calendar__nav" data-home-calendar-next aria-label="<?= e(t('common.next_month')); ?>">›</button>
                </div>

                <div class="reservation-picker__legend premium-home-calendar__legend" aria-label="<?= e(t('common.calendar_legend')); ?>">
                    <span class="reservation-legend-pill is-available"><?= e(t('home.legend.available')); ?></span>
                    <span class="reservation-legend-pill is-unavailable"><?= e(t('home.legend.unavailable')); ?></span>
                    <span class="reservation-legend-pill is-past"><?= e(t('home.legend.past')); ?></span>
                </div>

                <div class="reservation-calendar__weekdays" aria-hidden="true">
                    <?php foreach ($weekdays as $weekday): ?>
                        <span><?= e((string) $weekday); ?></span>
                    <?php endforeach; ?>
                </div>

                <div class="reservation-calendar__grid" data-home-calendar-grid></div>
                <p class="premium-home-calendar__message" data-home-calendar-message></p>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="premium-section premium-section--light">
    <div class="container">
        <div class="premium-section-heading text-center" data-reveal>
            <span class="premium-kicker"><?= e(t('home.steps.kicker')); ?></span>
            <h2><?= e(t('home.steps.title')); ?></h2>
            <p><?= e(t('home.steps.text')); ?></p>
        </div>

        <div class="premium-steps">
            <?php foreach ($homeSteps as $index => $step): ?>
                <article data-reveal><span><?= e(sprintf('%02d', $index + 1)); ?></span><h3><?= e((string) $step['title']); ?></h3><p><?= e((string) $step['text']); ?></p></article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="premium-section premium-section--reassurance">
    <div class="container">
        <div class="premium-reassurance" data-reveal>
            <div>
                <span class="premium-kicker"><?= e(t('home.reassurance.kicker')); ?></span>
                <h2><?= e(t('home.reassurance.title')); ?></h2>
                <p><?= e(t('home.reassurance.text')); ?></p>
            </div>
            <img src="<?= e(asset((string) config('front.images.footer_card', 'images/site/mangrove-shore.jpeg'))); ?>" alt="<?= e(t('home.reassurance.title')); ?>" loading="lazy">
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/front/partials/footer.php'; ?>
