<?php
$pageDescription = 'Mentions légales de MG Family Boats.';
$sections = (array) config('front.legal_sections', []);
require VIEW_PATH . '/front/partials/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">Informations légales</span>
            <h1 class="section-title">Mentions légales</h1>
            <p class="section-copy">Cette page a maintenant une base élégante et structurée. Il reste simplement à remplacer les blocs ci-dessous par les informations officielles de l’activité.</p>
        </div>

        <div class="row g-4 mt-1">
            <?php foreach ($sections as $section): ?>
                <div class="col-md-4">
                    <article class="value-card h-100">
                        <h2>À renseigner</h2>
                        <p><?= e((string) $section); ?></p>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/front/partials/footer.php'; ?>
