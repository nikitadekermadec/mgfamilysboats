<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<?php
$inbox = is_array($inbox ?? null) ? $inbox : ['ok' => false, 'messages' => [], 'error' => 'Boîte mail indisponible.'];
$inboxMessages = is_array($inbox['messages'] ?? null) ? $inbox['messages'] : [];
?>

<section class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Boîte mail</h1>
        <p class="admin-page-subtitle">Envoyez et suivez les emails du site depuis contact@mgfamilysboats.fr.</p>
    </div>
</section>

<section class="admin-card">
    <h2 class="admin-card-title">Messages reçus</h2>
    <p class="admin-card-subtitle">Derniers emails reçus sur contact@mgfamilysboats.fr.</p>

    <?php if (($inbox['ok'] ?? false) && $inboxMessages !== []): ?>
        <div class="admin-table-card" style="margin-top: 1rem;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Expéditeur</th>
                        <th>Sujet</th>
                        <th>Aperçu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inboxMessages as $message): ?>
                        <tr>
                            <td>
                                <div class="admin-cell-title"><?= e((string) ($message['date_display'] ?? '')); ?></div>
                                <span class="admin-cell-meta"><?= e((string) ($message['time_display'] ?? '')); ?></span>
                            </td>
                            <td><span class="admin-cell-meta"><?= e((string) ($message['from'] ?? '')); ?></span></td>
                            <td><div class="admin-cell-title"><?= e((string) ($message['subject'] ?? '(Sans sujet)')); ?></div></td>
                            <td><span class="admin-cell-meta"><?= e((string) ($message['preview'] ?? '')); ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php elseif (($inbox['ok'] ?? false)): ?>
        <p class="admin-card-subtitle" style="margin-top: 1rem;">Aucun email reçu pour le moment.</p>
    <?php else: ?>
        <p class="admin-readonly-note" style="margin-top: 1rem;"><?= e((string) ($inbox['error'] ?? 'Boîte mail indisponible.')); ?></p>
    <?php endif; ?>
</section>

<section class="admin-card">
    <h2 class="admin-card-title">Nouveau message</h2>
    <p class="admin-card-subtitle">L’expéditeur est fixé à contact@mgfamilysboats.fr.</p>

    <form method="post" action="/admin/emails/send" class="admin-form-grid" style="margin-top: 1rem;">
        <?= csrf_field(); ?>
        <label>
            <span class="admin-info-label">De</span>
            <input type="email" value="contact@mgfamilysboats.fr" readonly aria-readonly="true">
        </label>
        <label>
            <span class="admin-info-label">À</span>
            <input type="email" name="recipient" required placeholder="client@example.com">
        </label>
        <label>
            <span class="admin-info-label">Sujet</span>
            <input type="text" name="subject" required maxlength="190" placeholder="Sujet du message">
        </label>
        <label style="grid-column: 1 / -1;">
            <span class="admin-info-label">Message</span>
            <textarea name="message" rows="6" required placeholder="Votre message"></textarea>
        </label>
        <div class="admin-action-row" style="grid-column: 1 / -1;">
            <button type="submit" class="admin-btn-primary">Envoyer l’email</button>
        </div>
    </form>
</section>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
