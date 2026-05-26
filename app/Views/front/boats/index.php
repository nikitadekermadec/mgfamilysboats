<?php
$pageDescription = t('meta.boats.description');
$boatPerks = t_array('boat_perks');
$destinations = t_array('destination_gallery');
$fullDayHours = (string) config('front.offer.full_day_hours', '09h30 - 16h00');
$formatPrice = static function (mixed $value): string {
    if (!is_numeric($value)) {
        return t('common.on_request');
    }

    $formatted = number_format((float) $value, 2, ',', ' ');
    $formatted = rtrim(rtrim($formatted, '0'), ',');

    return $formatted . ' €';
};
require VIEW_PATH . '/front/partials/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="row g-5 align-items-end">
            <div class="col-lg-5">
                <span class="eyebrow"><?= e(t('boats.hero.kicker')); ?></span>
                <h1 class="section-title"><?= e(t('boats.hero.title')); ?></h1>
                <p class="hero-subtitle"><?= e(t('boats.hero.subtitle')); ?></p>
                <p class="section-copy"><?= e(t('boats.hero.text')); ?></p>
                <div class="hero-actions">
                    <a href="<?= e(localized_path('/reservation')); ?>" class="btn btn-dark btn-lg rounded-pill px-4"><?= e(t('common.book')); ?></a>
                    <a href="<?= e(localized_path('/contact')); ?>" class="btn btn-outline-dark btn-lg rounded-pill px-4"><?= e(t('common.ask_advice')); ?></a>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="media-frame page-hero-media">
                    <img src="<?= e(asset((string) config('front.images.boats_hero', 'images/site/coracle-family.jpg'))); ?>" alt="<?= e(t('boats.hero.title')); ?>">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($boatPerks as $perk): ?>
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

<section class="section-block">
    <div class="container">
        <div class="section-heading section-heading-inline">
            <div>
                <span class="eyebrow"><?= e(t('boats.fleet.kicker')); ?></span>
                <h2 class="section-title"><?= e(t('boats.fleet.title')); ?></h2>
            </div>
            <p class="section-copy"><?= e(t('boats.fleet.text')); ?></p>
        </div>

        <div class="row g-4">
            <?php if (!empty($boats)): ?>
                <?php foreach ($boats as $index => $boat): ?>
                    <?php $media = boat_media($boat, $index); ?>
                    <div class="col-md-6 col-xl-4">
                        <article class="boat-card sea-card h-100">
                            <div class="boat-image">
                                <img src="<?= e((string) $media['src']); ?>" alt="<?= e((string) $media['alt']); ?>">
                            </div>
                            <div class="boat-body">
                                <div class="boat-meta">
                                    <span class="meta-pill"><i class="bi bi-people"></i><?= e((string) $boat['capacity']); ?> <?= e(t('common.people_short')); ?></span>
                                    <span class="meta-pill"><i class="bi bi-clock"></i><?= e(t('common.full_day')); ?></span>
                                    <span class="meta-pill"><i class="bi bi-shield-check"></i><?= e(t('common.no_license')); ?></span>
                                </div>
                                <h2 class="boat-title"><?= e((string) $boat['name']); ?></h2>
                                <?php $boatShortDescription = localized_boat_field($boat, 'short_description'); ?>
                                <p class="boat-copy"><?= e($boatShortDescription !== '' ? $boatShortDescription : t('boats.fallback_description')); ?></p>
                                <p class="boat-copy boat-price-line"><?= e(t('boats.price_line', ['price' => $formatPrice($boat['price_full_day'] ?? null), 'hours' => $fullDayHours])); ?></p>
                                <div class="boat-actions">
                                    <a href="<?= e(localized_path('/boats/' . (string) $boat['slug'])); ?>" class="btn btn-dark rounded-pill"><?= e(t('common.see_file')); ?></a>
                                    <a href="<?= e(localized_path('/reservation', ['boat_id' => (string) $boat['id']])); ?>" class="btn btn-outline-dark rounded-pill"><?= e(t('common.book')); ?></a>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="front-empty-state sea-card">
                        <span class="icon-bubble"><i class="bi bi-calendar2-plus"></i></span>
                        <div>
                            <h3><?= e(t('boats.empty_title')); ?></h3>
                            <p><?= e(t('boats.empty_text')); ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow"><?= e(t('boats.destination.kicker')); ?></span>
            <h2 class="section-title"><?= e(t('boats.destination.title')); ?></h2>
        </div>

        <div class="destination-grid">
            <?php foreach ($destinations as $destination): ?>
                <article class="destination-card">
                    <div class="media-frame destination-media">
                        <img src="<?= e(asset((string) $destination['image'])); ?>" alt="<?= e((string) $destination['title']); ?>">
                    </div>
                    <div class="destination-copy">
                        <h3><?= e((string) $destination['title']); ?></h3>
                        <p><?= e((string) $destination['text']); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/front/partials/footer.php'; ?>
