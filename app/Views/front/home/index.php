<?php
$pageDescription = 'Balades familiales en bateaux électriques à Marie-Galante, au départ de Saint-Louis.';
$highlights = (array) config('front.experience_highlights', []);
$storyPoints = (array) config('front.home_story_points', []);
$destinations = (array) config('front.destination_gallery', []);
$showcaseBoats = (array) config('front.showcase_boats', []);
$featuredBoats = !empty($boats) ? array_slice($boats, 0, 3) : [];
$departurePort = (string) site_setting('departure_port', config('front.contact.address', 'Port de Saint-Louis, Marie-Galante'));
$businessHours = (string) site_setting('business_hours', config('front.contact.hours', 'Tous les jours, de 9h à 18h'));
require VIEW_PATH . '/front/partials/header.php';
?>

<section class="hero-block">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <span class="eyebrow">Marie-Galante • Sorties familiales</span>
                <h1 class="hero-title">MG Family Boats.</h1>
                <p class="hero-subtitle">Location de bateaux électriques à Marie-Galante.</p>
                <p class="hero-copy"><?= e((string) config('front.brand.description', 'Une expérience simple, familiale et lumineuse pour explorer la côte, profiter d\'une eau turquoise et naviguer au rythme des vacances.')); ?></p>

                <div class="hero-actions">
                    <a href="/reservation" class="btn btn-dark btn-lg rounded-pill px-4">Réserver maintenant</a>
                    <a href="/boats" class="btn btn-outline-dark btn-lg rounded-pill px-4">Voir les bateaux</a>
                </div>

                <div class="row g-3 hero-metrics">
                    <div class="col-sm-4">
                        <div class="metric-tile">
                            <strong>Sans permis</strong>
                            <span>Briefing inclus</span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="metric-tile">
                            <strong>100% électrique</strong>
                            <span>Navigation douce</span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="metric-tile">
                            <strong>Port de départ</strong>
                            <span><?= e($departurePort); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="hero-visual">
                    <div class="media-frame hero-media-frame">
                        <img src="<?= e(asset((string) config('front.images.home_hero', 'images/site/saint-louis-bay.webp'))); ?>" alt="Vue aérienne de Saint-Louis à Marie-Galante">
                    </div>

                    <div class="glass-panel floating-panel floating-panel-bottom">
                        <span class="floating-label">Départ</span>
                        <strong><?= e($departurePort); ?></strong>
                        <span><?= e($businessHours); ?></span>
                    </div>

                    <div class="glass-panel floating-panel floating-panel-top">
                        <i class="bi bi-water"></i>
                        <span>Eau turquoise, ambiance plage blanche et sortie tout en douceur.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <div class="sea-card section-shell">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <span class="eyebrow">À propos</span>
                    <h2 class="section-title">Une parenthèse mer, chill et lumineuse.</h2>
                    <p class="section-copy">MG Family Boats imagine la location comme un moment de vacances à part entière: une arrivée sereine, un bateau facile, des coins magnifiques et une vraie sensation de liberté.</p>

                    <div class="story-points">
                        <?php foreach ($storyPoints as $index => $item): ?>
                            <div class="story-point">
                                <span class="story-index"><?= e(sprintf('%02d', $index + 1)); ?></span>
                                <p><?= e((string) $item); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="image-stack">
                        <div class="media-frame image-stack-primary">
                            <img src="<?= e(asset((string) config('front.images.home_feature', 'images/site/vieux-fort-aerial.webp'))); ?>" alt="Plage et côte turquoise à Marie-Galante">
                        </div>
                        <div class="glass-panel image-stack-note">
                            <span class="floating-label">Vibe du jour</span>
                            <strong>Calme, soleil, baignade.</strong>
                            <span>Des spots simples à aimer en couple, entre amis ou avec les enfants.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <div class="section-heading text-center">
            <span class="eyebrow justify-content-center">Pourquoi on adore</span>
            <h2 class="section-title">Une navigation pensée pour les vacances.</h2>
        </div>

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
        <div class="section-heading section-heading-inline">
            <div>
                <span class="eyebrow">Escales inspiration</span>
                <h2 class="section-title">Quelques coins magnifiques à portée de sortie.</h2>
            </div>
            <p class="section-copy">Les maquettes inspiraient une mer claire, des plages blanches et un sentiment d’évasion. On garde cette direction ici avec une galerie plus vivante.</p>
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

<section class="section-block">
    <div class="container">
        <div class="section-heading section-heading-inline">
            <div>
                <span class="eyebrow">Notre flotte</span>
                <h2 class="section-title">Des bateaux beaux, simples et accueillants.</h2>
            </div>
            <a href="/boats" class="btn btn-outline-dark rounded-pill px-4">Explorer toute la flotte</a>
        </div>

        <div class="row g-4">
            <?php if ($featuredBoats !== []): ?>
                <?php foreach ($featuredBoats as $index => $boat): ?>
                    <?php $media = boat_media($boat, $index); ?>
                    <div class="col-md-6 col-xl-4">
                        <article class="boat-card sea-card h-100">
                            <div class="boat-image">
                                <img src="<?= e((string) $media['src']); ?>" alt="<?= e((string) $media['alt']); ?>">
                            </div>
                            <div class="boat-body">
                                <div class="boat-meta">
                                    <span class="meta-pill"><i class="bi bi-people"></i><?= e((string) $boat['capacity']); ?> pers.</span>
                                    <span class="meta-pill"><i class="bi bi-lightning-charge"></i>Électrique</span>
                                </div>
                                <h3 class="boat-title"><?= e((string) $boat['name']); ?></h3>
                                <p class="boat-copy"><?= e((string) ($boat['short_description'] ?: 'Un bateau facile à aimer pour naviguer doucement le long de la côte.')); ?></p>
                                <div class="boat-actions">
                                    <a href="/boats/<?= e((string) $boat['slug']); ?>" class="btn btn-dark rounded-pill">Découvrir</a>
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
                                <h3 class="boat-title"><?= e((string) $boat['name']); ?></h3>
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

<?php require VIEW_PATH . '/front/partials/footer.php'; ?>
