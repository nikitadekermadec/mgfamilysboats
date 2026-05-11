<?php
$pageDescription = 'Votre demande de réservation journée a bien été enregistrée chez MG Family Boats.';
$payment = flash('reservation_success_payment', []);
$payment = is_array($payment) ? $payment : [];
require VIEW_PATH . '/front/partials/header.php';
?>

<section class="centered-section">
    <div class="container">
        <div class="success-card sea-card text-center">
            <span class="success-icon"><i class="bi bi-check2-circle"></i></span>
            <span class="eyebrow justify-content-center">Demande envoyée</span>
            <h1 class="section-title">Votre demande de réservation journée est enregistrée.</h1>
            <p class="section-copy mx-auto">Votre demande est enregistrée et en attente de paiement. La réservation sera confirmée après réception du paiement.</p>
            <?php if ($payment !== []): ?>
                <div class="reservation-side-note reservation-success-summary text-start mx-auto">
                    <p><strong>Moyen choisi :</strong> <?= e((string) ($payment['method_label'] ?? '')); ?></p>
                    <p><strong>Montant :</strong> <?= e((string) ($payment['amount_label'] ?? 'Montant à confirmer')); ?></p>
                    <p><strong>Référence :</strong> <?= e((string) ($payment['reference'] ?? '')); ?></p>
                    <?php if (($payment['method'] ?? '') === 'bank_transfer'): ?>
                        <p>Merci d’effectuer le virement avec la référence ci-dessus dans le libellé.</p>
                        <?php if (!empty($payment['bank_account_holder'])): ?><p><strong>Titulaire :</strong> <?= e((string) $payment['bank_account_holder']); ?></p><?php endif; ?>
                        <?php if (!empty($payment['bank_iban'])): ?><p><strong>IBAN/RIB :</strong> <?= e((string) $payment['bank_iban']); ?></p><?php endif; ?>
                        <?php if (!empty($payment['bank_bic'])): ?><p><strong>BIC :</strong> <?= e((string) $payment['bank_bic']); ?></p><?php endif; ?>
                        <?php if (!empty($payment['bank_instructions'])): ?><p><?= nl2br(e((string) $payment['bank_instructions'])); ?></p><?php endif; ?>
                    <?php elseif (($payment['method'] ?? '') === 'sumup_link'): ?>
                        <p>Merci de régler via le lien SumUp ci-dessous.</p>
                        <?php if (!empty($payment['sumup_url'])): ?>
                            <p class="reservation-success-action"><a href="<?= e((string) $payment['sumup_url']); ?>" target="_blank" rel="noopener" class="btn btn-dark rounded-pill px-4">Payer avec SumUp</a></p>
                        <?php else: ?>
                            <p>Lien de paiement en préparation, l’équipe vous le transmettra rapidement.</p>
                        <?php endif; ?>
                    <?php endif; ?>
                    <p>Sans réception du paiement, la réservation ne pourra pas être confirmée.</p>
                </div>
            <?php endif; ?>
            <div class="hero-actions justify-content-center">
                <a href="/" class="btn btn-dark btn-lg rounded-pill px-4">Retour à l’accueil</a>
                <a href="/boats" class="btn btn-outline-dark btn-lg rounded-pill px-4">Voir les bateaux</a>
            </div>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/front/partials/footer.php'; ?>
