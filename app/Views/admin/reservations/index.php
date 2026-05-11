<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<?php
$monthDate = $currentMonthDate instanceof DateTimeImmutable ? $currentMonthDate : new DateTimeImmutable('first day of this month');
$currentMonth = (string) ($currentMonth ?? $monthDate->format('Y-m'));
$selectedDate = (string) ($selectedDate ?? '');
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
$weekdayLabels = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
$firstDay = new DateTimeImmutable($monthDate->format('Y-m-01'));
$startOffset = ((int) $firstDay->format('N')) - 1;
$daysInMonth = (int) $firstDay->format('t');
$totalCells = (int) ceil(($startOffset + $daysInMonth) / 7) * 7;
$gridStart = $firstDay->modify('-' . $startOffset . ' days');
$csrfTokenName = (string) config('app.csrf_token_name', '_csrf_token');
$csrfToken = csrf_token();
$calendarUrl = static function (string $month, string $selectedDate = ''): string {
    $query = ['month' => $month];

    if ($selectedDate !== '') {
        $query['selected_date'] = $selectedDate;
    }

    return '/admin/reservations?' . http_build_query($query);
};
$returnUrl = static function (string $month, string $selectedDate = ''): string {
    return $selectedDate !== ''
        ? '/admin/reservations?' . http_build_query(['month' => $month, 'selected_date' => $selectedDate])
        : '/admin/reservations?' . http_build_query(['month' => $month]);
};
$statusLabel = static fn (string $status): string => match ($status) {
    'pending' => 'En attente',
    'confirmed' => 'Confirmée',
    'completed' => 'Clôturée',
    'rejected' => 'Refusée',
    'cancelled' => 'Annulée',
    default => $status,
};
$paymentMethodLabel = static fn (?string $method): string => match ((string) $method) {
    'bank_transfer', 'transfer' => 'Virement bancaire',
    'sumup_link' => 'Lien SumUp',
    default => 'Non renseigné',
};
$paymentStatusLabel = static fn (?string $status): string => match ((string) $status) {
    'request_sent' => 'Demande envoyée',
    'paid' => 'Payé',
    'refunded' => 'Remboursé',
    default => 'En attente',
};
$paymentLabel = static function (array $reservation) use ($paymentMethodLabel): string {
    $method = $paymentMethodLabel($reservation['requested_payment_method'] ?? null);

    if (is_numeric($reservation['total_amount'] ?? null)) {
        return $method . ' · ' . number_format((float) $reservation['total_amount'], 0, ',', ' ') . ' ' . (string) ($reservation['currency'] ?? 'EUR');
    }

    return $method;
};
$clientName = static fn (array $reservation): string => trim((string) ($reservation['first_name'] ?? '') . ' ' . (string) ($reservation['last_name'] ?? ''));
$detailsPayload = [];
foreach (($dayReservations ?? []) as $date => $items) {
    $detailsPayload[$date] = [];
    foreach ((array) $items as $reservation) {
        $detailsPayload[$date][] = [
            'id' => (int) $reservation['id'],
            'reference' => (string) ($reservation['reference'] ?? ''),
            'client' => $clientName($reservation),
            'boat' => (string) ($reservation['boat_name'] ?? ''),
            'participants' => (int) ($reservation['participants_count'] ?? 0),
            'status' => (string) ($reservation['status'] ?? ''),
            'status_label' => $statusLabel((string) ($reservation['status'] ?? '')),
            'payment' => $paymentLabel($reservation),
            'payment_status' => $paymentStatusLabel($reservation['payment_status'] ?? null),
        ];
    }
}
$detailsJson = json_encode($detailsPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$detailsJson = is_string($detailsJson) ? $detailsJson : '{}';
?>

<style>
    .admin-reservation-calendar-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        margin: 1rem 0;
    }

    .admin-reservation-month-title {
        margin: 0;
        font-size: 1.45rem;
        line-height: 1.15;
    }

    .admin-reservation-calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 0.45rem;
        max-width: 100%;
    }

    .admin-reservation-weekday {
        color: var(--admin-text-soft);
        font-size: 0.78rem;
        font-weight: 700;
        text-align: center;
        text-transform: uppercase;
    }

    .admin-reservation-day {
        min-height: 7rem;
        padding: 0.65rem;
        border: 1px solid var(--admin-border);
        border-radius: 0.85rem;
        background: #f8fafc;
        color: var(--admin-text);
        text-align: left;
        transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .admin-reservation-day.is-clickable {
        cursor: pointer;
    }

    .admin-reservation-day.is-clickable:hover {
        transform: translateY(-1px);
        border-color: var(--admin-border-strong);
        box-shadow: var(--admin-shadow);
    }

    .admin-reservation-day.is-outside {
        opacity: 0.36;
    }

    .admin-reservation-day.is-selected {
        border-color: var(--admin-primary);
        box-shadow: inset 0 0 0 2px var(--admin-primary), var(--admin-shadow);
    }

    .admin-reservation-day--pending {
        background: var(--admin-warning-soft);
        border-color: #f59e0b;
    }

    .admin-reservation-day--confirmed {
        background: var(--admin-success-soft);
        border-color: #86efac;
    }

    .admin-reservation-day--completed {
        background: #dbeafe;
        border-color: #93c5fd;
    }

    .admin-reservation-day--issue {
        background: var(--admin-danger-soft);
        border-color: #fca5a5;
    }

    .admin-reservation-day-number {
        display: block;
        font-weight: 800;
        margin-bottom: 0.45rem;
    }

    .admin-reservation-day-lines {
        display: grid;
        gap: 0.18rem;
        color: var(--admin-text-soft);
        font-size: 0.82rem;
        line-height: 1.35;
    }

    .admin-reservation-day-lines span {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .admin-status-dots {
        display: flex;
        flex-wrap: wrap;
        gap: 0.25rem;
        margin-top: 0.35rem;
    }

    .admin-status-dot {
        width: 0.55rem;
        height: 0.55rem;
        border-radius: 999px;
        background: #cbd5e1;
    }

    .admin-status-dot--pending {
        background: #f59e0b;
    }

    .admin-status-dot--confirmed {
        background: #16a34a;
    }

    .admin-status-dot--completed {
        background: #2563eb;
    }

    .admin-status-dot--issue {
        background: #dc2626;
    }

    .admin-reservation-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 0.55rem;
        margin-top: 0.9rem;
        color: var(--admin-text-soft);
        font-size: 0.9rem;
    }

    .admin-reservation-boat-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 0.25rem;
        margin-top: 0.35rem;
    }

    .admin-reservation-boat-chip {
        max-width: 100%;
        padding: 0.15rem 0.38rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.72);
        color: var(--admin-text);
        font-size: 0.72rem;
        font-weight: 700;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .admin-reservation-details {
        margin-top: 1rem;
        padding: 1rem;
        border: 1px solid var(--admin-border);
        border-radius: 1rem;
        background: linear-gradient(180deg, #fff 0%, var(--admin-surface-soft) 100%);
    }

    .admin-reservation-detail-list {
        display: grid;
        gap: 0.7rem;
        margin-top: 0.85rem;
    }

    .admin-reservation-detail-row {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 0.75rem;
        align-items: center;
        padding: 0.85rem;
        border: 1px solid var(--admin-border);
        border-radius: 0.95rem;
        background: #fff;
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
    }

    .admin-reservation-detail-row input[type="text"] {
        min-height: 2.6rem;
        padding: 0.7rem 0.85rem;
        border-radius: 0.8rem;
        border: 1px solid var(--admin-border-strong);
        background: #fff;
        color: var(--admin-text);
    }

    .admin-reservation-filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 0.75rem;
        padding: 1rem;
        border-bottom: 1px solid var(--admin-border);
        background: #f8fafc;
    }

    .admin-reservation-filter-grid select,
    .admin-reservation-filter-grid input {
        width: 100%;
        min-height: 2.7rem;
        padding: 0.7rem 0.85rem;
        border-radius: 0.8rem;
        border: 1px solid var(--admin-border-strong);
        background: #fff;
        color: var(--admin-text);
    }

    @media (max-width: 760px) {
        .admin-reservation-calendar-grid {
            grid-template-columns: repeat(7, minmax(4.25rem, 1fr));
            gap: 0.28rem;
            overflow-x: auto;
            padding-bottom: 0.25rem;
            scrollbar-width: thin;
            scrollbar-color: var(--admin-border-strong) transparent;
        }

        .admin-reservation-calendar-toolbar {
            align-items: stretch;
            flex-direction: column;
        }

        .admin-reservation-calendar-toolbar .admin-action-row {
            gap: 0.45rem;
        }

        .admin-reservation-calendar-toolbar .admin-action-row > * {
            flex: 1 1 auto;
        }

        .admin-reservation-day {
            min-height: 5.9rem;
            padding: 0.45rem;
            border-radius: 0.65rem;
        }

        .admin-reservation-weekday {
            font-size: 0.68rem;
        }

        .admin-reservation-day-lines {
            font-size: 0.68rem;
            line-height: 1.25;
        }

        .admin-reservation-boat-chip {
            max-width: 3.7rem;
            padding-inline: 0.3rem;
        }

        .admin-reservation-detail-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Réservations</h1>
        <p class="admin-page-subtitle">Suivi des réservations client par journée. Les statuts actifs conservent la journée bloquée, les statuts refusé et annulé la relibèrent.</p>
    </div>
</section>

<section class="admin-card">
    <div class="admin-reservation-calendar-toolbar">
        <div>
            <h2 class="admin-card-title">Calendrier des réservations</h2>
            <p class="admin-card-subtitle">Repérez rapidement les journées à traiter, confirmées ou clôturées.</p>
        </div>
        <div class="admin-action-row">
            <a class="admin-btn-secondary" href="<?= e($calendarUrl((string) $previousMonth, $selectedDate)); ?>">Mois précédent</a>
            <a class="admin-btn-secondary" href="<?= e($calendarUrl((string) $nextMonth, $selectedDate)); ?>">Mois suivant</a>
        </div>
    </div>

    <h3 class="admin-reservation-month-title"><?= e($monthLabel); ?></h3>

    <div class="admin-reservation-calendar-grid" aria-hidden="true" style="margin-top: 1rem;">
        <?php foreach ($weekdayLabels as $weekday): ?>
            <div class="admin-reservation-weekday"><?= e($weekday); ?></div>
        <?php endforeach; ?>
    </div>

    <div class="admin-reservation-calendar-grid" data-admin-reservation-calendar>
        <?php for ($cell = 0; $cell < $totalCells; $cell++): ?>
            <?php
            $day = $gridStart->modify('+' . $cell . ' days');
            $date = $day->format('Y-m-d');
            $isCurrentMonth = $day->format('Y-m') === $currentMonth;
            $summary = $calendarDays[$date] ?? [
                'total' => 0,
                'pending' => 0,
                'confirmed' => 0,
                'completed' => 0,
                'issue' => 0,
                'status' => 'none',
                'label' => 'Aucune réservation',
                'boat_names' => [],
                'boat_total' => 0,
            ];
            $dominantStatus = (string) ($summary['status'] ?? 'none');
            ?>
            <button
                type="button"
                class="admin-reservation-day admin-reservation-day--<?= e($dominantStatus); ?> <?= $isCurrentMonth ? 'is-clickable' : 'is-outside'; ?> <?= $selectedDate === $date ? 'is-selected' : ''; ?>"
                data-admin-reservation-date="<?= e($date); ?>"
                <?= $isCurrentMonth ? '' : 'disabled'; ?>
            >
                <span class="admin-reservation-day-number"><?= e($day->format('d')); ?></span>
                <span class="admin-reservation-day-lines">
                    <?php if (!$isCurrentMonth): ?>
                        <span>Hors mois</span>
                    <?php elseif ((int) ($summary['total'] ?? 0) === 0): ?>
                        <span>Aucune réservation</span>
                    <?php else: ?>
                        <span><?= e((string) ($summary['total'] ?? 0)); ?> réservation<?= (int) ($summary['total'] ?? 0) > 1 ? 's' : ''; ?></span>
                        <span><?= e((string) ($summary['pending'] ?? 0)); ?> en attente</span>
                        <span class="admin-status-dots" aria-hidden="true">
                            <?php if ((int) ($summary['pending'] ?? 0) > 0): ?><span class="admin-status-dot admin-status-dot--pending"></span><?php endif; ?>
                            <?php if ((int) ($summary['confirmed'] ?? 0) > 0): ?><span class="admin-status-dot admin-status-dot--confirmed"></span><?php endif; ?>
                            <?php if ((int) ($summary['completed'] ?? 0) > 0): ?><span class="admin-status-dot admin-status-dot--completed"></span><?php endif; ?>
                            <?php if ((int) ($summary['issue'] ?? 0) > 0): ?><span class="admin-status-dot admin-status-dot--issue"></span><?php endif; ?>
                        </span>
                        <?php if (!empty($summary['boat_names']) && is_array($summary['boat_names'])): ?>
                            <span class="admin-reservation-boat-chips">
                                <?php foreach ($summary['boat_names'] as $boatName): ?>
                                    <span class="admin-reservation-boat-chip"><?= e((string) $boatName); ?></span>
                                <?php endforeach; ?>
                                <?php if ((int) ($summary['boat_total'] ?? 0) > count($summary['boat_names'])): ?>
                                    <span class="admin-reservation-boat-chip">+<?= e((string) ((int) $summary['boat_total'] - count($summary['boat_names']))); ?></span>
                                <?php endif; ?>
                            </span>
                        <?php endif; ?>
                    <?php endif; ?>
                </span>
            </button>
        <?php endfor; ?>
    </div>

    <div class="admin-reservation-legend">
        <span>Orange = en attente</span>
        <span>Vert = confirmée</span>
        <span>Bleu = clôturée</span>
        <span>Rouge = refusée / annulée</span>
        <span>Gris = aucune réservation</span>
    </div>

    <div class="admin-reservation-details">
        <h3 class="admin-card-title" data-admin-reservation-details-title>Réservations du jour</h3>
        <div class="admin-card-subtitle" data-admin-reservation-details-body>Cliquez sur une journée du calendrier pour afficher les réservations concernées.</div>
    </div>
</section>

<section class="admin-card">
    <h2 class="admin-card-title">5 prochaines demandes en attente</h2>
    <p class="admin-card-subtitle">Les demandes les plus proches à traiter en priorité.</p>

    <?php if (!empty($pendingReservations)): ?>
        <div class="admin-table-card" style="margin-top: 1rem;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Client</th>
                        <th>Bateau</th>
                        <th>Participants</th>
                        <th>Paiement demandé</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pendingReservations as $reservation): ?>
                        <tr>
                            <td><div class="admin-cell-title"><?= e((string) $reservation['slot_date']); ?></div></td>
                            <td>
                                <div class="admin-cell-title"><?= e($clientName($reservation)); ?></div>
                                <span class="admin-cell-meta"><?= e((string) ($reservation['phone'] ?? '')); ?></span>
                            </td>
                            <td><div class="admin-cell-title"><?= e((string) ($reservation['boat_name'] ?? '')); ?></div></td>
                            <td><div class="admin-cell-title"><?= e((string) $reservation['participants_count']); ?></div></td>
                            <td><span class="admin-cell-meta"><?= e($paymentLabel($reservation)); ?> · <?= e($paymentStatusLabel($reservation['payment_status'] ?? null)); ?></span></td>
                            <td>
                                <div class="admin-action-row">
                                    <a href="/admin/reservations/<?= e((string) $reservation['id']); ?>" class="admin-btn-link">Ouvrir</a>
                                    <a href="/admin/reservations/<?= e((string) $reservation['id']); ?>" class="admin-btn-primary">Traiter</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="admin-card-subtitle" style="margin-top: 1rem;">Aucune demande en attente.</p>
    <?php endif; ?>
