<?php
$pageDescription = 'Politique de confidentialité de MG Family Boats.';
$sections = (array) config('front.privacy_sections', []);
require VIEW_PATH . '/front/partials/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">Confidentialité</span>
            <h1 class="section-title">Politique de confidentialité</h1>
            <p class="section-copy">La structure visuelle est prête. Il suffit maintenant d’intégrer les contenus RGPD définitifs de l’entreprise dans les cartes suivantes.</p>
        </div>

        <div class="row g-4 mt-1">
            <?php foreach ($sections as $section): ?>
                <div class="col-md-4">
                    <article class="value-card h-100">
                        <h2>Bloc RGPD</h2>
                        <p><?= e((string) $section); ?></p>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/front/partials/footer.php'; ?>
