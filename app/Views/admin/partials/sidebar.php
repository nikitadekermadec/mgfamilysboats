<?php
$currentPath = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/admin', PHP_URL_PATH);
$links = [
    '/admin' => 'Dashboard',
    '/admin/reservations' => 'Réservations',
    '/admin/clients' => 'Clients',
    '/admin/boats' => 'Bateaux',
    '/admin/availabilities' => 'Disponibilités journée',
    '/admin/settings' => 'Paramètres',
];
?>

<aside style="background: linear-gradient(180deg, #0f172a 0%, #111827 100%); color: #fff; padding: 1.25rem; border-right: 1px solid rgba(148, 163, 184, 0.2);">
    <div style="padding-bottom: 1rem; border-bottom: 1px solid rgba(148, 163, 184, 0.18);">
        <h2 style="margin: 0; font-size: 1.25rem;">Admin</h2>
        <p style="margin: 0.35rem 0 0; color: #cbd5e1; line-height: 1.5;"><?= e((string) config('app.name')); ?></p>
    </div>

    <nav style="display: grid; gap: 0.45rem; margin-top: 1rem;">
        <?php foreach ($links as $path => $label): ?>
            <?php
            $isActive = $currentPath === $path || ($path !== '/admin' && str_starts_with($currentPath, $path . '/'));
            $linkStyle = $isActive
                ? 'background: rgba(255,255,255,0.12); color: #fff; border-color: rgba(255,255,255,0.22);'
                : 'background: transparent; color: #cbd5e1; border-color: transparent;';
            ?>
            <a href="<?= e($path); ?>" style="display: block; padding: 0.75rem 0.9rem; border: 1px solid transparent; border-radius: 0.85rem; text-decoration: none; font-weight: 600; <?= $linkStyle; ?>">
                <?= e($label); ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <form method="post" action="/admin/logout" style="margin-top: 1rem;">
        <?= csrf_field(); ?>
        <button type="submit" class="btn" style="width: 100%; min-height: 2.7rem; background: #334155; color: #fff; border-radius: 999px;">Déconnexion</button>
    </form>
</aside>
