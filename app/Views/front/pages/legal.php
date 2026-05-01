<?php
$pageDescription = 'Mentions légales de MG Family Boats.';
$brandName = (string) site_setting('company_name', config('front.brand.name', "MG Family Boats"));
$companyEmail = (string) site_setting('company_email', config('front.contact.email', 'contact@mgfamilyboats.com'));
$companyPhone = (string) site_setting('company_phone', config('front.contact.phone', '+590 690 00 00 00'));
$companyWhatsapp = (string) site_setting('company_whatsapp', config('front.contact.whatsapp', $companyPhone));
$departurePort = (string) site_setting('departure_port', config('front.contact.address', 'Port de Saint-Louis, Marie-Galante'));
$businessHours = (string) site_setting('business_hours', config('front.contact.hours', 'Tous les jours, de 9h à 18h'));
$legal = (array) config('front.legal', []);

$editor = [
    'operator_name' => (string) ($legal['operator_name'] ?? $brandName),
    'legal_form' => (string) ($legal['legal_form'] ?? 'À compléter'),
    'share_capital' => (string) ($legal['share_capital'] ?? 'À compléter'),
    'head_office' => (string) ($legal['head_office'] ?? 'À compléter'),
    'rcs_city' => (string) ($legal['rcs_city'] ?? 'À compléter'),
    'rcs_number' => (string) ($legal['rcs_number'] ?? 'À compléter'),
    'siren' => (string) ($legal['siren'] ?? 'À compléter'),
    'vat_number' => (string) ($legal['vat_number'] ?? 'À compléter'),
    'publication_director' => (string) ($legal['publication_director'] ?? 'À compléter'),
    'editorial_manager' => (string) ($legal['editorial_manager'] ?? ''),
    'host_name' => (string) ($legal['host_name'] ?? 'À compléter'),
    'host_company' => (string) ($legal['host_company'] ?? 'À compléter'),
    'host_address' => (string) ($legal['host_address'] ?? 'À compléter'),
    'host_phone' => (string) ($legal['host_phone'] ?? 'À compléter'),
];

$hasPlaceholders = false;
foreach ($editor as $value) {
    if (str_contains($value, 'À compléter')) {
        $hasPlaceholders = true;
        break;
    }
}

require VIEW_PATH . '/front/partials/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">Informations légales</span>
            <h1 class="section-title">Mentions légales</h1>
            <p class="section-copy">Cette page présente les informations d’identification de l’exploitant du site, les conditions d’utilisation du service et les informations relatives à l’hébergement.</p>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <?php if ($hasPlaceholders): ?>
            <div class="legal-note sea-card">
                <strong>Vérification requise</strong>
                <p>Certaines mentions réglementaires affichent encore “À compléter”. Elles doivent être remplacées par les informations officielles exactes de l’activité et de l’hébergeur avant publication définitive.</p>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow">Éditeur</span>
                    <h2 class="section-title section-title-sm">Exploitant du site</h2>
                    <dl class="legal-list">
                        <div><dt>Dénomination</dt><dd><?= e($editor['operator_name']); ?></dd></div>
                        <div><dt>Forme juridique</dt><dd><?= e($editor['legal_form']); ?></dd></div>
                        <div><dt>Capital social</dt><dd><?= e($editor['share_capital']); ?></dd></div>
                        <div><dt>Siège social</dt><dd><?= e($editor['head_office']); ?></dd></div>
                        <div><dt>SIREN / SIRET</dt><dd><?= e($editor['siren']); ?></dd></div>
                        <div><dt>RCS</dt><dd><?= e($editor['rcs_city']); ?> <?= e($editor['rcs_number']); ?></dd></div>
                        <div><dt>TVA intracommunautaire</dt><dd><?= e($editor['vat_number']); ?></dd></div>
                    </dl>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow">Publication</span>
                    <h2 class="section-title section-title-sm">Responsables et contact</h2>
                    <dl class="legal-list">
                        <div><dt>Directeur de la publication</dt><dd><?= e($editor['publication_director']); ?></dd></div>
                        <?php if ($editor['editorial_manager'] !== ''): ?>
                            <div><dt>Responsable de la rédaction</dt><dd><?= e($editor['editorial_manager']); ?></dd></div>
                        <?php endif; ?>
                        <div><dt>Email</dt><dd><a href="mailto:<?= e($companyEmail); ?>"><?= e($companyEmail); ?></a></dd></div>
                        <div><dt>Téléphone</dt><dd><?= e($companyPhone); ?></dd></div>
                        <div><dt>WhatsApp</dt><dd><?= e($companyWhatsapp); ?></dd></div>
                        <div><dt>Port de départ</dt><dd><?= e($departurePort); ?></dd></div>
                        <div><dt>Horaires</dt><dd><?= e($businessHours); ?></dd></div>
                    </dl>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow">Hébergement</span>
                    <h2 class="section-title section-title-sm">Hébergeur du site</h2>
                    <dl class="legal-list">
                        <div><dt>Nom commercial</dt><dd><?= e($editor['host_name']); ?></dd></div>
                        <div><dt>Raison sociale</dt><dd><?= e($editor['host_company']); ?></dd></div>
                        <div><dt>Adresse</dt><dd><?= e($editor['host_address']); ?></dd></div>
                        <div><dt>Téléphone</dt><dd><?= e($editor['host_phone']); ?></dd></div>
                    </dl>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="sea-card section-shell legal-card h-100">
                    <span class="eyebrow">Utilisation</span>
                    <h2 class="section-title section-title-sm">Accès au site et responsabilité</h2>
                    <p class="section-copy">Le site a pour objet de présenter l’activité <?= e($brandName); ?> et de permettre l’envoi de demandes de contact et de réservation. L’exploitant s’efforce de fournir des informations aussi fiables que possible, sans garantir l’exactitude, l’exhaustivité ou l’actualisation permanente de chaque contenu.</p>
                    <p class="section-copy mb-0">L’utilisateur reste responsable de l’usage qu’il fait des informations publiées sur le site. L’exploitant ne pourra être tenu responsable d’un dommage direct ou indirect résultant de l’accès au site, de son indisponibilité temporaire ou de l’interprétation des contenus mis en ligne.</p>
                </article>
            </div>

            <div class="col-12">
                <article class="sea-card section-shell legal-card">
                    <span class="eyebrow">Propriété intellectuelle</span>
                    <h2 class="section-title section-title-sm">Contenus, visuels et reproduction</h2>
                    <p class="section-copy">La structure générale du site, ses textes, éléments graphiques, photographies, visuels, logos, icônes, vidéos et contenus associés sont protégés par le droit de la propriété intellectuelle, sauf mention contraire. Toute reproduction, représentation, adaptation, diffusion ou exploitation, totale ou partielle, sans autorisation préalable écrite, est interdite.</p>
                    <p class="section-copy mb-0">Les marques, noms commerciaux et signes distinctifs reproduits sur le site restent la propriété de leurs titulaires respectifs. Les crédits ou autorisations nécessaires doivent être respectés pour tout contenu tiers éventuellement intégré.</p>
                </article>
            </div>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/front/partials/footer.php'; ?>
