<?php
$pageDescription = (string) ($boat['short_description'] ?: 'Découvrez ce bateau électrique disponible chez MG Family Boats à Marie-Galante.');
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
        return 'Sur demande';
    }

    $formatted = number_format((float) $value, 2, ',', ' ');
    $formatted = rtrim(rtrim($formatted, '0'), ',');

    return $formatted . ' €';
};

$fullDayHours = (string) config('front.offer.full_day_hours', '09h00 - 16h00');
$permitLabel = (string) config('front.offer.permit_label', 'Sans permis');
$calendarMonthStart = date('Y-m-01');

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
                <span class="eyebrow">Fiche bateau</span>
                <h1 class="section-title"><?= e((string) $boat['name']); ?></h1>
                <p class="hero-subtitle"><?= e((string) ($boat['short_description'] ?: 'Un bateau prêt pour une sortie calme, belle et facile à vivre.')); ?></p>
                <p class="section-copy"><?= e((string) ($boat['description'] ?: 'Ce bateau a été sélectionné pour offrir une sortie douce, simple et confortable au départ de Saint-Louis.')); ?></p>

                <div class="boat-meta boat-meta-large">
                    <span class="meta-pill"><i class="bi bi-people"></i><?= e((string) $boat['capacity']); ?> personnes</span>
                    <span class="meta-pill"><i class="bi bi-clock"></i>Journée complète</span>
                    <span class="meta-pill"><i class="bi bi-shield-check"></i><?= e($permitLabel); ?></span>
                </div>

                <div class="price-grid">
                    <div class="value-card">
                        <small>Prix journée</small>
                        <strong><?= e($formatPrice($boat['price_full_day'] ?? null)); ?></strong>
                    </div>
                    <div class="value-card">
                        <small>Horaires</small>
                        <strong><?= e($fullDayHours); ?></strong>
                    </div>
                    <div class="value-card">
                        <small>Départ</small>
                        <strong><?= e((string) site_setting('departure_port', config('front.contact.address', 'Port de Saint-Louis, Marie-Galante'))); ?></strong>
                    </div>
                </div>

                <div class="hero-actions">
                    <a href="/reservation?boat_id=<?= e((string) $boat['id']); ?>" class="btn btn-dark btn-lg rounded-pill px-4">Réserver ce bateau</a>
                    <a href="/contact" class="btn btn-outline-dark btn-lg rounded-pill px-4">Poser une question</a>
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
                    <span class="eyebrow">Disponibilités</span>
                    <h2 class="section-title section-title-sm">Disponibilités de ce bateau</h2>
                </div>
                <p class="section-copy">Sélectionnez un jour disponible pour ce bateau, puis complétez votre demande de réservation.</p>
            </div>

            <div
                class="reservation-calendar"
                data-boat-availability-calendar
                data-boat-id="<?= e((string) $boat['id']); ?>"
                data-endpoint="/reservation/availabilities"
                data-reservation-url="/reservation"
                data-month-start="<?= e($calendarMonthStart); ?>"
                data-locale="fr-FR"
            >
                <div class="reservation-calendar__shell section-shell">
                    <div class="reservation-calendar__toolbar">
                        <button type="button" class="reservation-calendar__nav" data-boat-calendar-prev aria-label="Mois précédent">‹</button>
                        <div>
                            <p class="reservation-calendar__label">Journée complète <?= e($fullDayHours); ?></p>
                            <h3 class="reservation-calendar__month" data-boat-calendar-month></h3>
                        </div>
                        <button type="button" class="reservation-calendar__nav" data-boat-calendar-next aria-label="Mois suivant">›</button>
                    </div>

                    <div class="reservation-calendar__weekdays" aria-hidden="true">
                        <span>Lun</span>
                        <span>Mar</span>
                        <span>Mer</span>
                        <span>Jeu</span>
                        <span>Ven</span>
                        <span>Sam</span>
                        <span>Dim</span>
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
                    <span class="eyebrow">Galerie</span>
                    <h2 class="section-title">L’allure du bateau, dans le détail.</h2>
                </div>
                <p class="section-copy">Même lorsqu’il n’y a pas encore toute la galerie en base, le site garde une présentation riche et cohérente avec l’univers visuel du projet.</p>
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
            <?php foreach ((array) config('front.boat_perks', []) as $perk): ?>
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
