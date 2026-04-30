<?php
$pageDescription = 'Votre demande de réservation journée a bien été enregistrée chez MG Family Boats.';
require VIEW_PATH . '/front/partials/header.php';
?>

<section class="centered-section">
    <div class="container">
        <div class="success-card sea-card text-center">
            <span class="success-icon"><i class="bi bi-check2-circle"></i></span>
            <span class="eyebrow justify-content-center">Demande envoyée</span>
            <h1 class="section-title">Votre demande de réservation journée a bien été enregistrée.</h1>
            <p class="section-copy mx-auto">Notre équipe revient vers vous rapidement pour valider la journée choisie et vous confirmer l’organisation de 09:00 à 16:00.</p>
            <div class="hero-actions justify-content-center">
                <a href="/" class="btn btn-dark btn-lg rounded-pill px-4">Retour à l’accueil</a>
                <a href="/boats" class="btn btn-outline-dark btn-lg rounded-pill px-4">Voir les bateaux</a>
            </div>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/front/partials/footer.php'; ?>
