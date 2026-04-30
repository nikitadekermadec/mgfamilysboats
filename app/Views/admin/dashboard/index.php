<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<section class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Dashboard admin</h1>
        <p class="admin-page-subtitle">Vue d’ensemble rapide de l’activité du jour. Les indicateurs suivent désormais une logique simple : une journée de disponibilité par bateau, une réservation active pour bloquer cette journée.</p>
    </div>
</section>

<section class="admin-stat-grid">
    <article class="admin-stat-card">
        <span class="admin-stat-label">Réservations en attente</span>
        <p class="admin-stat-value"><?= e((string) ($stats['pending_reservations'] ?? 0)); ?></p>
        <p class="admin-stat-note">Demandes client à qualifier avant confirmation ou refus.</p>
    </article>
    <article class="admin-stat-card">
        <span class="admin-stat-label">Réservations confirmées à venir</span>
        <p class="admin-stat-value"><?= e((string) ($stats['upcoming_confirmed'] ?? 0)); ?></p>
        <p class="admin-stat-note">Journées déjà réservées et encore à honorer.</p>
    </article>
    <article class="admin-stat-card">
        <span class="admin-stat-label">Bateaux actifs</span>
        <p class="admin-stat-value"><?= e((string) ($stats['active_boats'] ?? 0)); ?></p>
        <p class="admin-stat-note">Bateaux visibles et exploitables côté réservation.</p>
    </article>
    <article class="admin-stat-card">
        <span class="admin-stat-label">Journées disponibles</span>
        <p class="admin-stat-value"><?= e((string) ($stats['available_slots'] ?? 0)); ?></p>
        <p class="admin-stat-note">Journées ouvertes à la réservation sur la période suivie.</p>
    </article>
</section>

<section class="admin-card" style="margin-top: 1rem;">
    <h2 class="admin-card-title">Rappel de lecture</h2>
    <p class="admin-card-subtitle">Une réservation en attente bloque déjà la journée. Une réservation confirmée la garde bloquée. Une réservation clôturée reste historiquement consommée. Les statuts refusé et annulé relibèrent la journée.</p>
</section>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
