<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<?php
$clientReservationMap = is_array($clientReservationMap ?? null) ? $clientReservationMap : [];
$statusLabel = static fn (string $status): string => match ($status) {
    'pending' => 'En attente',
    'confirmed' => 'Confirmée',
    'completed' => 'Clôturée',
    'rejected' => 'Refusée',
    'cancelled' => 'Annulée',
    default => $status,
};
$paymentMethodLabel = static fn (?string $method): string => match ((string) $method) {
    'bank_transfer', 'transfer', 'sumup_link' => 'Lien de paiement',
    'payment_link' => 'Lien de paiement',
    default => 'Non renseigné',
};
$paymentLabel = static function (array $reservation) use ($paymentMethodLabel): string {
    $method = $paymentMethodLabel($reservation['requested_payment_method'] ?? null);

    if (is_numeric($reservation['total_amount'] ?? null)) {
        return number_format((float) $reservation['total_amount'], 0, ',', ' ') . ' ' . (string) ($reservation['currency'] ?? 'EUR') . ' · ' . $method;
    }

    return $method;
};
?>

<style>
    .admin-client-search {
        display: grid;
        gap: 0.45rem;
        margin-bottom: 1rem;
    }

    .admin-client-search input {
        width: 100%;
        min-height: 3rem;
        padding: 0.8rem 0.95rem;
        border-radius: 0.9rem;
        border: 1px solid var(--admin-border-strong);
        background: #fff;
        color: var(--admin-text);
        font-size: 1rem;
    }

    .admin-client-reservation-list {
        display: grid;
        gap: 0.25rem;
    }
</style>

<section class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Clients</h1>
        <p class="admin-page-subtitle">Retrouvez un client par identité, téléphone, email ou par une réservation liée : référence, bateau, date, statut ou montant.</p>
    </div>
</section>

<?php if (!empty($clients)): ?>
    <section class="admin-card">
        <label class="admin-client-search">
            <span class="admin-cell-title">Recherche globale</span>
            <input
                type="search"
                data-admin-client-search
                placeholder="Rechercher un client, téléphone, email, bateau, date, référence..."
                autocomplete="off"
            >
            <span class="admin-cell-meta" data-admin-client-search-count><?= e((string) count($clients)); ?> client<?= count($clients) > 1 ? 's' : ''; ?> affiché<?= count($clients) > 1 ? 's' : ''; ?></span>
        </label>
    </section>

    <section class="admin-table-card">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Contact</th>
                    <th>Réservations liées</th>
                    <th>Dernière réservation</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clients as $client): ?>
                    <?php
                    $clientId = (int) $client['id'];
                    $reservations = $clientReservationMap[$clientId] ?? [];
                    $latestReservation = $reservations[0] ?? null;
                    $searchParts = [
                        (string) ($client['first_name'] ?? ''),
                        (string) ($client['last_name'] ?? ''),
                        (string) ($client['email'] ?? ''),
                        (string) ($client['phone'] ?? ''),
                    ];

                    foreach ($reservations as $reservation) {
                        $searchParts[] = (string) ($reservation['reference'] ?? '');
                        $searchParts[] = (string) ($reservation['boat_name'] ?? '');
                        $searchParts[] = (string) ($reservation['slot_date'] ?? '');
                        $searchParts[] = $statusLabel((string) ($reservation['status'] ?? ''));
                        $searchParts[] = (string) ($reservation['status'] ?? '');
                        $searchParts[] = $paymentLabel($reservation);
                    }

                    $searchText = mb_strtolower(trim(implode(' ', $searchParts)));
                    ?>
                    <tr data-admin-client-row data-search="<?= e($searchText); ?>">
                        <td>
                            <div class="admin-cell-title"><?= e(trim((string) $client['first_name'] . ' ' . (string) $client['last_name'])); ?></div>
                            <span class="admin-cell-meta">Client depuis <?= e((string) substr((string) ($client['created_at'] ?? ''), 0, 10)); ?></span>
                        </td>
                        <td>
                            <div class="admin-cell-title"><?= e((string) $client['email']); ?></div>
                            <span class="admin-cell-meta"><?= e((string) $client['phone']); ?></span>
                        </td>
                        <td>
                            <div class="admin-cell-title"><?= e((string) count($reservations)); ?> réservation<?= count($reservations) > 1 ? 's' : ''; ?></div>
                            <?php if ($reservations !== []): ?>
                                <div class="admin-client-reservation-list">
                                    <?php foreach (array_slice($reservations, 0, 2) as $reservation): ?>
                                        <span class="admin-cell-meta">
                                            <?= e((string) $reservation['reference']); ?> · <?= e((string) $reservation['boat_name']); ?> · <?= e((string) $reservation['slot_date']); ?> · <?= e($statusLabel((string) $reservation['status'])); ?>
                                        </span>
                                    <?php endforeach; ?>
                                    <?php if (count($reservations) > 2): ?>
                                        <span class="admin-cell-meta">+<?= e((string) (count($reservations) - 2)); ?> autre<?= count($reservations) - 2 > 1 ? 's' : ''; ?></span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($latestReservation): ?>
                                <div class="admin-cell-title"><?= e((string) $latestReservation['slot_date']); ?></div>
                                <span class="admin-cell-meta"><?= e((string) $latestReservation['boat_name']); ?> · <?= e($paymentLabel($latestReservation)); ?></span>
                            <?php else: ?>
                                <span class="admin-readonly-note">Aucune réservation</span>
                            <?php endif; ?>
                        </td>
                        <td><a href="/admin/clients/<?= e((string) $clientId); ?>" class="admin-btn-link">Voir</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="admin-card-subtitle" data-admin-client-empty style="display: none; padding: 1rem;">Aucun client ne correspond à cette recherche.</div>
    </section>
<?php else: ?>
    <?php $title = 'Aucun client'; $message = 'Les clients apparaîtront ici après des réservations.'; require VIEW_PATH . '/components/empty_state.php'; ?>
<?php endif; ?>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
