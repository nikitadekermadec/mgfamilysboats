<?php
$pageDescription = 'Découvrez la flotte MG Family Boats et trouvez le bateau idéal pour votre sortie à Marie-Galante.';
$boatPerks = (array) config('front.boat_perks', []);
$destinations = (array) config('front.destination_gallery', []);
$showcaseBoats = (array) config('front.showcase_boats', []);
$fullDayHours = (string) config('front.offer.full_day_hours', '09h00 - 16h00');
$formatPrice = static function (mixed $value): string {
    if (!is_numeric($value)) {
        return 'Sur demande';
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
                <span class="eyebrow">Nos bateaux</span>
                <h1 class="section-title">Une flotte pensée pour profiter, pas pour stresser.</h1>
                <p class="hero-subtitle">Bateaux faciles, ambiance premium, esprit plage.</p>
                <p class="section-copy">On retrouve ici l’univers des maquettes: une dominante bleue, des cartes aérées, des visuels immersifs et un vrai sentiment de détente. Chaque bateau est présenté avec une lecture simple et rassurante.</p>
                <div class="hero-actions">
                    <a href="/reservation" class="btn btn-dark btn-lg rounded-pill px-4">Réserver</a>
                    <a href="/contact" class="btn btn-outline-dark btn-lg rounded-pill px-4">Demander conseil</a>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="media-frame page-hero-media">
                    <img src="<?= e(asset((string) config('front.images.boats_hero', 'images/site/coracle-family.jpg'))); ?>" alt="Bateau électrique familial sur l'eau">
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
                <span class="eyebrow">La flotte</span>
                <h2 class="section-title">Choisissez votre ambiance sur l’eau.</h2>
            </div>
            <p class="section-copy">Des formats compacts ou plus lounge, toujours avec une lecture claire des capacités et une prise en main pensée pour des vacanciers.</p>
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
                                    <span class="meta-pill"><i class="bi bi-people"></i><?= e((string) $boat['capacity']); ?> pers.</span>
                                    <span class="meta-pill"><i class="bi bi-clock"></i>Journée complète</span>
                                    <span class="meta-pill"><i class="bi bi-shield-check"></i>Sans permis</span>
                                </div>
                                <h2 class="boat-title"><?= e((string) $boat['name']); ?></h2>
                                <p class="boat-copy"><?= e((string) ($boat['short_description'] ?: 'Description à venir, pensée pour une sortie simple et familiale.')); ?></p>
                                <p class="boat-copy">Prix journée : <?= e($formatPrice($boat['price_full_day'] ?? null)); ?> · <?= e($fullDayHours); ?></p>
                                <div class="boat-actions">
                                    <a href="/boats/<?= e((string) $boat['slug']); ?>" class="btn btn-dark rounded-pill">Voir la fiche</a>
                                    <a href="/reservation?boat_id=<?= e((string) $boat['id']); ?>" class="btn btn-outline-dark rounded-pill">Réserver</a>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <?php foreach ($showcaseBoats as $boat): ?>
                    <div class="col-md-6 col-xl-4">
                        <article class="boat-card sea-card h-100">
                            <div class="boat-image">
                                <img src="<?= e(asset((string) $boat['image'])); ?>" alt="<?= e((string) $boat['name']); ?>">
                            </div>
                            <div class="boat-body">
                                <div class="boat-meta">
                                    <span class="meta-pill"><i class="bi bi-people"></i><?= e((string) $boat['capacity']); ?> pers.</span>
                                    <span class="meta-pill"><?= e((string) $boat['label']); ?></span>
                                </div>
                                <h2 class="boat-title"><?= e((string) $boat['name']); ?></h2>
                                <p class="boat-copy"><?= e((string) $boat['short_description']); ?></p>
                                <div class="boat-actions">
                                    <a href="/contact" class="btn btn-dark rounded-pill">Demander la dispo</a>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">Destination moodboard</span>
            <h2 class="section-title">L’eau, la côte, le bleu: l’univers complet de la marque.</h2>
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
