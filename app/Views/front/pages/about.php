<?php
$pageDescription = t('meta.about.description');
$values = t_array('about.values');
$highlights = t_array('about.highlights');
$departurePort = (string) site_setting('departure_port', config('front.contact.address', 'Port de Saint-Louis, Marie-Galante'));
$businessHours = (string) site_setting('business_hours', t('common.business_hours_default'));
require VIEW_PATH . '/front/partials/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="row g-5 align-items-end">
            <div class="col-lg-5">
                <span class="eyebrow"><?= e(t('about.hero.kicker')); ?></span>
                <h1 class="section-title"><?= e(t('about.hero.title')); ?></h1>
                <p class="hero-subtitle"><?= e(t('about.hero.subtitle')); ?></p>
                <p class="section-copy"><?= e(t('about.hero.text')); ?></p>
            </div>

            <div class="col-lg-7">
                <div class="media-frame page-hero-media">
                    <img src="<?= e(asset((string) config('front.images.about_hero', 'images/site/anse-moustique.jpg'))); ?>" alt="<?= e(t('about.hero.title')); ?>">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <div class="sea-card section-shell">
            <div class="row g-5">
                <div class="col-lg-6">
                    <span class="eyebrow"><?= e(t('about.promise.kicker')); ?></span>
                    <h2 class="section-title"><?= e(t('about.promise.title')); ?></h2>
                    <p class="section-copy"><?= e(t('about.promise.text_1')); ?></p>
                    <p class="section-copy mb-0"><?= t('about.promise.text_2', ['port' => e($departurePort)]); ?></p>
                </div>

                <div class="col-lg-6">
                    <div class="row g-3">
                        <?php foreach ($values as $value): ?>
                            <div class="col-md-4 col-lg-12">
                                <article class="value-card">
                                    <h3><?= e((string) $value['title']); ?></h3>
                                    <p><?= e((string) $value['text']); ?></p>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($highlights as $highlight): ?>
                <div class="col-md-6 col-xl-3">
                    <article class="highlight-card sea-card">
                        <span class="icon-bubble"><i class="<?= e((string) $highlight['icon']); ?>"></i></span>
                        <h3><?= e((string) $highlight['title']); ?></h3>
                        <p><?= e((string) $highlight['text']); ?></p>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <div class="sea-card section-shell section-cta text-center">
            <span class="eyebrow justify-content-center"><?= e(t('about.cta.kicker')); ?></span>
            <h2 class="section-title"><?= e(t('about.cta.title', ['hours' => $businessHours])); ?></h2>
            <p class="section-copy mx-auto"><?= e(t('about.cta.text')); ?></p>
            <div class="hero-actions justify-content-center">
                <a href="<?= e(localized_path('/reservation')); ?>" class="btn btn-dark btn-lg rounded-pill px-4"><?= e(t('common.book')); ?></a>
                <a href="<?= e(localized_path('/contact')); ?>" class="btn btn-outline-dark btn-lg rounded-pill px-4"><?= e(t('common.contact_us')); ?></a>
            </div>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/front/partials/footer.php'; ?>
