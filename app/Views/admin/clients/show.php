<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<h1>Fiche client</h1>
<p><strong>Nom:</strong> <?= e((string) $client['first_name'] . ' ' . $client['last_name']); ?></p>
<p><strong>Email:</strong> <?= e((string) $client['email']); ?></p>
<p><strong>Téléphone:</strong> <?= e((string) $client['phone']); ?></p>

<h2>Historique des réservations</h2>
<?php if (!empty($reservations)): ?>
    <ul>
        <?php foreach ($reservations as $reservation): ?>
            <?php $latestEntry = $reservationHistoryMap[(int) $reservation['id']] ?? null; ?>
            <?php $actor = $latestEntry['admin_name'] ?? 'Front-office / système'; ?>
            <li>
                <a href="/admin/reservations/<?= e((string) $reservation['id']); ?>">
                    <?= e((string) $reservation['reference']); ?> - <?= e((string) $reservation['slot_date']); ?> - <?= e((string) $reservation['status']); ?>
                </a>
                <?php if (!empty($reservation['boat_name'])): ?>
                    - <?= e((string) $reservation['boat_name']); ?>
                <?php endif; ?>
                <?php if ($latestEntry): ?>
                    <br>
                    <small>
                        Dernière mise à jour: <?= e((string) $latestEntry['new_status']); ?>
                        le <?= e((string) $latestEntry['created_at']); ?>
                        par <?= e((string) $actor); ?>
                        <?php if (!empty($latestEntry['change_note'])): ?>
                            - <?= e((string) $latestEntry['change_note']); ?>
                        <?php endif; ?>
                    </small>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>Aucune réservation liée.</p>
<?php endif; ?>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
