<?php
$sailingHours = is_array($sailingHours ?? null) ? $sailingHours : [
    'label' => (string) site_setting('business_hours', config('front.offer.full_day_hours', '09h30 - 16h00')),
    'start_time' => '09:30',
    'end_time' => '16:00',
];
$sailingHoursLabel = trim((string) ($sailingHours['label'] ?? '09h30 - 16h00'));
$sailingStartTime = trim((string) ($sailingHours['start_time'] ?? '09:30'));
$sailingEndTime = trim((string) ($sailingHours['end_time'] ?? '16:00'));
$pageDescription = t('reservation.hero.subtitle', ['hours' => $sailingHoursLabel]);
$reservationSteps = t_array('reservation.steps');
$reservationNotes = array_merge(
    [t('reservation.notes.first', ['hours' => $sailingHoursLabel])],
    t_array('reservation.notes')
);
$currentBoatId = (string) old('boat_id', $selectedBoatId ? (string) $selectedBoatId : '');
$currentSlotDate = (string) old('slot_date', (string) ($selectedDate ?? ''));
$currentAvailabilityId = (string) old('availability_id', '');
$currentStartTime = (string) old('start_time', $sailingStartTime);
$currentEndTime = (string) old('end_time', $sailingEndTime);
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
    'alt' => t('reservation.boat_choice.empty_title'),
];
$weekdays = t_array('home.weekdays', ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim']);

require VIEW_PATH . '/front/partials/header.php';
$formErrors = flash('form_errors', []);
$formErrors = is_array($formErrors) ? $formErrors : [];
?>

<section class="page-hero reservation-page-hero">
    <div class="container">
        <div class="row g-5 align-items-end">
            <div class="col-lg-5">
                <span class="eyebrow"><?= e(t('reservation.hero.kicker')); ?></span>
                <h1 class="section-title"><?= e(t('reservation.hero.title')); ?></h1>
                <p class="hero-subtitle"><?= e(t('reservation.hero.subtitle', ['hours' => $sailingHoursLabel])); ?></p>
                <p class="section-copy"><?= e(t('reservation.hero.text')); ?></p>
            </div>

            <div class="col-lg-7">
                <div class="media-frame page-hero-media">
                    <img src="<?= e(asset((string) config('front.images.reservation_hero', 'images/site/lagoon-aerial.jpg'))); ?>" alt="<?= e(t('reservation.hero.title')); ?>">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-block section-block-tight">
    <div class="container">
        <div class="commercial-punch sea-card">
            <div>
                <span class="eyebrow"><?= e(t('reservation.punch.kicker')); ?></span>
                <h2><?= e(t('reservation.punch.title')); ?></h2>
                <p><?= e(t('reservation.punch.text')); ?></p>
            </div>
            <span class="commercial-punch__badge"><?= e($sailingHoursLabel); ?></span>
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
                    <span class="eyebrow"><?= e(t('reservation.form.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('reservation.form.title')); ?></h2>
                    <p class="section-copy mb-0"><?= t('reservation.form.text', ['hours' => '<strong>' . e($sailingHoursLabel) . '</strong>']); ?></p>

                    <?php if ($formErrors !== []): ?>
                        <div class="reservation-errors" role="alert">
                            <strong><?= e(t('reservation.errors.title')); ?></strong>
                            <ul>
                                <?php foreach ($formErrors as $error): ?>
                                    <li><?= e((string) $error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="<?= e(localized_path('/reservation')); ?>" class="row g-3 mt-1">
                        <?= csrf_field(); ?>
                        <?= language_field(); ?>

                        <div class="col-12">
                            <div class="form-section-label"><?= e(t('reservation.day.section')); ?></div>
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
                                        <div class="form-section-label mb-2"><?= e(t('reservation.picker.label')); ?></div>
                                        <h3 class="reservation-picker__title"><?= e(t('reservation.picker.title')); ?></h3>
                                        <p class="reservation-picker__subtitle"><?= e(t('reservation.picker.subtitle', ['hours' => $sailingHoursLabel])); ?></p>
                                    </div>
                                    <div class="reservation-picker__legend" aria-label="<?= e(t('common.calendar_legend')); ?>">
                                        <span class="reservation-legend-pill is-available"><?= e(t('home.legend.available')); ?></span>
                                        <span class="reservation-legend-pill is-unavailable"><?= e(t('home.legend.unavailable')); ?></span>
                                        <span class="reservation-legend-pill is-past"><?= e(t('home.legend.past')); ?></span>
                                    </div>
                                </div>

                                <div class="reservation-picker__layout">
                                    <section class="reservation-calendar sea-card" aria-labelledby="reservation-calendar-title">
                                        <div class="reservation-calendar__shell section-shell">
                                            <div class="reservation-calendar__toolbar">
                                                <button type="button" class="reservation-calendar__nav" data-calendar-prev aria-label="<?= e(t('common.previous_month')); ?>">‹</button>
                                                <div>
                                                    <p class="reservation-calendar__label"><?= e(t('home.calendar.label')); ?></p>
                                                    <h4 id="reservation-calendar-title" class="reservation-calendar__month" data-calendar-month></h4>
                                                </div>
                                                <button type="button" class="reservation-calendar__nav" data-calendar-next aria-label="<?= e(t('common.next_month')); ?>">›</button>
                                            </div>

                                            <div class="reservation-calendar__weekdays" aria-hidden="true">
                                                <?php foreach ($weekdays as $weekday): ?>
                                                    <span><?= e((string) $weekday); ?></span>
                                                <?php endforeach; ?>
                                            </div>

                                            <div class="reservation-calendar__grid" data-calendar-grid></div>
                                        </div>
                                    </section>

                                    <section class="reservation-slots sea-card" aria-labelledby="reservation-slots-title">
                                        <div class="reservation-slots__shell section-shell">
                                            <div class="reservation-slots__head">
                                                <div>
                                                    <p class="reservation-calendar__label"><?= e(t('reservation.slots.date_chosen')); ?></p>
                                                    <h4 id="reservation-slots-title" class="reservation-slots__title" data-slots-title><?= e(t('reservation.slots.choose_date')); ?></h4>
                                                </div>
                                                <div class="reservation-slots__summary" data-slots-summary><?= e(t('reservation.slots.summary')); ?></div>
                                            </div>

                                            <div class="reservation-slots__list reservation-boat-options" data-boats-list role="listbox" aria-label="<?= e(t('reservation.boats_aria')); ?>"></div>

                                            <div class="reservation-selection-summary" data-selection-summary>
                                                <p class="reservation-selection-summary__eyebrow"><?= e(t('reservation.selection.eyebrow')); ?></p>
                                                <strong data-selection-label><?= e(t('reservation.selection.empty_label')); ?></strong>
                                                <span data-selection-detail><?= e(t('reservation.selection.empty_detail')); ?></span>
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
                            <label class="field-label" for="participants_count"><?= e(t('reservation.participants')); ?></label>
                            <input type="number" min="1" id="participants_count" name="participants_count" value="<?= e((string) old('participants_count', '1')); ?>" required>
                            <p class="section-copy mb-0" data-participants-help style="font-size: 0.95rem;"><?= e(t('reservation.participants_help')); ?></p>
                        </div>

                        <div class="col-md-6">
                            <div class="reservation-side-note h-100">
                                <p><strong><?= e(t('reservation.payment.title')); ?></strong></p>
                                <p><?= e(t('reservation.payment.text')); ?></p>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-section-label"><?= e(t('reservation.contact.section')); ?></div>
                        </div>

                        <div class="col-md-6">
                            <label class="field-label" for="first_name"><?= e(t('reservation.first_name')); ?></label>
                            <input type="text" id="first_name" name="first_name" maxlength="100" value="<?= e((string) old('first_name', '')); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="field-label" for="last_name"><?= e(t('reservation.last_name')); ?></label>
                            <input type="text" id="last_name" name="last_name" maxlength="100" value="<?= e((string) old('last_name', '')); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="field-label" for="email"><?= e(t('reservation.email')); ?></label>
                            <input type="email" id="email" name="email" maxlength="190" value="<?= e((string) old('email', '')); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="field-label" for="phone"><?= e(t('reservation.phone')); ?></label>
                            <input type="text" id="phone" name="phone" maxlength="30" value="<?= e((string) old('phone', '')); ?>" required>
                        </div>

                        <div class="col-12">
                            <label class="field-label" for="country"><?= e(t('reservation.country')); ?></label>
                            <input type="text" id="country" name="country" maxlength="100" value="<?= e((string) old('country', '')); ?>">
                        </div>

                        <div class="col-12">
                            <label class="field-label" for="special_requests"><?= e(t('reservation.requests')); ?></label>
                            <textarea id="special_requests" name="special_requests" rows="5" maxlength="2000"><?= e((string) old('special_requests', '')); ?></textarea>
                            <p class="section-copy mb-0" style="font-size: 0.95rem;"><?= e(t('reservation.requests_help')); ?></p>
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
                            <button type="submit" class="btn btn-dark btn-lg rounded-pill px-4 reservation-submit" data-reservation-submit disabled><?= e(t('reservation.submit')); ?></button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-12">
                <div class="sea-card section-shell mb-4">
                    <span class="eyebrow"><?= e(t('reservation.boat_choice.kicker')); ?></span>
                    <div class="selected-boat-card">
                        <div class="media-frame selected-boat-media">
                            <img src="<?= e((string) $currentBoatMedia['src']); ?>" alt="<?= e((string) $currentBoatMedia['alt']); ?>">
                        </div>
                        <div class="selected-boat-copy">
                            <h3><?= e((string) ($currentBoat['name'] ?? t('reservation.boat_choice.empty_title'))); ?></h3>
                            <?php if ($currentBoat !== null): ?>
                                <div class="boat-meta" style="margin: 0 0 0.85rem;">
                                    <span class="meta-pill"><i class="bi bi-people"></i><?= e((string) $currentBoat['capacity']); ?> <?= e(((int) $currentBoat['capacity'] > 1) ? t('common.persons') : t('common.person')); ?></span>
                                    <span class="meta-pill"><i class="bi bi-clock"></i><?= e($sailingHoursLabel); ?></span>
                                </div>
                            <?php endif; ?>
                            <?php $selectedBoatDescription = $currentBoat !== null ? localized_boat_field($currentBoat, 'short_description') : ''; ?>
                            <p><?= e($selectedBoatDescription !== '' ? $selectedBoatDescription : t('reservation.boat_choice.empty_text')); ?></p>
                        </div>
                    </div>
                </div>

                <div class="sea-card section-shell mb-4">
                    <span class="eyebrow"><?= e(t('reservation.calendar.kicker')); ?></span>
                    <h2 class="section-title section-title-sm"><?= e(t('reservation.calendar.title')); ?></h2>
                    <div class="reservation-side-note">
                        <p><?= e(t('reservation.calendar.text_1')); ?></p>
                        <p><?= e(t('reservation.calendar.text_2')); ?></p>
                    </div>
                </div>

                <div class="sea-card section-shell">
                    <span class="eyebrow"><?= e(t('reservation.notes.kicker')); ?></span>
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
	        'locale' => (string) (locale_info()['intl'] ?? 'fr-FR'),
	        'monthStart' => $currentSlotDate !== '' ? substr($currentSlotDate, 0, 7) . '-01' : (string) ($reservationCalendarConfig['monthStart'] ?? date('Y-m-01')),
	        'endpoint' => (string) ($reservationCalendarConfig['endpoint'] ?? '/reservation/availabilities'),
	        'datesEndpoint' => (string) ($reservationCalendarConfig['datesEndpoint'] ?? '/reservation/availability-dates'),
	        'boatsEndpoint' => (string) ($reservationCalendarConfig['boatsEndpoint'] ?? '/reservation/available-boats'),
	        'displayHours' => $sailingHoursLabel,
	        'displayStartTime' => $sailingStartTime,
	        'displayEndTime' => $sailingEndTime,
	        'translations' => t_array('js'),
	    ],
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT
); ?>
</script>

<?php require VIEW_PATH . '/front/partials/footer.php'; ?>
