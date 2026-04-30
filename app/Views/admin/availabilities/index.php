<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<?php $boatsById = []; ?>
<?php foreach ($boats as $boat): ?>
    <?php $boatsById[(int) $boat['id']] = (string) $boat['name']; ?>
<?php endforeach; ?>

<section class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Disponibilités journée</h1>
        <p class="admin-page-subtitle">Une ligne correspond à une journée complète pour un bateau donné. Les journées réservées sont gérées automatiquement par le système et restent en lecture seule côté admin.</p>
    </div>
</section>

<section class="admin-card">
    <h2 class="admin-card-title">Ajouter une disponibilité journée</h2>
    <p class="admin-card-subtitle">Heures fixes appliquées automatiquement : 09:00 -> 16:00. Le statut manuel accepté est limité à Disponible ou Bloquée.</p>
    <form method="post" action="/admin/availabilities" class="admin-form-grid" style="margin-top: 1rem;">
        <?= csrf_field(); ?>
        <select name="boat_id" required>
            <option value="">Bateau</option>
            <?php foreach ($boats as $boat): ?>
                <option value="<?= e((string) $boat['id']); ?>"><?= e((string) $boat['name']); ?></option>
            <?php endforeach; ?>
        </select>
        <input type="date" name="date" required>
        <select name="status" required>
            <option value="available">Disponible</option>
            <option value="blocked">Bloqué</option>
        </select>
        <input type="text" name="block_reason" placeholder="Raison blocage (optionnel)">
        <button type="submit" class="admin-btn-primary">Créer la journée</button>
    </form>
</section>

<?php if (!empty($availabilities)): ?>
    <section class="admin-table-card">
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
                                        <select name="status">
                                            <option value="available" <?= $selectedStatus === 'available' ? 'selected' : ''; ?>>Disponible</option>
                                            <option value="blocked" <?= $selectedStatus === 'blocked' ? 'selected' : ''; ?>>Bloqué</option>
                                        </select>
                                        <input type="text" name="block_reason" value="<?= e((string) ($slot['block_reason'] ?? '')); ?>" placeholder="Raison du blocage">
                                        <button type="submit" class="admin-btn-secondary">Mettre à jour</button>
                                    </form>
                                    <form method="post" action="/admin/availabilities/<?= e((string) $slot['id']); ?>/delete" onsubmit="return confirm('Supprimer cette disponibilité journée ?');">
                                        <?= csrf_field(); ?>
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
    <?php $title = 'Aucune disponibilité'; $message = 'Ajoutez une première journée de disponibilité.'; require VIEW_PATH . '/components/empty_state.php'; ?>
<?php endif; ?>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
