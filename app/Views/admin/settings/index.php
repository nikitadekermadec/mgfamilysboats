<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<section class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Paramètres</h1>
        <p class="admin-page-subtitle">Informations générales affichées sur le site et utilisées dans les emails client.</p>
    </div>
</section>

<form method="post" action="/admin/settings" class="admin-card admin-settings-form">
    <?= csrf_field(); ?>

    <section class="admin-form-section">
        <div>
            <h2>Informations société</h2>
            <p class="admin-form-helper">Ces éléments alimentent les pages publiques, le contact et les confirmations envoyées aux clients.</p>
        </div>

        <div class="admin-form-grid">
            <label class="admin-form-label">
                Nom société
                <input type="text" name="company_name" placeholder="Nom société" value="<?= e((string) ($settings['company_name'] ?? 'MG FAMILY\'S BOATS')); ?>">
            </label>
            <label class="admin-form-label">
                Email
                <input type="email" name="company_email" placeholder="Email" value="<?= e((string) ($settings['company_email'] ?? 'contact@mgfamilyboats.com')); ?>">
            </label>
            <label class="admin-form-label">
                Téléphone
                <input type="text" name="company_phone" placeholder="Téléphone" value="<?= e((string) ($settings['company_phone'] ?? '')); ?>">
            </label>
            <label class="admin-form-label">
                WhatsApp
                <input type="text" name="company_whatsapp" placeholder="WhatsApp" value="<?= e((string) ($settings['company_whatsapp'] ?? '')); ?>">
            </label>
            <label class="admin-form-label">
                Port de départ
                <input type="text" name="departure_port" placeholder="Port de départ" value="<?= e((string) ($settings['departure_port'] ?? 'Port de Saint-Louis')); ?>">
            </label>
        </div>

        <label class="admin-form-label">
            Horaires
            <textarea name="business_hours" rows="3" placeholder="Horaires"><?= e((string) ($settings['business_hours'] ?? '')); ?></textarea>
        </label>
        <label class="admin-form-label">
            Règles de réservation
            <textarea name="reservation_rules" rows="4" placeholder="Règles de réservation"><?= e((string) ($settings['reservation_rules'] ?? '')); ?></textarea>
        </label>
    </section>

    <section class="admin-form-section">
        <div>
            <h2>Paiement V1</h2>
            <p class="admin-form-helper">Ces informations sont affichées dans l’admin et reprises dans les emails client selon le moyen choisi.</p>
        </div>

        <div class="admin-form-grid">
            <label class="admin-form-label">
                Titulaire du compte
                <input type="text" name="payment_bank_account_holder" placeholder="Titulaire du compte" value="<?= e((string) ($settings['payment_bank_account_holder'] ?? '')); ?>">
            </label>
            <label class="admin-form-label">
                RIB / IBAN
                <input type="text" name="payment_bank_iban" placeholder="RIB / IBAN" value="<?= e((string) ($settings['payment_bank_iban'] ?? '')); ?>">
            </label>
            <label class="admin-form-label">
                BIC
                <input type="text" name="payment_bank_bic" placeholder="BIC" value="<?= e((string) ($settings['payment_bank_bic'] ?? '')); ?>">
            </label>
        </div>

        <label class="admin-form-label">
            Consigne virement affichée/envoyée au client
            <textarea name="payment_bank_instructions" rows="4" placeholder="Consigne virement affichée/envoyée au client"><?= e((string) ($settings['payment_bank_instructions'] ?? 'Merci d’indiquer votre référence de réservation dans le libellé du virement.')); ?></textarea>
        </label>

        <p class="admin-readonly-note">Les liens SumUp se gèrent depuis la page “Liens SumUp”. Ils sont associés automatiquement au prix journée du bateau.</p>
    </section>

    <div class="admin-action-row">
        <button type="submit" class="admin-btn-primary">Enregistrer les paramètres</button>
    </div>
</form>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
