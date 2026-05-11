<?php if (!empty($message ?? null)): ?>
    <?php
    $type = (string) ($type ?? 'success');
    $types = [
        'success' => ['class' => 'success', 'title' => 'Succès', 'icon' => 'OK'],
        'error' => ['class' => 'error', 'title' => 'Erreur', 'icon' => '!'],
        'danger' => ['class' => 'danger', 'title' => 'Erreur', 'icon' => '!'],
        'warning' => ['class' => 'warning', 'title' => 'Attention', 'icon' => '!'],
        'info' => ['class' => 'info', 'title' => 'Information', 'icon' => 'i'],
    ];
    $alert = $types[$type] ?? $types['info'];
    ?>
    <div class="alert alert-<?= e($alert['class']); ?>" role="alert">
        <span class="alert-icon" aria-hidden="true"><?= e($alert['icon']); ?></span>
        <div class="alert-body">
            <strong class="alert-title"><?= e($alert['title']); ?></strong>
            <span><?= e((string) $message); ?></span>
        </div>
    </div>
<?php endif; ?>