</section>

<?php if (!empty($reservations)): ?>
    <section class="admin-table-card">
        <div class="admin-reservation-filter-grid">
            <label>
                Statut
                <select data-admin-reservation-filter-status>
                    <option value="">Tous les statuts</option>
                    <option value="pending">En attente</option>
                    <option value="confirmed">Confirmée</option>
                    <option value="completed">Clôturée</option>
                    <option value="rejected">Refusée</option>
                    <option value="cancelled">Annulée</option>
                </select>
            </label>
            <label>
                Date
                <input type="date" data-admin-reservation-filter-date>
            </label>
            <label>
                Recherche
                <input type="search" data-admin-reservation-filter-search placeholder="Client, bateau, référence">
            </label>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Client</th>
                    <th>Bateau</th>
                    <th>Journée</th>
                    <th>Participants</th>
                    <th>Paiement</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservations as $reservation): ?>
                    <?php
                    $searchText = strtolower(trim(implode(' ', [
                        (string) ($reservation['reference'] ?? ''),
                        $clientName($reservation),
                        (string) ($reservation['boat_name'] ?? ''),
                    ])));
                    ?>
                    <tr
                        data-admin-reservation-row
                        data-status="<?= e((string) $reservation['status']); ?>"
                        data-date="<?= e((string) $reservation['slot_date']); ?>"
                        data-search="<?= e($searchText); ?>"
                    >
                        <td>
                            <div class="admin-cell-title"><?= e((string) $reservation['reference']); ?></div>
                            <span class="admin-cell-meta">Demande enregistrée le <?= e((string) substr((string) ($reservation['requested_at'] ?? ''), 0, 16)); ?></span>
                        </td>
                        <td>
                            <div class="admin-cell-title"><?= e($clientName($reservation)); ?></div>
                            <span class="admin-cell-meta"><?= e((string) ($reservation['email'] ?? '')); ?></span>
                        </td>
                        <td>
                            <div class="admin-cell-title"><?= e((string) $reservation['boat_name']); ?></div>
                            <span class="admin-cell-meta">Réservation liée à une seule journée bateau</span>
                        </td>
                        <td>
                            <div class="admin-cell-title"><?= e((string) $reservation['slot_date']); ?></div>
                            <span class="admin-cell-meta">09:30 -> 16:00</span>
                        </td>
                        <td>
                            <div class="admin-cell-title"><?= e((string) $reservation['participants_count']); ?> personne<?= (int) $reservation['participants_count'] > 1 ? 's' : ''; ?></div>
                        </td>
                        <td>
                            <div class="admin-cell-title"><?= e($paymentMethodLabel($reservation['requested_payment_method'] ?? null)); ?></div>
                            <span class="admin-cell-meta"><?= e($paymentStatusLabel($reservation['payment_status'] ?? null)); ?></span>
                        </td>
                        <td><?php $status = $reservation['status']; $label = $statusLabel((string) $reservation['status']); require VIEW_PATH . '/components/status_badge.php'; ?></td>
                        <td>
                            <a href="/admin/reservations/<?= e((string) $reservation['id']); ?>" class="admin-btn-link">Ouvrir le détail</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
<?php else: ?>
    <?php $title = 'Aucune réservation'; $message = 'Les demandes client apparaîtront ici dès la première réservation en attente.'; require VIEW_PATH . '/components/empty_state.php'; ?>
<?php endif; ?>

<script
    id="admin-reservations-calendar-data"
    type="application/json"
    data-csrf-name="<?= e($csrfTokenName); ?>"
    data-csrf-token="<?= e($csrfToken); ?>"
    data-current-month="<?= e($currentMonth); ?>"
    data-selected-date="<?= e($selectedDate); ?>"
><?= $detailsJson; ?></script>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
