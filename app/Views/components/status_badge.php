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
    'request_sent' => 'Demande envoyée',
    'paid' => 'Payé',
    'refunded' => 'Remboursé',
];

if ($label === $status && isset($labels[$status])) {
    $label = $labels[$status];
}

$statusClass = preg_replace('/[^a-z0-9_-]+/', '-', strtolower($status)) ?: 'default';
?>
<span class="badge badge-status badge-status-<?= e($statusClass); ?>">
    <span class="badge-status__dot" aria-hidden="true"></span>
    <?= e((string) $label); ?>
</span>
