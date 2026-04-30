<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<h1>Clients</h1>

<?php if (!empty($clients)): ?>
    <table style="width: 100%; border-collapse: collapse; background: #fff;">
        <thead>
            <tr>
                <th style="text-align: left; border-bottom: 1px solid #e2e8f0;">Nom</th>
                <th style="text-align: left; border-bottom: 1px solid #e2e8f0;">Email</th>
                <th style="text-align: left; border-bottom: 1px solid #e2e8f0;">Téléphone</th>
                <th style="text-align: left; border-bottom: 1px solid #e2e8f0;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clients as $client): ?>
                <tr>
                    <td><?= e((string) $client['first_name'] . ' ' . $client['last_name']); ?></td>
                    <td><?= e((string) $client['email']); ?></td>
                    <td><?= e((string) $client['phone']); ?></td>
                    <td><a href="/admin/clients/<?= e((string) $client['id']); ?>">Voir</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <?php $title = 'Aucun client'; $message = 'Les clients apparaîtront ici après des réservations.'; require VIEW_PATH . '/components/empty_state.php'; ?>
<?php endif; ?>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
