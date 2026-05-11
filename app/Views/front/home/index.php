<?php
$pageDescription = 'Location de bateau sans permis à Saint-Louis de Marie-Galante. Bateau ponton jusqu’à 9 personnes, équipements inclus et journée complète sur les eaux turquoise.';
$pageTitle = 'Location de bateau sans permis à Marie-Galante';
$boats = is_array($boats ?? null) ? $boats : [];
$upcomingAvailabilities = is_array($upcomingAvailabilities ?? null) ? $upcomingAvailabilities : [];
$featuredBoats = $boats !== [] ? array_slice($boats, 0, 3) : [];
$fullCrewPrice = (int) config('front.offer.full_crew_price', 300);
$maxCapacity = (int) config('front.offer.max_capacity', 9);
$perPersonPrice = $maxCapacity > 0 ? (int) ceil($fullCrewPrice / $maxCapacity) : 35;
$fullDayHours = (string) config('front.offer.full_day_hours', '09h30 - 16h00');
$departurePort = (string) site_setting('departure_port', config('front.contact.address', 'Port de Saint-Louis, Marie-Galante'));
$companyEmail = (string) site_setting('company_email', config('front.contact.email', 'contact@mgfamilyboats.com'));
$companyPhone = (string) site_setting('company_phone', config('front.contact.phone', '+590 690 00 00 00'));
$companyWhatsapp = (string) site_setting('company_whatsapp', config('front.contact.whatsapp', $companyPhone));
$instagramUrl = trim((string) site_setting('instagram_url', config('front.social.instagram_url', '')));
$phoneHref = preg_replace('/[^+\d]/', '', $companyPhone) ?: $companyPhone;
$whatsappHref = preg_replace('/[^\d]/', '', $companyWhatsapp) ?: $companyWhatsapp;
$marineAmbient = true;

