<?php
$localizedBoatShortDescription = localized_boat_field($boat, 'short_description');
$localizedBoatDescription = localized_boat_field($boat, 'description');
$pageDescription = (string) ($localizedBoatShortDescription ?: t('boats.detail.fallback_description'));
$cover = boat_media($boat);
$fallbacks = (array) config('front.boat_fallbacks', []);
$gallery = [];

if (!empty($boat['images']) && is_array($boat['images'])) {
    foreach ($boat['images'] as $image) {
        if (!empty($image['file_path'])) {
            $path = (string) $image['file_path'];
            $gallery[] = [
                'src' => str_starts_with($path, 'http') ? $path : url(ltrim($path, '/')),
                'alt' => (string) ($image['alt_text'] ?? $boat['name']),
            ];
        }
    }
}

if ($gallery === []) {
    $gallery[] = $cover;
    foreach ($fallbacks as $fallback) {
        $gallery[] = [
            'src' => asset((string) ($fallback['path'] ?? 'images/site/pontoon-beach.jpg')),
            'alt' => (string) ($fallback['alt'] ?? $boat['name']),
        ];
    }
}

$formatPrice = static function (mixed $value): string {
    if (!is_numeric($value)) {
        return t('common.on_request');
    }

    $formatted = number_format((float) $value, 2, ',', ' ');
    $formatted = rtrim(rtrim($formatted, '0'), ',');

    return $formatted . ' €';
};

$fullDayHours = (string) config('front.offer.full_day_hours', '09h30 - 16h00');
$permitLabel = t('common.no_license');
$calendarMonthStart = date('Y-m-01');
$weekdays = t_array('home.weekdays', ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim']);

require VIEW_PATH . '/front/partials/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="media-frame detail-main-media">
                    <img src="<?= e((string) $cover['src']); ?>" alt="<?= e((string) $cover['alt']); ?>">
                </div>
            </div>

            <div class="col-lg-6">
                <span class="eyebrow"><?= e(t('boats.detail.kicker')); ?></span>
                <h1 class="section-title"><?= e((string) $boat['name']); ?></h1>
                <p class="hero-subtitle"><?= e((string) ($localizedBoatShortDescription ?: t('boats.detail.fallback_subtitle'))); ?></p>
                <p class="section-copy"><?= e((string) ($localizedBoatDescription ?: t('boats.detail.fallback_description'))); ?></p>

                <div class="boat-meta boat-meta-large">
                    <span class="meta-pill"><i class="bi bi-people"></i><?= e((string) $boat['capacity']); ?> <?= e(((int) $boat['capacity'] > 1) ? t('common.persons') : t('common.person')); ?></span>
                    <span class="meta-pill"><i class="bi bi-clock"></i><?= e(t('common.full_day')); ?></span>
                    <span class="meta-pill"><i class="bi bi-shield-check"></i><?= e($permitLabel); ?></span>
                </div>

                <div class="price-grid">
                    <div class="value-card">
                        <small><?= e(t('common.price_day')); ?></small>
                        <strong><?= e($formatPrice($boat['price_full_day'] ?? null)); ?></strong>
                    </div>
                    <div class="value-card">
                        <small><?= e(t('common.hours')); ?></small>
                        <strong><?= e($fullDayHours); ?></strong>
                    </div>
                    <div class="value-card">
                        <small><?= e(t('common.departure')); ?></small>
                        <strong><?= e((string) site_setting('departure_port', config('front.contact.address', 'Port de Saint-Louis, Marie-Galante'))); ?></strong>
                    </div>
                </div>

                <div class="hero-actions">
                    <a href="<?= e(localized_path('/reservation', ['boat_id' => (string) $boat['id']])); ?>" class="btn btn-dark btn-lg rounded-pill px-4"><?= e(t('boats.detail.book')); ?></a>
                    <a href="<?= e(localized_path('/contact')); ?>" class="btn btn-outline-dark btn-lg rounded-pill px-4"><?= e(t('common.ask_question')); ?></a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <div class="sea-card section-shell">
            <div class="section-heading section-heading-inline">
                <div>
                    <span class="eyebrow"><?= e(t('home.availability.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('boats.detail.availability_title')); ?></h2>
                </div>
                <p class="section-copy"><?= e(t('boats.detail.availability_text')); ?></p>
            </div>

            <div
                class="reservation-calendar"
                data-boat-availability-calendar
                data-boat-id="<?= e((string) $boat['id']); ?>"
                data-endpoint="/reservation/availabilities"
                data-reservation-url="<?= e(localized_path('/reservation')); ?>"
                data-month-start="<?= e($calendarMonthStart); ?>"
                data-locale="<?= e((string) (locale_info()['intl'] ?? 'fr-FR')); ?>"
            >
                <div class="reservation-calendar__shell section-shell">
                    <div class="reservation-calendar__toolbar">
                        <button type="button" class="reservation-calendar__nav" data-boat-calendar-prev aria-label="<?= e(t('common.previous_month')); ?>">‹</button>
                        <div>
                            <p class="reservation-calendar__label"><?= e(t('boats.detail.calendar_label', ['hours' => $fullDayHours])); ?></p>
                            <h3 class="reservation-calendar__month" data-boat-calendar-month></h3>
                        </div>
                        <button type="button" class="reservation-calendar__nav" data-boat-calendar-next aria-label="<?= e(t('common.next_month')); ?>">›</button>
                    </div>

                    <div class="reservation-calendar__weekdays" aria-hidden="true">
                        <?php foreach ($weekdays as $weekday): ?>
                            <span><?= e((string) $weekday); ?></span>
                        <?php endforeach; ?>
                    </div>

                    <div class="reservation-calendar__grid" data-boat-calendar-grid></div>
                    <p class="reservation-slot-empty" data-boat-calendar-message style="display: none;"></p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <div class="sea-card section-shell">
            <div class="section-heading section-heading-inline">
                <div>
                    <span class="eyebrow"><?= e(t('boats.detail.gallery_kicker')); ?></span>
                    <h2 class="section-title"><?= e(t('boats.detail.gallery_title')); ?></h2>
                </div>
                <p class="section-copy"><?= e(t('boats.detail.gallery_text')); ?></p>
            </div>

            <div class="gallery-grid">
                <?php foreach ($gallery as $image): ?>
                    <div class="media-frame gallery-item">
                        <img src="<?= e((string) $image['src']); ?>" alt="<?= e((string) $image['alt']); ?>">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <div class="row g-4">
            <?php foreach (t_array('boat_perks') as $perk): ?>
                <div class="col-md-6 col-xl-4">
                    <article class="highlight-card sea-card h-100">
                        <span class="icon-bubble"><i class="<?= e((string) $perk['icon']); ?>"></i></span>
                        <h3><?= e((string) $perk['title']); ?></h3>
                        <p><?= e((string) $perk['text']); ?></p>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/front/partials/footer.php'; ?>
