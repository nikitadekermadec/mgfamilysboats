<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<h1>Paramètres</h1>

<form method="post" action="/admin/settings" style="display: grid; gap: 0.8rem; max-width: 860px; background: #fff; border: 1px solid #e2e8f0; border-radius: 0.5rem; padding: 1rem;">
    <?= csrf_field(); ?>

    <input type="text" name="company_name" placeholder="Nom société" value="<?= e((string) ($settings['company_name'] ?? 'MG FAMILY\'S BOATS')); ?>">
    <input type="email" name="company_email" placeholder="Email" value="<?= e((string) ($settings['company_email'] ?? 'contact@mgfamilyboats.com')); ?>">
    <input type="text" name="company_phone" placeholder="Téléphone" value="<?= e((string) ($settings['company_phone'] ?? '')); ?>">
    <input type="text" name="company_whatsapp" placeholder="WhatsApp" value="<?= e((string) ($settings['company_whatsapp'] ?? '')); ?>">
    <input type="text" name="departure_port" placeholder="Port de départ" value="<?= e((string) ($settings['departure_port'] ?? 'Port de Saint-Louis')); ?>">
    <textarea name="business_hours" rows="3" placeholder="Horaires"><?= e((string) ($settings['business_hours'] ?? '')); ?></textarea>
    <textarea name="reservation_rules" rows="4" placeholder="Règles de réservation"><?= e((string) ($settings['reservation_rules'] ?? '')); ?></textarea>

    <button type="submit" class="btn btn-primary">Enregistrer les paramètres</button>
</form>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