$formatDate = static function (string $date): string {
    try {
        $dayNames = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
        $monthNames = [1 => 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
        $dateObject = new DateTimeImmutable($date);
        $dayName = $dayNames[(int) $dateObject->format('w')] ?? '';
        $monthName = $monthNames[(int) $dateObject->format('n')] ?? '';

        return trim($dayName . ' ' . $dateObject->format('d') . ' ' . $monthName);
    } catch (Throwable) {
        return $date;
    }
};

$formatPrice = static function (mixed $price): string {
    if ($price === null || $price === '') {
        return 'Prix sur demande';
    }

    return number_format((float) $price, 0, ',', ' ') . ' €';
};

$experienceCards = [
    [
        'title' => 'Exploration',
        'text' => 'Découvrez la côte, les eaux cristallines et les coins calmes autour de Saint-Louis.',
        'icon' => 'bi bi-compass',
        'image' => config('front.images.vieux_fort', 'images/site/vieux-fort-aerial.webp'),
    ],
    [
        'title' => 'Détente',
        'text' => 'Prenez le temps de nager, discuter, déjeuner à bord et profiter du lagon.',
        'icon' => 'bi bi-sunset',
        'image' => config('front.images.reservation_side', 'images/site/coracle-front.webp'),
    ],
    [
        'title' => 'Liberté',
        'text' => 'Vous choisissez votre rythme après le briefing : une vraie journée à votre façon.',
        'icon' => 'bi bi-water',
        'image' => config('front.images.lagoon_aerial', 'images/site/lagoon-aerial.jpg'),
    ],
];

$includedItems = [
    ['title' => 'Barbecue inclus', 'text' => 'Déjeuner à bord, ambiance simple et conviviale.', 'icon' => 'bi bi-fire'],
    ['title' => 'Glacière incluse', 'text' => 'Gardez boissons et pique-nique au frais pendant la sortie.', 'icon' => 'bi bi-snow2'],
    ['title' => 'Sono intégrée', 'text' => 'Votre playlist accompagne la journée sans installation compliquée.', 'icon' => 'bi bi-speaker'],
    ['title' => 'Tapis flottant', 'text' => 'Une pause baignade plus fun, confortable et mémorable.', 'icon' => 'bi bi-water'],
];

require VIEW_PATH . '/front/partials/header.php';
?>

<section class="premium-hero marine-hero" data-marine-ambient>
    <img class="premium-hero__image" src="<?= e(asset((string) config('front.images.home_hero', 'images/site/saint-louis-bay.webp'))); ?>" alt="Bateau ponton MG Family’s Boats sur les eaux turquoise de Saint-Louis" fetchpriority="high">
    <div class="premium-hero__overlay" aria-hidden="true"></div>
    <div class="marine-ambient marine-ambient-static" aria-hidden="true">
        <span class="marine-fish fish-1"><svg viewBox="0 0 88 36" focusable="false"><path d="M52.7 18.1c-8.9 8.5-22.4 10.7-34.6 5.5C11 20.6 4.9 18 1.7 18c3.2 0 9.3-2.6 16.4-5.6 12.2-5.1 25.7-2.9 34.6 5.7Zm0 0c9.3-7.4 21.2-9.2 33.1-1.5-11.9 8-23.8 6.2-33.1 1.5Zm-26.6-4.7a2.7 2.7 0 1 0 0 5.4 2.7 2.7 0 0 0 0-5.4Z"/></svg></span>
        <span class="turtle-1"><svg viewBox="0 0 110 70" focusable="false"><path d="M54.6 11.3c18.8 0 32.6 10.2 32.6 24.3S73.4 59.8 54.6 59.8 22 49.6 22 35.6s13.8-24.3 32.6-24.3Zm35.7 13.3c8.7-5 15.7-3.5 18.7 2.3-5.2 2.8-11.3 2.2-17.9-1.7l-.8-.6ZM18.7 24.5c-7.5 4.6-13.8 4-18.1-.1 4.8-5.1 11.2-5.5 18.1.1Zm12.4 32.2c-6.1 5-11.4 6-15.8 3.1 2.4-5.6 7.4-7.8 15.8-3.1Zm46.8 0c8.4-4.7 13.4-2.5 15.8 3.1-4.4 2.9-9.8 1.9-15.8-3.1Z"/></svg></span>
        <span class="bubble bubble-1"></span>
        <span class="bubble bubble-2"></span>
        <span class="bubble bubble-3"></span>
    </div>

    <div class="container premium-hero__content">
        <div class="premium-hero__copy" data-reveal>
            <span class="premium-kicker">Location de bateau ponton sans permis</span>
            <h1 class="premium-hero__title">
                <span>Location de bateau sans permis à Marie-Galante</span>
                Explorez <em>Marie-Galante</em> autrement
            </h1>
            <p class="premium-hero__lead">Devenez capitaine le temps d’une journée inoubliable, sans permis, au départ de Saint-Louis.</p>

            <div class="premium-hero__actions">
                <a href="/reservation" class="premium-btn premium-btn--gold">Réserver maintenant <i class="bi bi-arrow-right"></i></a>
                <?php if ($whatsappHref !== ''): ?>
                    <a href="https://wa.me/<?= e($whatsappHref); ?>" class="premium-btn premium-btn--ghost" target="_blank" rel="noopener noreferrer"><i class="bi bi-whatsapp"></i> Réserver sur WhatsApp</a>
                <?php endif; ?>
            </div>

            <div class="premium-hero__chips" aria-label="Arguments clés">
                <span>Sans permis</span>
                <span>Jusqu’à <?= e((string) $maxCapacity); ?> personnes</span>
                <span>Briefing sécurité</span>
                <span>Équipements inclus</span>
            </div>
        </div>

        <aside class="premium-price-card" data-reveal>
            <span>Embarquez pour</span>
            <strong><?= e((string) $fullCrewPrice); ?> €</strong>
            <small>équipage complet</small>
            <p>Soit moins de <?= e((string) $perPersonPrice); ?> €/pers à <?= e((string) $maxCapacity); ?>.</p>
        </aside>
    </div>
</section>

<section class="premium-trust">
    <div class="container">
        <div class="premium-trust__card" data-reveal>
            <article>
                <i class="bi bi-person-check"></i>
                <strong>Sans permis</strong>
                <span>Accessible à tous après briefing.</span>
            </article>
            <article>
                <i class="bi bi-people"></i>
                <strong>Jusqu’à <?= e((string) $maxCapacity); ?> personnes</strong>
                <span>En famille ou entre amis.</span>
            </article>
            <article>
                <i class="bi bi-shield-check"></i>
                <strong>Sécurité & briefing</strong>
                <span>Prise en main rapide et simple.</span>
            </article>
            <article>
                <i class="bi bi-geo-alt"></i>
                <strong>Départ Saint-Louis</strong>
                <span>Marie-Galante, côté lagon.</span>
            </article>
        </div>
    </div>
</section>

<section id="experience" class="premium-section premium-section--light">
    <div class="container">
        <div class="premium-section-heading text-center" data-reveal>
            <span class="premium-kicker">Expérience</span>
            <h2>Vivez l’expérience <em>MG Family’s Boats</em></h2>
            <p>Naviguez en toute liberté dans les eaux turquoise de Marie-Galante. Plages paradisiaques, criques secrètes, snorkeling, farniente… créez vos plus beaux souvenirs.</p>
        </div>

        <div class="premium-experience-grid">
            <?php foreach ($experienceCards as $card): ?>
                <article class="premium-experience-card" data-reveal>
                    <img src="<?= e(asset((string) $card['image'])); ?>" alt="<?= e((string) $card['title']); ?>" loading="lazy">
                    <span><i class="<?= e((string) $card['icon']); ?>"></i></span>
                    <h3><?= e((string) $card['title']); ?></h3>
                    <p><?= e((string) $card['text']); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="included" class="premium-section premium-section--navy">
    <div class="container">
        <div class="premium-included-banner" data-reveal>
            <div>
                <span class="premium-kicker">Tout est inclus</span>
                <h2>Ramenez votre équipage, on s’occupe du reste.</h2>
            </div>
            <strong><?= e($fullDayHours); ?></strong>
        </div>

        <div class="premium-included-grid">
            <?php foreach ($includedItems as $item): ?>
                <article class="premium-included-card" data-reveal>
                    <i class="<?= e((string) $item['icon']); ?>"></i>
                    <h3><?= e((string) $item['title']); ?></h3>
                    <p><?= e((string) $item['text']); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="availability" class="premium-section premium-section--sand">
    <div class="container">
        <div class="premium-section-heading premium-section-heading--split" data-reveal>
            <div>
                <span class="premium-kicker">Disponibilités</span>
                <h2>Réservez uniquement les journées réellement ouvertes.</h2>
            </div>
            <p>Les dates ci-dessous viennent du calendrier admin. Aucun bateau fictif, aucune fausse disponibilité.</p>
        </div>

        <?php if ($boats === []): ?>
            <div class="premium-empty-state" data-reveal>
                <i class="bi bi-calendar2-plus"></i>
                <h3>Aucun bateau disponible pour le moment.</h3>
                <p>Les prochaines disponibilités seront bientôt ajoutées. Contactez-nous sur WhatsApp pour préparer votre sortie.</p>
                <?php if ($whatsappHref !== ''): ?>
                    <a href="https://wa.me/<?= e($whatsappHref); ?>" class="premium-btn premium-btn--navy" target="_blank" rel="noopener noreferrer">Contacter sur WhatsApp</a>
                <?php endif; ?>
            </div>
        <?php elseif ($upcomingAvailabilities === []): ?>
            <div class="premium-empty-state" data-reveal>
                <i class="bi bi-calendar-heart"></i>
                <h3>Aucune disponibilité en ligne pour le moment.</h3>
                <p>Contactez-nous sur WhatsApp pour connaître les prochaines sorties.</p>
                <?php if ($whatsappHref !== ''): ?>
                    <a href="https://wa.me/<?= e($whatsappHref); ?>" class="premium-btn premium-btn--navy" target="_blank" rel="noopener noreferrer">Demander les prochaines dates</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="premium-availability-grid">
                <?php foreach ($upcomingAvailabilities as $slot): ?>
                    <?php
                    $media = boat_media([
                        'name' => (string) ($slot['boat_name'] ?? 'Bateau MG Family’s Boats'),
                        'cover_image' => $slot['cover_image'] ?? null,
                        'cover_alt' => $slot['cover_alt'] ?? null,
                    ]);
                    ?>
                    <article class="premium-availability-card" data-reveal>
                        <img src="<?= e((string) $media['src']); ?>" alt="<?= e((string) $media['alt']); ?>" loading="lazy">
                        <div>
                            <span class="premium-status premium-status--available">Disponible</span>
                            <h3><?= e($formatDate((string) $slot['date'])); ?></h3>
                            <p><?= e((string) $slot['boat_name']); ?> · <?= e((string) $slot['boat_capacity']); ?> personnes</p>
                            <p><?= e($fullDayHours); ?> · <?= e($formatPrice($slot['boat_price_full_day'] ?? null)); ?></p>
                            <a href="/reservation?boat_id=<?= e((string) $slot['boat_id']); ?>&date=<?= e((string) $slot['date']); ?>" class="premium-btn premium-btn--small premium-btn--navy">Réserver cette date</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="premium-section premium-section--light">
    <div class="container">
        <div class="premium-section-heading text-center" data-reveal>
            <span class="premium-kicker">Simple</span>
            <h2>Comment ça marche ?</h2>
            <p>Briefing sécurité avant le départ. Bateau sans permis, accessible même aux débutants.</p>
        </div>

        <div class="premium-steps">
            <article data-reveal><span>01</span><h3>Choisissez une date disponible.</h3><p>Le calendrier affiche les journées ouvertes par l’admin.</p></article>
            <article data-reveal><span>02</span><h3>Réservez votre sortie.</h3><p>Envoyez votre demande avec vos coordonnées et votre moyen de paiement.</p></article>
            <article data-reveal><span>03</span><h3>Profitez de Saint-Louis.</h3><p>Arrivez sereinement, écoutez le briefing et embarquez.</p></article>
        </div>
    </div>
</section>

<?php if ($featuredBoats !== []): ?>
    <section class="premium-section premium-section--boats">
        <div class="container">
            <div class="premium-section-heading premium-section-heading--split" data-reveal>
                <div>
                    <span class="premium-kicker">Bateau ponton</span>
                    <h2>La flotte visible vient uniquement de l’admin.</h2>
                </div>
                <a href="/boats" class="premium-btn premium-btn--outline">Voir les bateaux</a>
            </div>

            <div class="premium-boat-grid">
                <?php foreach ($featuredBoats as $index => $boat): ?>
                    <?php $media = boat_media($boat, $index); ?>
                    <article class="premium-boat-card" data-reveal>
                        <img src="<?= e((string) $media['src']); ?>" alt="<?= e((string) $media['alt']); ?>" loading="lazy">
                        <div>
                            <span><?= e((string) $boat['capacity']); ?> personnes · <?= e($fullDayHours); ?></span>
                            <h3><?= e((string) $boat['name']); ?></h3>
                            <p><?= e((string) ($boat['short_description'] ?: 'Bateau ponton sans permis pour une journée en mer à Marie-Galante.')); ?></p>
                            <a href="/boats/<?= e((string) $boat['slug']); ?>">Découvrir <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<section class="premium-section premium-section--reassurance">
    <div class="container">
        <div class="premium-reassurance" data-reveal>
            <div>
                <span class="premium-kicker">Moment unique</span>
                <h2>Une expérience pensée pour les familles, groupes d’amis et visiteurs de Marie-Galante.</h2>
                <p>Une sortie claire, premium et accessible, avec des informations fiables avant d’embarquer et un accompagnement humain du premier contact au retour au port.</p>
            </div>
            <img src="<?= e(asset((string) config('front.images.footer_card', 'images/site/mangrove-shore.jpeg'))); ?>" alt="Lagon turquoise à Marie-Galante" loading="lazy">
        </div>
    </div>
</section>

<section class="premium-section premium-section--practical">
    <div class="container">
        <div class="premium-section-heading text-center" data-reveal>
            <span class="premium-kicker">Infos pratiques</span>
            <h2>Tout ce qu’il faut savoir avant d’embarquer.</h2>
        </div>

        <div class="premium-practical-grid">
            <article data-reveal><i class="bi bi-cash-coin"></i><strong>Tarif</strong><span><?= e((string) $fullCrewPrice); ?> € équipage complet</span></article>
            <article data-reveal><i class="bi bi-people"></i><strong>Capacité</strong><span>Jusqu’à <?= e((string) $maxCapacity); ?> personnes max.</span></article>
            <article data-reveal><i class="bi bi-geo-alt"></i><strong>Départ</strong><span><?= e($departurePort); ?></span></article>
            <article data-reveal><i class="bi bi-clock"></i><strong>Horaires</strong><span><?= e($fullDayHours); ?></span></article>
            <article data-reveal><i class="bi bi-telephone"></i><strong>Téléphone</strong><a href="tel:<?= e($phoneHref); ?>"><?= e($companyPhone); ?></a></article>
            <article data-reveal><i class="bi bi-envelope"></i><strong>Email</strong><a href="mailto:<?= e($companyEmail); ?>"><?= e($companyEmail); ?></a></article>
            <?php if ($instagramUrl !== ''): ?>
                <article data-reveal><i class="bi bi-instagram"></i><strong>Instagram</strong><a href="<?= e($instagramUrl); ?>" target="_blank" rel="noopener noreferrer">@mgfamilysboats</a></article>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/front/partials/footer.php'; ?>
