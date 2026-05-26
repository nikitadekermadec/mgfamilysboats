<?php
$pageDescription = t('meta.reservation_success.description');
$robots = 'noindex, nofollow';
$successClient = flash('reservation_success_client', []);
$successClient = is_array($successClient) ? $successClient : [];
$successFirstName = trim((string) ($successClient['first_name'] ?? ''));
require VIEW_PATH . '/front/partials/header.php';
?>

<section class="centered-section">
    <div class="container">
        <div class="success-card sea-card text-center">
            <span class="success-icon"><i class="bi bi-check2-circle"></i></span>
            <span class="eyebrow justify-content-center"><?= e(t('success.kicker')); ?></span>
            <h1 class="section-title"><?= e($successFirstName !== '' ? t('success.title_named', ['first_name' => $successFirstName]) : t('success.title')); ?></h1>
            <p class="section-copy mx-auto"><?= e($successFirstName !== '' ? t('success.thanks_named', ['first_name' => $successFirstName]) : t('success.thanks')); ?> <?= e(t('success.email_text')); ?></p>
            <p class="section-copy mx-auto"><?= e(t('success.confirmed')); ?></p>
            <div class="reservation-side-note reservation-success-summary text-start mx-auto">
                <p><strong><?= e(t('success.next_title')); ?></strong></p>
                <p><?= e(t('success.next_text')); ?></p>
            </div>
            <div class="hero-actions justify-content-center">
                <a href="<?= e(localized_path('/')); ?>" class="btn btn-dark btn-lg rounded-pill px-4"><?= e(t('common.back_home')); ?></a>
                <a href="<?= e(localized_path('/boats')); ?>" class="btn btn-outline-dark btn-lg rounded-pill px-4"><?= e(t('common.view_boats')); ?></a>
            </div>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/front/partials/footer.php'; ?>
