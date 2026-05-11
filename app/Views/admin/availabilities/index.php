<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<?php
$boatsById = [];
foreach ($boats as $boat) {
    $boatsById[(int) $boat['id']] = (string) $boat['name'];
}

$monthDate = $currentMonthDate instanceof DateTimeImmutable ? $currentMonthDate : new DateTimeImmutable('first day of this month');
$monthStart = $monthDate->format('Y-m-01');
$monthNames = [
    '01' => 'Janvier',
    '02' => 'Février',
    '03' => 'Mars',
    '04' => 'Avril',
    '05' => 'Mai',
    '06' => 'Juin',
    '07' => 'Juillet',
    '08' => 'Août',
    '09' => 'Septembre',
    '10' => 'Octobre',
    '11' => 'Novembre',
    '12' => 'Décembre',
];
$monthLabel = ($monthNames[$monthDate->format('m')] ?? $monthDate->format('m')) . ' ' . $monthDate->format('Y');
$selectedBoatId = (int) ($selectedBoatId ?? 0);
$weekdayLabels = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
$firstDay = new DateTimeImmutable($monthStart);
$startOffset = ((int) $firstDay->format('N')) - 1;
$daysInMonth = (int) $firstDay->format('t');
$totalCells = (int) ceil(($startOffset + $daysInMonth) / 7) * 7;
$gridStart = $firstDay->modify('-' . $startOffset . ' days');
$selectedDate = (string) ($selectedDate ?? '');
$initialSelectedDates = is_array($initialSelectedDates ?? null) ? $initialSelectedDates : [];
$assetUrl = static function (string $path): string {
    $path = ltrim($path, '/');

    if ($path === '') {
        return '';
    }

    return str_starts_with($path, 'http') ? $path : url($path);
};
$adminCalendarUrl = static function (string $month, int $boatId, string $selectedDate = ''): string {
    $query = ['month' => $month];

    if ($boatId > 0) {
        $query['boat_id'] = (string) $boatId;
    }

    if ($selectedDate !== '') {
        $query['selected_date'] = $selectedDate;
    }

    return '/admin/availabilities?' . http_build_query($query);
};
$normalizedDayDetails = [];
foreach (($dayDetails ?? []) as $date => $details) {
    $normalizedDayDetails[$date] = [];
    foreach ((array) $details as $detail) {
        $coverPath = (string) ($detail['boat_cover_image'] ?? '');
        $detail['boat_cover_url'] = $assetUrl($coverPath);
        $normalizedDayDetails[$date][] = $detail;
    }
}
$detailsJson = json_encode($normalizedDayDetails, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$detailsJson = is_string($detailsJson) ? $detailsJson : '{}';
$initialSelectedDatesJson = json_encode($initialSelectedDates, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$initialSelectedDatesJson = is_string($initialSelectedDatesJson) ? $initialSelectedDatesJson : '[]';
$csrfTokenName = (string) config('app.csrf_token_name', '_csrf_token');
$csrfToken = csrf_token();
?>

<style>
    .admin-calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 0.45rem;
        max-width: 100%;
    }

    .admin-calendar-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        margin: 1rem 0;
    }

    .admin-calendar-month-title {
        margin: 0;
        font-size: 1.45rem;
        line-height: 1.15;
    }

    .admin-calendar-weekday {
        color: var(--admin-text-soft);
        font-size: 0.78rem;
        font-weight: 700;
        text-align: center;
        text-transform: uppercase;
    }

    .admin-calendar-day {
        min-height: 6.4rem;
        padding: 0.65rem;
        border: 1px solid var(--admin-border);
        border-radius: 0.75rem;
        background: #fff;
        color: var(--admin-text);
        text-align: left;
        transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }

    .admin-calendar-day.is-outside {
        opacity: 0.38;
    }

    .admin-calendar-day.is-selected {
        border-color: var(--admin-primary);
        background: var(--admin-primary-soft);
        box-shadow: inset 0 0 0 2px var(--admin-primary), var(--admin-shadow);
    }

    .admin-calendar-day.is-clickable {
        cursor: pointer;
    }

    .admin-calendar-day.is-clickable:hover {
        transform: translateY(-1px);
        border-color: var(--admin-border-strong);
        box-shadow: var(--admin-shadow);
    }

    .admin-calendar-day-number {
        display: block;
        font-weight: 800;
        margin-bottom: 0.45rem;
    }

    .admin-calendar-day-lines {
        display: grid;
        gap: 0.18rem;
        color: var(--admin-text-soft);
        font-size: 0.82rem;
        line-height: 1.35;
    }

    .admin-calendar-day-lines span {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .admin-calendar-boat-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 0.25rem;
        margin-top: 0.35rem;
    }

    .admin-calendar-boat-chip {
        max-width: 100%;
        padding: 0.16rem 0.38rem;
        border-radius: 999px;
        background: var(--admin-surface-soft);
        color: var(--admin-text);
        font-size: 0.72rem;
        font-weight: 700;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .admin-calendar-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
        margin-top: 0.9rem;
    }

    .admin-calendar-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 0.55rem;
        margin-top: 0.9rem;
        color: var(--admin-text-soft);
        font-size: 0.9rem;
    }

    .admin-day-details {
        margin-top: 1rem;
        padding: 1rem;
        border: 1px solid var(--admin-border);
        border-radius: 1rem;
        background: linear-gradient(180deg, #fff 0%, var(--admin-surface-soft) 100%);
    }

    .admin-boat-choice-list {
        display: grid;
        gap: 0.55rem;
        margin-top: 0.7rem;
    }

    .admin-boat-choice {
        display: grid;
        grid-template-columns: auto 3rem minmax(0, 1fr) auto;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 0.85rem;
        border: 1px solid var(--admin-border);
        border-radius: 0.9rem;
        background: #fff;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.035);
    }

    .admin-boat-choice input {
        margin: 0;
    }

    .admin-boat-choice-status {
        color: var(--admin-text-soft);
        font-size: 0.86rem;
        text-align: right;
    }

    .admin-boat-thumb {
        width: 3rem;
        height: 2.25rem;
        border-radius: 0.55rem;
        background: linear-gradient(135deg, #edf2f7, #dbe5ee);
        color: var(--admin-text-soft);
        display: grid;
        place-items: center;
        font-size: 1.1rem;
        font-weight: 800;
        overflow: hidden;
    }

    .admin-boat-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .admin-bulk-summary {
        padding: 0.85rem 1rem;
        border: 1px solid var(--admin-border);
        border-radius: 0.95rem;
        background: linear-gradient(180deg, #fff 0%, var(--admin-primary-soft) 100%);
        color: var(--admin-text);
        font-weight: 700;
    }

    .admin-priority-block-panel {
        display: none;
        padding: 1rem;
        border: 1px solid #fca5a5;
        border-left: 6px solid var(--admin-danger);
        border-radius: 0.95rem;
        background: linear-gradient(180deg, #fff 0%, #fef2f2 100%);
        color: #7f1d1d;
        box-shadow: 0 14px 32px rgba(185, 28, 28, 0.1);
    }

    .admin-priority-block-panel.is-visible {
        display: grid;
        gap: 0.9rem;
    }

    .admin-priority-block-list {
        display: grid;
        gap: 0.55rem;
        max-height: 22rem;
        overflow: auto;
    }

    .admin-priority-block-item {
        padding: 0.75rem;
        border: 1px solid #fecaca;
        border-radius: 0.75rem;
        background: #fff;
    }

    .admin-priority-block-panel textarea,
    .admin-priority-block-panel input[type="text"] {
        width: 100%;
        min-height: 2.7rem;
        padding: 0.75rem 0.85rem;
        border-radius: 0.8rem;
        border: 1px solid #fca5a5;
        background: #fff;
        color: var(--admin-text);
    }

    .admin-priority-block-panel textarea {
        min-height: 7rem;
        resize: vertical;
    }

    .admin-day-detail-row {
        display: grid;
        grid-template-columns: 4.5rem minmax(0, 1fr);
        gap: 0.75rem;
        padding: 0.85rem;
        border: 1px solid var(--admin-border);
        border-radius: 0.95rem;
        background: #fff;
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
    }

    .admin-day-detail-content {
        display: grid;
        gap: 0.45rem;
    }

    .admin-day-detail-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        align-items: center;
    }

    @media (max-width: 760px) {
        .admin-calendar-grid {
            grid-template-columns: repeat(7, minmax(4.25rem, 1fr));
            gap: 0.28rem;
            overflow-x: auto;
            padding-bottom: 0.25rem;
            scrollbar-width: thin;
            scrollbar-color: var(--admin-border-strong) transparent;
        }

        .admin-calendar-toolbar {
            align-items: stretch;
            flex-direction: column;
        }

        .admin-calendar-actions {
            gap: 0.45rem;
        }

        .admin-calendar-actions > * {
            flex: 1 1 auto;
        }

        .admin-calendar-day {
            min-height: 5.4rem;
            padding: 0.45rem;
            border-radius: 0.65rem;
        }

        .admin-calendar-weekday {
            font-size: 0.68rem;
        }

        .admin-calendar-day-lines {
            font-size: 0.68rem;
            line-height: 1.25;
        }

        .admin-calendar-boat-chip {
            max-width: 3.7rem;
            padding-inline: 0.3rem;
        }

        .admin-boat-choice {
            grid-template-columns: auto 3rem 1fr;
        }

        .admin-boat-choice-status {
            grid-column: 3;
            text-align: left;
        }

        .admin-day-detail-row {
            grid-template-columns: 3.5rem minmax(0, 1fr);
        }
    }
</style>

<section class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Calendrier</h1>
        <p class="admin-page-subtitle">Gérez les journées ouvertes, bloquées ou réservées pour chaque bateau. Une disponibilité correspond toujours à une journée complète de 09:30 à 16:00.</p>
    </div>
</section>

<section class="admin-card">
    <div class="admin-calendar-toolbar">
        <div>
            <h2 class="admin-card-title">Programmer le calendrier</h2>
            <p class="admin-card-subtitle">Sélectionnez les jours à ouvrir ou bloquer, puis choisissez les bateaux concernés.</p>
        </div>
        <div class="admin-calendar-actions" style="margin-top: 0;">
            <a class="admin-btn-secondary" data-admin-month-nav href="<?= e($adminCalendarUrl((string) $previousMonth, $selectedBoatId, $selectedDate)); ?>">Mois précédent</a>
            <a class="admin-btn-secondary" data-admin-month-nav href="<?= e($adminCalendarUrl((string) $nextMonth, $selectedBoatId, $selectedDate)); ?>">Mois suivant</a>
        </div>
    </div>

    <h3 class="admin-calendar-month-title"><?= e($monthLabel); ?></h3>

    <form method="post" action="/admin/availabilities" data-admin-bulk-form style="display: grid; gap: 1rem; margin-top: 1rem;">
        <?= csrf_field(); ?>
        <input type="hidden" name="mode" value="selected_dates">
        <input type="hidden" name="return_month" value="<?= e((string) $currentMonth); ?>">
        <input type="hidden" name="return_boat_id" value="<?= e((string) $selectedBoatId); ?>">
        <input type="hidden" name="return_selected_date" data-admin-return-selected-date value="<?= e($selectedDate); ?>">
        <div data-admin-selected-dates></div>

        <div class="admin-calendar-grid" aria-hidden="true">
            <?php foreach ($weekdayLabels as $weekday): ?>
                <div class="admin-calendar-weekday"><?= e($weekday); ?></div>
            <?php endforeach; ?>
        </div>

        <div class="admin-calendar-grid" data-admin-create-calendar>
            <?php for ($cell = 0; $cell < $totalCells; $cell++): ?>
                <?php
                $day = $gridStart->modify('+' . $cell . ' days');
                $date = $day->format('Y-m-d');
                $isCurrentMonth = $day->format('Y-m') === (string) $currentMonth;
                ?>
                <button
                    type="button"
                    class="admin-calendar-day admin-calendar-day-create <?= $isCurrentMonth ? 'is-clickable' : 'is-outside'; ?>"
                    data-admin-create-date="<?= e($date); ?>"
                    <?= $isCurrentMonth ? '' : 'disabled'; ?>
                >
                    <span class="admin-calendar-day-number"><?= e($day->format('d')); ?></span>
                    <span class="admin-calendar-day-lines">
                        <span><?= $isCurrentMonth ? 'Cliquer pour sélectionner' : 'Hors mois'; ?></span>
                    </span>
                </button>
            <?php endfor; ?>
        </div>

        <div class="admin-calendar-actions">
            <button type="button" class="admin-btn-secondary" data-admin-select-month>Tout le mois</button>
            <button type="button" class="admin-btn-secondary" data-admin-clear-dates>Effacer la sélection</button>
            <span class="admin-cell-meta" data-admin-selected-count>0 jour sélectionné</span>
        </div>

        <div class="admin-bulk-summary" data-admin-bulk-summary>
            Sélectionnez des jours et des bateaux pour préparer une action en masse.
        </div>

        <div>
            <div class="admin-cell-title">Bateaux concernés</div>
            <p class="admin-cell-meta">Les bateaux masqués ou en maintenance sont ignorés automatiquement et comptés dans le résumé.</p>
            <div class="admin-boat-choice-list">
                <?php foreach ($boats as $boat): ?>
                    <?php
                    $boatStatus = (string) ($boat['status'] ?? 'active');
                    $boatStatusLabel = match ($boatStatus) {
                        'active' => 'Disponible côté site',
                        'maintenance' => 'En maintenance',
                        'inactive' => 'Masqué du site',
                        default => $boatStatus,
                    };
                    $boatCoverUrl = $assetUrl((string) ($boat['cover_image'] ?? ''));
                    ?>
                    <label class="admin-boat-choice">
                        <input type="checkbox" name="boat_ids[]" value="<?= e((string) $boat['id']); ?>" data-admin-boat-checkbox>
                        <span class="admin-boat-thumb" aria-hidden="true">
                            <?php if ($boatCoverUrl !== ''): ?>
                                <img src="<?= e($boatCoverUrl); ?>" alt="">
                            <?php endif; ?>
                        </span>
                        <span><?= e((string) $boat['name']); ?></span>
                        <span class="admin-boat-choice-status"><?= e($boatStatusLabel); ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="admin-form-grid">
            <label>
                Statut
                <select name="status" required data-admin-status-select>
                    <option value="available">Disponible</option>
                    <option value="blocked">Bloqué</option>
                </select>
            </label>
            <label data-admin-block-reason-field>
                Raison du blocage
                <input type="text" name="block_reason" placeholder="Obligatoire si statut bloqué">
            </label>
        </div>

        <button type="submit" class="admin-btn-primary">Appliquer aux jours sélectionnés</button>
    </form>

    <form method="post" action="/admin/availabilities/priority-block" data-admin-priority-block-form class="admin-priority-block-panel" style="margin-top: 1rem;">
        <?= csrf_field(); ?>
        <input type="hidden" name="return_month" value="<?= e((string) $currentMonth); ?>">
        <input type="hidden" name="return_boat_id" value="<?= e((string) $selectedBoatId); ?>">
        <input type="hidden" name="return_selected_date" value="<?= e($selectedDate); ?>">
        <div data-admin-priority-selected-dates></div>
        <div data-admin-priority-boat-ids></div>

        <div>
            <h3 class="admin-card-title">Blocage prioritaire avec annulation client</h3>
            <p class="admin-card-subtitle" style="color: #7f1d1d;">Attention : cette action va bloquer un ou plusieurs bateaux déjà réservés. Les réservations client concernées seront annulées pour raison de sécurité ou d’indisponibilité. Si un paiement a déjà été effectué, un remboursement devra être prévu.</p>
        </div>

        <div class="admin-bulk-summary" data-admin-priority-summary>
            Aucune réservation impactée détectée pour le moment.
        </div>

        <div class="admin-priority-block-list" data-admin-priority-list></div>

        <label>
            Motif du blocage
            <input type="text" name="block_reason" data-admin-priority-block-reason placeholder="Sécurité, météo, panne, maintenance..." required>
        </label>

        <label>
            Message client obligatoire
            <textarea name="client_message" required>Bonjour,
Nous sommes désolés, votre réservation doit être annulée pour des raisons de sécurité / indisponibilité du bateau.
Si un paiement a déjà été effectué, un remboursement sera organisé.
Merci pour votre compréhension.</textarea>
        </label>

        <label class="admin-boat-choice" style="grid-template-columns: auto minmax(0, 1fr); background: #fff;">
            <input type="checkbox" name="priority_acknowledgement" value="1" required>
            <span>Je comprends que cette action annule les réservations client listées et nécessite d’informer/rembourser les clients concernés si besoin.</span>
        </label>

        <button type="submit" class="admin-btn-danger">Bloquer en priorité et annuler les réservations listées</button>
    </form>
</section>

<section class="admin-card">
    <div class="admin-calendar-toolbar">
        <div>
            <h2 class="admin-card-title">Lire le calendrier</h2>
            <p class="admin-card-subtitle">Comprenez l’état du planning et agissez sur un jour précis.</p>
        </div>
        <div class="admin-calendar-actions" style="margin-top: 0;">
            <a class="admin-btn-secondary" data-admin-month-nav href="<?= e($adminCalendarUrl((string) $previousMonth, $selectedBoatId, $selectedDate)); ?>">Mois précédent</a>
            <a class="admin-btn-secondary" data-admin-month-nav href="<?= e($adminCalendarUrl((string) $nextMonth, $selectedBoatId, $selectedDate)); ?>">Mois suivant</a>
        </div>
    </div>

    <h3 class="admin-calendar-month-title"><?= e($monthLabel); ?></h3>

    <form method="get" action="/admin/availabilities" class="admin-form-grid" data-admin-filter-form style="margin-bottom: 1rem;">
        <label>
            Mois
            <input type="month" name="month" value="<?= e((string) $currentMonth); ?>">
        </label>
        <label>
            Bateau
            <select name="boat_id">
                <option value="0">Tous les bateaux</option>
                <?php foreach ($boats as $boat): ?>
                    <option value="<?= e((string) $boat['id']); ?>" <?= (int) $boat['id'] === $selectedBoatId ? 'selected' : ''; ?>><?= e((string) $boat['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit" class="admin-btn-primary">Afficher</button>
    </form>

    <div class="admin-calendar-grid" aria-hidden="true">
        <?php foreach ($weekdayLabels as $weekday): ?>
            <div class="admin-calendar-weekday"><?= e($weekday); ?></div>
        <?php endforeach; ?>
    </div>

    <div class="admin-calendar-grid" data-admin-read-calendar>
        <?php for ($cell = 0; $cell < $totalCells; $cell++): ?>
            <?php
            $day = $gridStart->modify('+' . $cell . ' days');
            $date = $day->format('Y-m-d');
            $isCurrentMonth = $day->format('Y-m') === (string) $currentMonth;
            $summary = $calendarDays[$date] ?? null;
            ?>
            <button
                type="button"
                class="admin-calendar-day admin-calendar-day-read <?= $isCurrentMonth ? 'is-clickable' : 'is-outside'; ?>"
                data-admin-read-date="<?= e($date); ?>"
                <?= $isCurrentMonth ? '' : 'disabled'; ?>
            >
                <span class="admin-calendar-day-number"><?= e($day->format('d')); ?></span>
                <span class="admin-calendar-day-lines">
                    <?php if (!$isCurrentMonth): ?>
                        <span>Hors mois</span>
                    <?php elseif ($selectedBoatId > 0): ?>
                        <span><?= e((string) ($summary['label'] ?? 'Non publié')); ?></span>
                    <?php else: ?>
                        <span>Disponible : <?= e((string) ($summary['available'] ?? 0)); ?></span>
                        <span>Réservé : <?= e((string) ($summary['reserved'] ?? 0)); ?></span>
                        <span>Bloqué : <?= e((string) ($summary['blocked'] ?? 0)); ?></span>
                        <?php if (!empty($summary['boat_names']) && is_array($summary['boat_names'])): ?>
                            <span class="admin-calendar-boat-chips">
                                <?php foreach ($summary['boat_names'] as $boatName): ?>
                                    <span class="admin-calendar-boat-chip"><?= e((string) $boatName); ?></span>
                                <?php endforeach; ?>
                                <?php if ((int) ($summary['boat_total'] ?? 0) > count($summary['boat_names'])): ?>
                                    <span class="admin-calendar-boat-chip">+<?= e((string) ((int) $summary['boat_total'] - count($summary['boat_names']))); ?></span>
                                <?php endif; ?>
                            </span>
                        <?php endif; ?>
                    <?php endif; ?>
                </span>
            </button>
        <?php endfor; ?>
    </div>

    <div class="admin-calendar-legend">
        <span>Disponible = publié côté réservation</span>
        <span>Réservé = verrouillé par le système</span>
        <span>Bloqué = fermé manuellement</span>
        <span>Non publié = aucune disponibilité créée</span>
    </div>

    <div class="admin-day-details">
        <h3 class="admin-card-title" data-admin-day-details-title>Détails du jour</h3>
        <div class="admin-card-subtitle" data-admin-day-details-body>Cliquez sur un jour du calendrier pour afficher les bateaux concernés.</div>
    </div>
</section>

<details class="admin-card">
    <summary class="admin-card-title" style="cursor: pointer;">Détails techniques</summary>
    <p class="admin-card-subtitle">Vue détaillée conservée pour les actions fines. Elle n’est plus l’interface principale du calendrier.</p>

    <?php if (!empty($availabilities)): ?>
        <section class="admin-table-card" style="margin-top: 1rem;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Bateau</th>
                        <th>Journée</th>
                        <th>Heures</th>
                        <th>Statut</th>
                        <th>Gestion admin</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($availabilities as $slot): ?>
                        <?php $isReserved = $slot['status'] === 'reserved'; ?>
                        <?php $selectedStatus = in_array($slot['status'], ['blocked', 'unavailable'], true) ? 'blocked' : 'available'; ?>
                        <tr>
                            <td>
                                <div class="admin-cell-title"><?= e($boatsById[(int) $slot['boat_id']] ?? ('#' . (string) $slot['boat_id'])); ?></div>
                                <span class="admin-cell-meta">Une ligne = un bateau, une date, une journée.</span>
                            </td>
                            <td>
                                <div class="admin-cell-title"><?= e((string) $slot['date']); ?></div>
                            </td>
                            <td>
                                <div class="admin-cell-title"><?= e((string) $slot['start_time']); ?> -> <?= e((string) $slot['end_time']); ?></div>
                                <span class="admin-cell-meta">Journée complète fixe</span>
                            </td>
                            <td>
                                <?php $status = $slot['status']; $label = $slot['status']; require VIEW_PATH . '/components/status_badge.php'; ?>
                                <?php if (!empty($slot['block_reason']) && in_array($slot['status'], ['blocked', 'unavailable'], true)): ?>
                                    <span class="admin-table-note">Raison : <?= e((string) $slot['block_reason']); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($isReserved): ?>
                                    <span class="admin-readonly-note">Journée réservée · gérée par le système</span>
                                <?php else: ?>
                                    <div class="admin-stack">
                                        <form method="post" action="/admin/availabilities/<?= e((string) $slot['id']); ?>/update" class="admin-inline-form">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="return_month" value="<?= e((string) $currentMonth); ?>">
                                            <input type="hidden" name="return_boat_id" value="<?= e((string) $selectedBoatId); ?>">
                                            <input type="hidden" name="return_selected_date" value="<?= e($selectedDate); ?>">
                                            <select name="status">
                                                <option value="available" <?= $selectedStatus === 'available' ? 'selected' : ''; ?>>Disponible</option>
                                                <option value="blocked" <?= $selectedStatus === 'blocked' ? 'selected' : ''; ?>>Bloqué</option>
                                            </select>
                                            <input type="text" name="block_reason" value="<?= e((string) ($slot['block_reason'] ?? '')); ?>" placeholder="Raison du blocage">
                                            <button type="submit" class="admin-btn-secondary">Mettre à jour</button>
                                        </form>
                                        <form method="post" action="/admin/availabilities/<?= e((string) $slot['id']); ?>/delete" onsubmit="return confirm('Retirer cette journée du calendrier ? Les journées réservées restent verrouillées par le système.');">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="return_month" value="<?= e((string) $currentMonth); ?>">
                                            <input type="hidden" name="return_boat_id" value="<?= e((string) $selectedBoatId); ?>">
                                            <input type="hidden" name="return_selected_date" value="<?= e($selectedDate); ?>">
                                            <button type="submit" class="admin-btn-danger">Retirer la journée</button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    <?php else: ?>
        <?php $title = 'Aucune journée au calendrier'; $message = 'Ajoutez une première journée disponible ou bloquée.'; require VIEW_PATH . '/components/empty_state.php'; ?>
    <?php endif; ?>
</details>

<script
    id="admin-availability-details-data"
    type="application/json"
    data-csrf-name="<?= e($csrfTokenName); ?>"
    data-csrf-token="<?= e($csrfToken); ?>"
    data-return-month="<?= e((string) $currentMonth); ?>"
    data-return-boat-id="<?= e((string) $selectedBoatId); ?>"
    data-initial-read-date="<?= e($selectedDate); ?>"
    data-initial-selected-dates="<?= e($initialSelectedDatesJson); ?>"
><?= $detailsJson; ?></script>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
