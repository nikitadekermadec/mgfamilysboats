<?php
$pageDescription = 'Politique de confidentialité de MG Family Boats.';
$brandName = (string) site_setting('company_name', config('front.brand.name', "MG Family Boats"));
$companyEmail = (string) site_setting('company_email', config('front.contact.email', 'contact@mgfamilyboats.com'));
$companyPhone = (string) site_setting('company_phone', config('front.contact.phone', '+590 690 00 00 00'));
$privacy = (array) config('front.privacy', []);
$rightsEmail = trim((string) ($privacy['rights_contact_email'] ?? ''));
$rightsPostal = trim((string) ($privacy['rights_contact_postal'] ?? ''));
$effectiveDate = (string) ($privacy['effective_date'] ?? date('Y-m-d'));
$effectiveDateLabel = $effectiveDate;

try {
    $effectiveDateLabel = (new DateTimeImmutable($effectiveDate))->format('d/m/Y');
} catch (\Throwable $e) {
    $effectiveDateLabel = $effectiveDate;
}

if ($rightsEmail === '') {
    $rightsEmail = $companyEmail;
}

require VIEW_PATH . '/front/partials/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">Confidentialité</span>
            <h1 class="section-title">Politique de confidentialité</h1>
            <p class="section-copy">Cette politique explique quelles données personnelles peuvent être collectées via le site, dans quel but, pendant combien de temps et comment exercer vos droits.</p>
            <p class="section-copy mb-0"><strong>Mise à jour :</strong> <?= e($effectiveDateLabel); ?></p>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow">Responsable du traitement</span>
                    <h2 class="section-title section-title-sm">Qui traite vos données ?</h2>
                    <p class="section-copy">Les données personnelles collectées via le site sont traitées par <?= e($brandName); ?> pour la gestion des demandes de contact, des demandes de réservation et du suivi associé.</p>
                    <dl class="legal-list">
                        <div><dt>Email de contact</dt><dd><a href="mailto:<?= e($companyEmail); ?>"><?= e($companyEmail); ?></a></dd></div>
                        <div><dt>Téléphone</dt><dd><?= e($companyPhone); ?></dd></div>
                    </dl>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow">Données collectées</span>
                    <h2 class="section-title section-title-sm">Quelles informations sont concernées ?</h2>
                    <ul class="legal-bullet-list">
                        <li>Formulaire de contact : nom, email, téléphone éventuel, sujet et contenu du message.</li>
                        <li>Formulaire de réservation : identité, coordonnées, pays, nombre de participants, date souhaitée, bateau sélectionné et demandes particulières.</li>
                        <li>Données techniques minimales : journaux d’envoi d’emails, éléments de sécurité, informations de session et traces techniques nécessaires au bon fonctionnement du site.</li>
                    </ul>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow">Finalités</span>
                    <h2 class="section-title section-title-sm">Pourquoi vos données sont-elles utilisées ?</h2>
                    <ul class="legal-bullet-list">
                        <li>Répondre à vos messages envoyés via le formulaire de contact.</li>
                        <li>Étudier, confirmer, refuser ou ajuster une demande de réservation.</li>
                        <li>Assurer le suivi administratif de la relation client avant et après la sortie.</li>
                        <li>Conserver une trace technique des notifications envoyées et renforcer la sécurité du site.</li>
                    </ul>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow">Base légale</span>
                    <h2 class="section-title section-title-sm">Sur quel fondement ?</h2>
                    <ul class="legal-bullet-list">
                        <li>Votre demande explicite lorsque vous utilisez un formulaire du site.</li>
                        <li>Les échanges précontractuels et l’organisation de la réservation à votre initiative.</li>
                        <li>Le respect d’obligations légales, comptables, administratives ou de sécurité lorsque cela s’applique.</li>
                    </ul>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow">Destinataires</span>
                    <h2 class="section-title section-title-sm">Qui peut y accéder ?</h2>
                    <p class="section-copy">Les données sont destinées aux personnes habilitées de <?= e($brandName); ?> en charge des demandes clients. Elles peuvent également être accessibles aux prestataires techniques strictement nécessaires au fonctionnement du site, de l’hébergement ou de la messagerie, dans la limite de leurs missions.</p>
                    <p class="section-copy mb-0">Aucune cession commerciale de vos données personnelles n’est prévue dans le cadre des formulaires du site.</p>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow">Conservation</span>
                    <h2 class="section-title section-title-sm">Combien de temps ?</h2>
                    <ul class="legal-bullet-list">
                        <li>Demandes de contact : pendant le temps nécessaire au traitement de la demande, puis au maximum jusqu’à 3 ans après le dernier échange si aucune relation contractuelle n’est engagée.</li>
                        <li>Demandes de réservation et données client : pendant la gestion opérationnelle de la demande et de la prestation, puis en archivage lorsque la conservation est justifiée par des obligations administratives, comptables ou contentieuses.</li>
                        <li>Journaux techniques et traces d’emails : pendant une durée proportionnée aux besoins de suivi, de preuve et de sécurité.</li>
                    </ul>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow">Vos droits</span>
                    <h2 class="section-title section-title-sm">Accès, rectification, suppression</h2>
                    <p class="section-copy">Vous pouvez demander l’accès à vos données personnelles, leur rectification, leur effacement, la limitation de leur traitement ou, lorsque cela s’applique, vous opposer à leur traitement.</p>
                    <p class="section-copy">Pour exercer vos droits, vous pouvez écrire à <a href="mailto:<?= e($rightsEmail); ?>"><?= e($rightsEmail); ?></a><?php if ($rightsPostal !== ''): ?> ou par courrier à <?= e($rightsPostal); ?><?php endif; ?>.</p>
                    <p class="section-copy mb-0">Si vous estimez, après nous avoir contactés, que vos droits ne sont pas respectés, vous pouvez adresser une réclamation à la CNIL.</p>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow">Sécurité</span>
                    <h2 class="section-title section-title-sm">Mesures de protection</h2>
                    <p class="section-copy">Le site met en œuvre des mesures techniques et organisationnelles destinées à limiter les accès non autorisés, à protéger les échanges, à sécuriser les formulaires et à encadrer l’accès aux interfaces d’administration.</p>
                    <p class="section-copy mb-0">Aucune méthode de transmission ou de stockage n’étant totalement infaillible, nous nous engageons à appliquer des mesures proportionnées et à améliorer régulièrement le niveau de sécurité du service.</p>
                </article>
            </div>

            <div class="col-12">
                <article class="sea-card section-shell legal-card">
                    <span class="eyebrow">Cookies et traceurs</span>
                    <h2 class="section-title section-title-sm">Fonctionnement du site</h2>
                    <p class="section-copy">Le site peut utiliser des cookies ou traceurs strictement nécessaires à son fonctionnement, notamment pour la gestion de session, la sécurité et la continuité des formulaires. Ces mécanismes techniques sont utilisés dans l’intérêt du bon fonctionnement du service.</p>
                    <p class="section-copy mb-0">Si des traceurs facultatifs de mesure d’audience, de personnalisation ou de marketing étaient ajoutés ultérieurement, une information spécifique et, lorsque la réglementation l’exige, un recueil de consentement dédié seraient mis en place.</p>
                </article>
            </div>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/front/partials/footer.php'; ?>
