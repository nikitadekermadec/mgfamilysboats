<?php
$pageDescription = 'Découvrez l’esprit familial et local de MG Family Boats à Marie-Galante.';
$values = (array) config('front.about_values', []);
$highlights = (array) config('front.experience_highlights', []);
$departurePort = (string) site_setting('departure_port', config('front.contact.address', 'Port de Saint-Louis, Marie-Galante'));
$businessHours = (string) site_setting('business_hours', config('front.contact.hours', 'Tous les jours, de 9h à 18h'));
require VIEW_PATH . '/front/partials/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="row g-5 align-items-end">
            <div class="col-lg-5">
                <span class="eyebrow">À propos</span>
                <h1 class="section-title">Une location pensée comme une vraie journée de vacances.</h1>
                <p class="hero-subtitle">Chill, familiale, rassurante et ultra lumineuse.</p>
                <p class="section-copy">MG Family Boats est née d’une envie simple: proposer des sorties en mer élégantes et accessibles, avec une forte identité Marie-Galante, une dominante bleue et ce sentiment de blanc/écume qu’on retrouve dans les maquettes.</p>
            </div>

            <div class="col-lg-7">
                <div class="media-frame page-hero-media">
                    <img src="<?= e(asset((string) config('front.images.about_hero', 'images/site/anse-moustique.jpg'))); ?>" alt="Plage turquoise à Marie-Galante">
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
                    <span class="eyebrow">Notre promesse</span>
                    <h2 class="section-title">Un moment beau et simple du départ au retour.</h2>
                    <p class="section-copy">On veut que la réservation soit claire, la prise en main facile et la sortie vraiment agréable. L’idée n’est pas de “faire compliqué”, mais d’offrir un cadre plus beau, plus doux et plus cohérent avec l’expérience sur l’eau.</p>
                    <p class="section-copy mb-0">Départ depuis <strong><?= e($departurePort); ?></strong>, accueil sur place, briefing inclus et conseils sur les spots les plus adaptés à votre journée.</p>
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
            <span class="eyebrow justify-content-center">Prêts pour une sortie ?</span>
            <h2 class="section-title">On vous accueille tous les jours de <?= e($businessHours); ?>.</h2>
            <p class="section-copy mx-auto">Si vous voulez un bateau simple, beau et adapté à un moment en famille ou entre amis, tout est prêt pour vous faire embarquer.</p>
            <div class="hero-actions justify-content-center">
                <a href="/reservation" class="btn btn-dark btn-lg rounded-pill px-4">Réserver</a>
                <a href="/contact" class="btn btn-outline-dark btn-lg rounded-pill px-4">Nous contacter</a>
            </div>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/front/partials/footer.php'; ?>
