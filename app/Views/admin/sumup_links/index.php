<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<?php
$editLink = is_array($editLink ?? null) ? $editLink : null;
$formAction = $editLink ? '/admin/sumup-links/' . (int) $editLink['id'] . '/update' : '/admin/sumup-links';
$formatAmount = static fn (mixed $amount): string => is_numeric($amount)
    ? rtrim(rtrim(number_format((float) $amount, 2, ',', ' '), '0'), ',') . ' €'
    : 'Montant inconnu';
?>

<section class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Liens de paiement</h1>
        <p class="admin-page-subtitle">Les liens de paiement sont associés automatiquement aux réservations selon leur montant. Exemple : un bateau à 300 € utilisera le lien actif à 300 €.</p>
    </div>
</section>

<section class="admin-card" style="margin-bottom: 1rem;">
    <h2 class="admin-card-title"><?= $editLink ? 'Modifier un lien de paiement' : 'Ajouter un lien de paiement'; ?></h2>
    <p class="admin-card-subtitle">Un lien actif est utilisé automatiquement quand son montant correspond au prix journée du bateau réservé.</p>
    <form method="post" action="<?= e($formAction); ?>" class="admin-form-grid">
        <?= csrf_field(); ?>
        <label class="admin-form-label">
            Libellé
            <input type="text" name="label" required value="<?= e(old('label', (string) ($editLink['label'] ?? ''))); ?>" placeholder="300 € journée classique">
        </label>
        <label class="admin-form-label">
            Montant
            <input type="number" step="0.01" min="0.01" name="amount" required value="<?= e(old('amount', (string) ($editLink['amount'] ?? ''))); ?>" placeholder="300">
        </label>
        <label class="admin-form-label">
            URL du lien de paiement
            <input type="url" name="url" required value="<?= e(old('url', (string) ($editLink['url'] ?? ''))); ?>" placeholder="https://pay.sumup.com/...">
        </label>
        <label class="admin-form-label" style="display: flex; align-items: center; gap: 0.5rem;">
            <input type="checkbox" name="is_active" value="1" <?= old('is_active', (string) ($editLink['is_active'] ?? '1')) === '1' ? 'checked' : ''; ?>>
            Actif
        </label>
        <div class="admin-action-row">
            <button type="submit" class="admin-btn-primary"><?= $editLink ? 'Mettre à jour' : 'Ajouter le lien'; ?></button>
            <?php if ($editLink): ?>
                <a href="/admin/sumup-links" class="admin-btn-secondary">Annuler</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<?php if (!empty($links)): ?>
    <section class="admin-table-card">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Libellé</th>
                    <th>Montant</th>
                    <th>URL</th>
                    <th>Statut</th>
                    <th>Créé le</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($links as $link): ?>
                    <tr>
                        <td><div class="admin-cell-title"><?= e((string) $link['label']); ?></div></td>
                        <td><div class="admin-cell-title"><?= e($formatAmount($link['amount'] ?? null)); ?></div></td>
                        <td>
                            <a href="<?= e((string) $link['url']); ?>" target="_blank" rel="noopener" class="admin-cell-meta"><?= e((string) $link['url']); ?></a>
                        </td>
                        <td><?php $status = !empty($link['is_active']) ? 'active' : 'inactive'; $label = !empty($link['is_active']) ? 'Actif' : 'Inactif'; require VIEW_PATH . '/components/status_badge.php'; ?></td>
                        <td><span class="admin-cell-meta"><?= e((string) ($link['created_at'] ?? '')); ?></span></td>
                        <td>
                            <div class="admin-action-row">
                                <a href="/admin/sumup-links/<?= e((string) $link['id']); ?>/edit" class="admin-btn-secondary">Modifier</a>
                                <?php if (!empty($link['is_active'])): ?>
                                    <form method="post" action="/admin/sumup-links/<?= e((string) $link['id']); ?>/delete" onsubmit="return confirm('Désactiver ce lien de paiement ? Il ne sera plus proposé aux nouvelles réservations.');">
                                        <?= csrf_field(); ?>
                                        <button type="submit" class="admin-btn-danger">Désactiver</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
<?php else: ?>
    <?php $title = 'Aucun lien de paiement'; $message = 'Ajoutez au moins un lien actif pour chaque tarif journée proposé côté bateaux.'; require VIEW_PATH . '/components/empty_state.php'; ?>
<?php endif; ?>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
