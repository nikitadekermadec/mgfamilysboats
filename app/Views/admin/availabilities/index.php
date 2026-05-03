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
$detailsJson = json_encode($dayDetails ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$detailsJson = is_string($detailsJson) ? $detailsJson : '{}';
$csrfTokenName = (string) config('app.csrf_token_name', '_csrf_token');
$csrfToken = csrf_token();
?>

<style>
    .admin-calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 0.45rem;
    }

    .admin-calendar-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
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
    }

    .admin-calendar-day.is-outside {
        opacity: 0.38;
    }

    .admin-calendar-day.is-selected {
        border-color: var(--admin-primary);
        background: var(--admin-primary-soft);
        box-shadow: inset 0 0 0 2px var(--admin-primary);
    }

    .admin-calendar-day.is-clickable {
        cursor: pointer;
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
        border-radius: 0.9rem;
        background: var(--admin-surface-soft);
    }

    .admin-boat-choice-list {
        display: grid;
        gap: 0.55rem;
        margin-top: 0.7rem;
    }

    .admin-boat-choice {
        display: grid;
        grid-template-columns: auto minmax(0, 1fr) auto;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 0.85rem;
        border: 1px solid var(--admin-border);
        border-radius: 0.75rem;
        background: var(--admin-surface-soft);
    }

    .admin-boat-choice input {
        margin: 0;
    }

    .admin-boat-choice-status {
        color: var(--admin-text-soft);
        font-size: 0.86rem;
        text-align: right;
    }

    .admin-day-detail-row {
        display: grid;
        gap: 0.45rem;
        padding: 0.85rem 0;
        border-bottom: 1px solid var(--admin-border);
    }

    .admin-day-detail-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        align-items: center;
    }

    @media (max-width: 760px) {
        .admin-calendar-grid {
            gap: 0.28rem;
        }

        .admin-calendar-day {
            min-height: 5.4rem;
            padding: 0.45rem;
        }

        .admin-boat-choice {
            grid-template-columns: auto 1fr;
        }

        .admin-boat-choice-status {
            grid-column: 2;
            text-align: left;
        }
    }
</style>

<section class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Calendrier</h1>
        <p class="admin-page-subtitle">Gérez les journées ouvertes, bloquées ou réservées pour chaque bateau. Une disponibilité correspond toujours à une journée complète de 09:00 à 16:00.</p>
    </div>
</section>

<section class="admin-card">
    <div class="admin-calendar-toolbar">
        <div>
            <h2 class="admin-card-title">Programmer le calendrier</h2>
            <p class="admin-card-subtitle">Sélectionnez les jours à ouvrir ou bloquer, puis choisissez les bateaux concernés.</p>
        </div>
        <div class="admin-calendar-actions" style="margin-top: 0;">
            <a class="admin-btn-secondary" href="/admin/availabilities?month=<?= e((string) $previousMonth); ?>&boat_id=<?= e((string) $selectedBoatId); ?>">Mois précédent</a>
            <a class="admin-btn-secondary" href="/admin/availabilities?month=<?= e((string) $nextMonth); ?>&boat_id=<?= e((string) $selectedBoatId); ?>">Mois suivant</a>
        </div>
    </div>

    <h3 class="admin-calendar-month-title"><?= e($monthLabel); ?></h3>

    <form method="post" action="/admin/availabilities" style="display: grid; gap: 1rem; margin-top: 1rem;">
        <?= csrf_field(); ?>
        <input type="hidden" name="mode" value="selected_dates">
        <input type="hidden" name="return_month" value="<?= e((string) $currentMonth); ?>">
        <input type="hidden" name="return_boat_id" value="<?= e((string) $selectedBoatId); ?>">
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
                    ?>
                    <label class="admin-boat-choice">
                        <input type="checkbox" name="boat_ids[]" value="<?= e((string) $boat['id']); ?>">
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
</section>

<section class="admin-card">
    <div class="admin-calendar-toolbar">
        <div>
            <h2 class="admin-card-title">Lire le calendrier</h2>
            <p class="admin-card-subtitle">Comprenez l’état du planning et agissez sur un jour précis.</p>
        </div>
        <div class="admin-calendar-actions" style="margin-top: 0;">
            <a class="admin-btn-secondary" href="/admin/availabilities?month=<?= e((string) $previousMonth); ?>&boat_id=<?= e((string) $selectedBoatId); ?>">Mois précédent</a>
            <a class="admin-btn-secondary" href="/admin/availabilities?month=<?= e((string) $nextMonth); ?>&boat_id=<?= e((string) $selectedBoatId); ?>">Mois suivant</a>
        </div>
    </div>

    <h3 class="admin-calendar-month-title"><?= e($monthLabel); ?></h3>

    <form method="get" action="/admin/availabilities" class="admin-form-grid" style="margin-bottom: 1rem;">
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
                                            <select name="status">
                                                <option value="available" <?= $selectedStatus === 'available' ? 'selected' : ''; ?>>Disponible</option>
                                                <option value="blocked" <?= $selectedStatus === 'blocked' ? 'selected' : ''; ?>>Bloqué</option>
                                            </select>
                                            <input type="text" name="block_reason" value="<?= e((string) ($slot['block_reason'] ?? '')); ?>" placeholder="Raison du blocage">
                                            <button type="submit" class="admin-btn-secondary">Mettre à jour</button>
                                        </form>
                                        <form method="post" action="/admin/availabilities/<?= e((string) $slot['id']); ?>/delete" onsubmit="return confirm('Supprimer cette disponibilité journée ?');">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="return_month" value="<?= e((string) $currentMonth); ?>">
                                            <input type="hidden" name="return_boat_id" value="<?= e((string) $selectedBoatId); ?>">
                                            <button type="submit" class="admin-btn-danger">Supprimer la journée</button>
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
><?= $detailsJson; ?></script>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
