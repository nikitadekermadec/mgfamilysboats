<?php
$pageDescription = 'Envoyez votre demande de réservation pour une sortie journée en bateau, de 09:30 à 16:00, à Marie-Galante.';
$reservationSteps = [
    'Choisissez une date où au moins un bateau est disponible.',
    'Sélectionnez ensuite le bateau disponible pour cette journée.',
    'Envoyez votre demande : notre équipe confirme ensuite la journée choisie.',
];
$reservationNotes = array_merge(
    ['Chaque réservation correspond à une seule journée complète, de 09:30 à 16:00.'],
    (array) config('front.reservation_notes', [])
);
$currentBoatId = (string) old('boat_id', $selectedBoatId ? (string) $selectedBoatId : '');
$currentSlotDate = (string) old('slot_date', (string) ($selectedDate ?? ''));
$currentAvailabilityId = (string) old('availability_id', '');
$currentStartTime = (string) old('start_time', '09:30');
$currentEndTime = (string) old('end_time', '16:00');
$currentBoat = $selectedBoat;

if ($currentBoat === null && $currentBoatId !== '') {
    foreach ($boats as $boatItem) {
        if ((string) $boatItem['id'] === $currentBoatId) {
            $currentBoat = $boatItem;
            break;
        }
    }
}

$currentBoatMedia = $currentBoat ? boat_media($currentBoat) : [
    'src' => asset((string) config('front.images.reservation_side', 'images/site/coracle-front.webp')),
    'alt' => 'Bateau électrique à réserver',
];

require VIEW_PATH . '/front/partials/header.php';
$formErrors = flash('form_errors', []);
$formErrors = is_array($formErrors) ? $formErrors : [];
?>

<section class="page-hero reservation-page-hero">
    <div class="container">
        <div class="row g-5 align-items-end">
            <div class="col-lg-5">
                <span class="eyebrow">Réservation</span>
                <h1 class="section-title">Réservez votre sortie journée.</h1>
                <p class="hero-subtitle">Une date, un bateau disponible, une journée complète de 09:30 à 16:00.</p>
                <p class="section-copy">La demande reste simple : vous choisissez d’abord une date ouverte, puis le bateau disponible ce jour-là, le nombre de participants et vos informations. Nous validons ensuite manuellement pour garder une expérience fluide, claire et personnalisée.</p>
            </div>

            <div class="col-lg-7">
                <div class="media-frame page-hero-media">
                    <img src="<?= e(asset((string) config('front.images.reservation_hero', 'images/site/lagoon-aerial.jpg'))); ?>" alt="Lagune turquoise vue du ciel">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-block section-block-tight">
    <div class="container">
        <div class="commercial-punch sea-card">
            <div>
                <span class="eyebrow">Inclus dans la journée</span>
                <h2>Barbecue, sono, glacière et tapis flottant inclus.</h2>
                <p>Jusqu’à 9 personnes à bord — une journée en mer à moins de 35 € par personne.</p>
            </div>
            <span class="commercial-punch__badge">09h30 - 16h00</span>
        </div>
    </div>
</section>

