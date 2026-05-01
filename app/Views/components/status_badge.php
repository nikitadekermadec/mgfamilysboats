<?php
$status = (string) ($status ?? 'default');
$label = $label ?? $status;

$labels = [
    'pending' => 'En attente',
    'confirmed' => 'Confirmée',
    'completed' => 'Clôturée',
    'rejected' => 'Refusée',
    'cancelled' => 'Annulée',
    'available' => 'Disponible',
    'blocked' => 'Bloquée',
    'reserved' => 'Réservée',
    'sent' => 'Envoyé',
    'failed' => 'Échec',
    'active' => 'Actif',
    'inactive' => 'Inactif',
    'maintenance' => 'Maintenance',
];

if ($label === $status && isset($labels[$status])) {
    $label = $labels[$status];
}

$map = [
    'pending' => ['bg' => '#fef3c7', 'text' => '#92400e', 'border' => '#fcd34d'],
    'confirmed' => ['bg' => '#dcfce7', 'text' => '#166534', 'border' => '#86efac'],
    'completed' => ['bg' => '#dbeafe', 'text' => '#1d4ed8', 'border' => '#93c5fd'],
    'rejected' => ['bg' => '#fee2e2', 'text' => '#b91c1c', 'border' => '#fca5a5'],
    'cancelled' => ['bg' => '#e2e8f0', 'text' => '#475569', 'border' => '#cbd5e1'],
    'available' => ['bg' => '#dbeafe', 'text' => '#1d4ed8', 'border' => '#93c5fd'],
    'blocked' => ['bg' => '#fee2e2', 'text' => '#b91c1c', 'border' => '#fca5a5'],
    'reserved' => ['bg' => '#ede9fe', 'text' => '#6d28d9', 'border' => '#c4b5fd'],
    'sent' => ['bg' => '#dcfce7', 'text' => '#166534', 'border' => '#86efac'],
    'failed' => ['bg' => '#fee2e2', 'text' => '#b91c1c', 'border' => '#fca5a5'],
    'active' => ['bg' => '#dcfce7', 'text' => '#166534', 'border' => '#86efac'],
    'inactive' => ['bg' => '#e2e8f0', 'text' => '#475569', 'border' => '#cbd5e1'],
    'maintenance' => ['bg' => '#fef3c7', 'text' => '#92400e', 'border' => '#fcd34d'],
];

$palette = $map[$status] ?? ['bg' => '#f1f5f9', 'text' => '#334155', 'border' => '#cbd5e1'];
?>
<span class="badge" style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.35rem 0.7rem; border-radius: 999px; border: 1px solid <?= e($palette['border']); ?>; background: <?= e($palette['bg']); ?>; color: <?= e($palette['text']); ?>; font-size: 0.82rem; font-weight: 700; line-height: 1; white-space: nowrap;">
    <span style="width: 0.45rem; height: 0.45rem; border-radius: 999px; background: currentColor; display: inline-block;"></span>
    <?= e((string) $label); ?>
</span>
