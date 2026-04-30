<?php if (!empty($message ?? null)): ?>
    <?php
    $type = (string) ($type ?? 'success');
    $palettes = [
        'success' => ['bg' => '#ecfdf3', 'border' => '#86efac', 'text' => '#166534', 'title' => 'Succès'],
        'error' => ['bg' => '#fef2f2', 'border' => '#fca5a5', 'text' => '#b91c1c', 'title' => 'Erreur'],
        'warning' => ['bg' => '#fffbeb', 'border' => '#fcd34d', 'text' => '#92400e', 'title' => 'Attention'],
        'info' => ['bg' => '#eff6ff', 'border' => '#93c5fd', 'text' => '#1d4ed8', 'title' => 'Information'],
    ];
    $palette = $palettes[$type] ?? $palettes['info'];
    ?>
    <div class="alert alert-<?= e($type); ?>" role="alert" style="display: flex; gap: 0.9rem; align-items: flex-start; padding: 0.95rem 1rem; margin-bottom: 1rem; border-radius: 1rem; border: 1px solid <?= e($palette['border']); ?>; background: <?= e($palette['bg']); ?>; color: <?= e($palette['text']); ?>;">
        <span style="display: inline-flex; align-items: center; justify-content: center; width: 1.5rem; height: 1.5rem; border-radius: 999px; background: rgba(255,255,255,0.7); font-weight: 700; flex: 0 0 auto;">!</span>
        <div>
            <strong style="display: block; margin-bottom: 0.2rem;"><?= e($palette['title']); ?></strong>
            <span><?= e((string) $message); ?></span>
        </div>
    </div>
<?php endif; ?>