<section class="section-block reservation-steps-section">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($reservationSteps as $index => $step): ?>
                <div class="col-md-4">
                    <article class="step-card sea-card h-100">
                        <span class="step-number"><?= e(sprintf('%02d', $index + 1)); ?></span>
                        <p><?= e((string) $step); ?></p>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <div class="row g-4">
            <div class="col-12">
                <div class="sea-card section-shell reservation-form-card">
                    <span class="eyebrow">Votre demande</span>
                    <h2 class="section-title section-title-sm">Choisissez votre journée en mer.</h2>
                    <p class="section-copy mb-0">Le parcours est volontairement simple : choix d’une date disponible, sélection du bateau libre ce jour-là, puis envoi de votre demande. Chaque réservation correspond à une journée complète avec des horaires fixes : <strong>09:30 -> 16:00</strong>.</p>

                    <?php if ($formErrors !== []): ?>
                        <div class="reservation-errors" role="alert">
                            <strong>Informations à vérifier</strong>
                            <ul>
                                <?php foreach ($formErrors as $error): ?>
                                    <li><?= e((string) $error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="/reservation" class="row g-3 mt-1">
                        <?= csrf_field(); ?>

                        <div class="col-12">
                            <div class="form-section-label">Votre journée</div>
                        </div>

                        <div class="col-12">
                            <div
                                class="reservation-picker"
                                data-reservation-picker
                                data-selected-date="<?= e($currentSlotDate); ?>"
                                data-selected-slot-id="<?= e($currentAvailabilityId); ?>"
                                data-selected-boat-id="<?= e($currentBoatId); ?>"
                                data-initial-date="<?= e($currentSlotDate); ?>"
                                data-initial-boat-id="<?= e($currentBoatId); ?>"
                            >
                                <div class="reservation-picker__header">
                                    <div>
                                        <div class="form-section-label mb-2">Disponibilités journée</div>
                                        <h3 class="reservation-picker__title">Choisissez votre date.</h3>
                                        <p class="reservation-picker__subtitle">Une date est disponible dès qu’au moins un bateau actif est libre pour la sortie journée de 09:30 à 16:00. Les journées où tous les bateaux sont réservés ou bloqués ne sont pas sélectionnables.</p>
                                    </div>
                                    <div class="reservation-picker__legend" aria-label="Légende du calendrier">
                                        <span class="reservation-legend-pill is-available">Journée disponible</span>
                                        <span class="reservation-legend-pill is-unavailable">Journée indisponible</span>
                                        <span class="reservation-legend-pill is-past">Journée passée</span>
                                    </div>
                                </div>

                                <div class="reservation-picker__layout">
                                    <section class="reservation-calendar sea-card" aria-labelledby="reservation-calendar-title">
                                        <div class="reservation-calendar__shell section-shell">
                                            <div class="reservation-calendar__toolbar">
                                                <button type="button" class="reservation-calendar__nav" data-calendar-prev aria-label="Mois précédent">‹</button>
                                                <div>
                                                    <p class="reservation-calendar__label">Calendrier</p>
                                                    <h4 id="reservation-calendar-title" class="reservation-calendar__month" data-calendar-month></h4>
                                                </div>
                                                <button type="button" class="reservation-calendar__nav" data-calendar-next aria-label="Mois suivant">›</button>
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

                                            <div class="reservation-calendar__grid" data-calendar-grid></div>
                                        </div>
                                    </section>

                                    <section class="reservation-slots sea-card" aria-labelledby="reservation-slots-title">
                                        <div class="reservation-slots__shell section-shell">
                                            <div class="reservation-slots__head">
                                                <div>
                                                    <p class="reservation-calendar__label">Date choisie</p>
                                                    <h4 id="reservation-slots-title" class="reservation-slots__title" data-slots-title>Choisissez une date</h4>
                                                </div>
                                                <div class="reservation-slots__summary" data-slots-summary>Choisissez une date disponible pour afficher les bateaux libres ce jour-là.</div>
                                            </div>

                                            <div class="reservation-slots__list reservation-boat-options" data-boats-list role="listbox" aria-label="Bateaux disponibles à sélectionner"></div>

                                            <div class="reservation-selection-summary" data-selection-summary>
                                                <p class="reservation-selection-summary__eyebrow">Votre journée</p>
                                                <strong data-selection-label>Aucune journée choisie</strong>
                                                <span data-selection-detail>Le bouton d’envoi s’active dès qu’une date et un bateau disponible sont sélectionnés.</span>
                                            </div>
                                        </div>
                                    </section>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" id="boat_id" name="boat_id" value="<?= e($currentBoatId); ?>" required>
                        <input type="hidden" id="slot_date" name="slot_date" value="<?= e($currentSlotDate); ?>" required>
                        <input type="hidden" id="availability_id" name="availability_id" value="<?= e($currentAvailabilityId); ?>" required>
                        <input type="hidden" id="start_time" name="start_time" value="<?= e($currentStartTime); ?>" required>
                        <input type="hidden" id="end_time" name="end_time" value="<?= e($currentEndTime); ?>" required>

                        <div class="col-md-6">
                            <label class="field-label" for="participants_count">Participants *</label>
                            <input type="number" min="1" id="participants_count" name="participants_count" value="<?= e((string) old('participants_count', '1')); ?>" required>
                            <p class="section-copy mb-0" data-participants-help style="font-size: 0.95rem;">Choisissez un bateau pour ajuster la capacité maximale.</p>
                        </div>

                        <div class="col-md-6 reservation-payment-field">
                            <label class="field-label" for="requested_payment_method">Moyen de paiement demandé *</label>
                            <select id="requested_payment_method" name="requested_payment_method" required>
                                <option value="">Choisir un moyen de paiement</option>
                                <option value="bank_transfer" <?= old('requested_payment_method', '') === 'bank_transfer' ? 'selected' : ''; ?>>Virement bancaire</option>
                                <option value="sumup_link" <?= old('requested_payment_method', '') === 'sumup_link' ? 'selected' : ''; ?>>Lien SumUp</option>
                            </select>
                            <p class="section-copy mb-0" style="font-size: 0.95rem;">Aucun paiement n’est validé automatiquement : l’équipe confirme la réservation après réception.</p>
                        </div>

                        <div class="col-12">
                            <div class="form-section-label">Vos coordonnées</div>
                        </div>

                        <div class="col-md-6">
                            <label class="field-label" for="first_name">Prénom *</label>
                            <input type="text" id="first_name" name="first_name" maxlength="100" value="<?= e((string) old('first_name', '')); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="field-label" for="last_name">Nom *</label>
                            <input type="text" id="last_name" name="last_name" maxlength="100" value="<?= e((string) old('last_name', '')); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="field-label" for="email">Email *</label>
                            <input type="email" id="email" name="email" maxlength="190" value="<?= e((string) old('email', '')); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="field-label" for="phone">Téléphone *</label>
                            <input type="text" id="phone" name="phone" maxlength="30" value="<?= e((string) old('phone', '')); ?>" required>
                        </div>

                        <div class="col-12">
                            <label class="field-label" for="country">Pays</label>
                            <input type="text" id="country" name="country" maxlength="100" value="<?= e((string) old('country', '')); ?>">
                        </div>

                        <div class="col-12">
                            <label class="field-label" for="special_requests">Demandes particulières</label>
                            <textarea id="special_requests" name="special_requests" rows="5" maxlength="2000"><?= e((string) old('special_requests', '')); ?></textarea>
                            <p class="section-copy mb-0" style="font-size: 0.95rem;">Si besoin, précisez ici vos attentes pour la journée. Le système rattache automatiquement la disponibilité correspondante lors de l’envoi.</p>
                        </div>

                        <div class="col-12">
                            <?php
                            $context = 'reservation';
                            $consentField = 'privacy_consent';
                            $isChecked = old('privacy_consent', '') === '1';
                            require VIEW_PATH . '/front/partials/rgpd_notice.php';
                            ?>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-dark btn-lg rounded-pill px-4 reservation-submit" data-reservation-submit disabled>Envoyer ma demande de réservation</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-12">
                <div class="sea-card section-shell mb-4">
                    <span class="eyebrow">Choix du bateau</span>
                    <div class="selected-boat-card">
                        <div class="media-frame selected-boat-media">
                            <img src="<?= e((string) $currentBoatMedia['src']); ?>" alt="<?= e((string) $currentBoatMedia['alt']); ?>">
                        </div>
                        <div class="selected-boat-copy">
                            <h3><?= e((string) ($currentBoat['name'] ?? 'Choisissez un bateau dans le formulaire')); ?></h3>
                            <?php if ($currentBoat !== null): ?>
                                <div class="boat-meta" style="margin: 0 0 0.85rem;">
                                    <span class="meta-pill"><i class="bi bi-people"></i><?= e((string) $currentBoat['capacity']); ?> personnes</span>
                                    <span class="meta-pill"><i class="bi bi-clock"></i>09:30 -> 16:00</span>
                                </div>
                            <?php endif; ?>
                            <p><?= e((string) ($currentBoat['short_description'] ?? 'Après avoir choisi une date, les bateaux disponibles ce jour-là apparaissent directement dans le formulaire.')); ?></p>
                        </div>
                    </div>
                </div>

                <div class="sea-card section-shell mb-4">
                    <span class="eyebrow">Calendrier</span>
                    <h2 class="section-title section-title-sm">Comprendre les journées affichées.</h2>
                    <div class="reservation-side-note">
                        <p>Le calendrier se base sur les journées réellement ouvertes dans le back-office, tous bateaux actifs confondus.</p>
                        <p>Une date reste disponible tant qu’au moins un bateau est libre. Après sélection de la date, seuls les bateaux disponibles ce jour-là sont proposés.</p>
                    </div>
                </div>

                <div class="sea-card section-shell">
                    <span class="eyebrow">Bon à savoir</span>
                    <ul class="info-list">
                        <?php foreach ($reservationNotes as $note): ?>
                            <li><?= e((string) $note); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<script id="reservation-calendar-data" type="application/json">
<?= json_encode(
	    [
	        'today' => (string) ($reservationCalendarConfig['today'] ?? date('Y-m-d')),
	        'locale' => (string) ($reservationCalendarConfig['locale'] ?? 'fr-FR'),
	        'monthStart' => $currentSlotDate !== '' ? substr($currentSlotDate, 0, 7) . '-01' : (string) ($reservationCalendarConfig['monthStart'] ?? date('Y-m-01')),
	        'endpoint' => (string) ($reservationCalendarConfig['endpoint'] ?? '/reservation/availabilities'),
	        'datesEndpoint' => (string) ($reservationCalendarConfig['datesEndpoint'] ?? '/reservation/availability-dates'),
	        'boatsEndpoint' => (string) ($reservationCalendarConfig['boatsEndpoint'] ?? '/reservation/available-boats'),
	    ],
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT
); ?>
</script>

<?php require VIEW_PATH . '/front/partials/footer.php'; ?>
