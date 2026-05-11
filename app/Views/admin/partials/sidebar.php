<?php
$currentPath = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/admin', PHP_URL_PATH);
$mainLinks = [
    '/admin' => 'Tableau de bord',
    '/admin/reservations' => 'Réservations',
    '/admin/availabilities' => 'Calendrier',
    '/admin/boats' => 'Bateaux',
    '/admin/clients' => 'Clients',
    '/admin/sumup-links' => 'Liens SumUp',
    '/admin/settings' => 'Paramètres',
];
$maintenanceLinks = [
    '/admin/emails' => 'Diagnostic emails',
];
?>

<aside class="admin-sidebar">
    <div class="admin-sidebar-brand">
        <h2>Admin</h2>
        <p><?= e((string) config('app.name')); ?></p>
    </div>

    <nav class="admin-sidebar-nav" aria-label="Navigation administration">
        <?php foreach ($mainLinks as $path => $label): ?>
            <?php
            $isActive = $currentPath === $path || ($path !== '/admin' && str_starts_with($currentPath, $path . '/'));
            ?>
            <a href="<?= e($path); ?>" class="admin-sidebar-link <?= $isActive ? 'is-active' : ''; ?>">
                <?= e($label); ?>
            </a>
        <?php endforeach; ?>

        <div class="admin-sidebar-section">Maintenance</div>
        <?php foreach ($maintenanceLinks as $path => $label): ?>
            <?php
            $isActive = $currentPath === $path || str_starts_with($currentPath, $path . '/');
            ?>
            <a href="<?= e($path); ?>" class="admin-sidebar-link is-maintenance <?= $isActive ? 'is-active' : ''; ?>">
                <?= e($label); ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <form method="post" action="/admin/logout" class="admin-sidebar-logout">
        <?= csrf_field(); ?>
        <button type="submit" class="btn">Déconnexion</button>
    </form>
</aside>
