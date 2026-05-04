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

    <hr style="width: 100%; border: 0; border-top: 1px solid #e2e8f0;">
    <h2 class="admin-card-title">Paiement V1</h2>
    <p class="admin-card-subtitle">Ces informations sont affichées dans l’admin et reprises dans les emails client selon le moyen choisi.</p>

    <input type="text" name="payment_bank_account_holder" placeholder="Titulaire du compte" value="<?= e((string) ($settings['payment_bank_account_holder'] ?? '')); ?>">
    <input type="text" name="payment_bank_iban" placeholder="RIB / IBAN" value="<?= e((string) ($settings['payment_bank_iban'] ?? '')); ?>">
    <input type="text" name="payment_bank_bic" placeholder="BIC" value="<?= e((string) ($settings['payment_bank_bic'] ?? '')); ?>">
    <textarea name="payment_bank_instructions" rows="4" placeholder="Consigne virement affichée/envoyée au client"><?= e((string) ($settings['payment_bank_instructions'] ?? 'Merci d’indiquer votre référence de réservation dans le libellé du virement.')); ?></textarea>

    <div class="admin-form-grid">
        <label>
            Montant lien SumUp 300 €
            <input type="number" step="0.01" min="0" name="payment_sumup_300_amount" value="<?= e((string) ($settings['payment_sumup_300_amount'] ?? '300')); ?>">
        </label>
        <label>
            Libellé
            <input type="text" name="payment_sumup_300_label" value="<?= e((string) ($settings['payment_sumup_300_label'] ?? '300 € journée classique')); ?>">
        </label>
        <label>
            URL SumUp
            <input type="url" name="payment_sumup_300_url" value="<?= e((string) ($settings['payment_sumup_300_url'] ?? '')); ?>">
        </label>
        <label>
            <input type="checkbox" name="payment_sumup_300_active" value="1" <?= (string) ($settings['payment_sumup_300_active'] ?? '1') === '1' ? 'checked' : ''; ?>>
            Actif
        </label>
    </div>

    <div class="admin-form-grid">
        <label>
            Montant lien SumUp 420 €
            <input type="number" step="0.01" min="0" name="payment_sumup_420_amount" value="<?= e((string) ($settings['payment_sumup_420_amount'] ?? '420')); ?>">
        </label>
        <label>
            Libellé
            <input type="text" name="payment_sumup_420_label" value="<?= e((string) ($settings['payment_sumup_420_label'] ?? '420 € autre tarif')); ?>">
        </label>
        <label>
            URL SumUp
            <input type="url" name="payment_sumup_420_url" value="<?= e((string) ($settings['payment_sumup_420_url'] ?? '')); ?>">
        </label>
        <label>
            <input type="checkbox" name="payment_sumup_420_active" value="1" <?= (string) ($settings['payment_sumup_420_active'] ?? '1') === '1' ? 'checked' : ''; ?>>
            Actif
        </label>
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer les paramètres</button>
</form>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
