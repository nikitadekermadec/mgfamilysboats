<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e((string) ($pageTitle ?? 'Admin')); ?> | Admin - <?= e((string) config('app.name')); ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/app.css')); ?>">
    <style>
        :root {
            --admin-bg: #f8fafc;
            --admin-surface: #ffffff;
            --admin-surface-soft: #f8fafc;
            --admin-border: #e2e8f0;
            --admin-border-strong: #cbd5e1;
            --admin-text: #0f172a;
            --admin-text-soft: #64748b;
            --admin-primary: #1d4ed8;
            --admin-primary-soft: #eff6ff;
            --admin-success: #166534;
            --admin-success-soft: #dcfce7;
            --admin-danger: #b91c1c;
            --admin-danger-soft: #fef2f2;
            --admin-warning: #92400e;
            --admin-warning-soft: #fef3c7;
            --admin-shadow: 0 12px 32px rgba(15, 23, 42, 0.06);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--admin-bg);
            color: var(--admin-text);
        }

        .admin-layout {
            display: grid;
            grid-template-columns: 260px 1fr;
            min-height: 100vh;
        }

        .admin-main {
            padding: 1.5rem 1.75rem 2rem;
        }

        .admin-shell {
            max-width: 1280px;
            margin: 0 auto;
        }

        .admin-page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        .admin-page-title {
            margin: 0;
            font-size: 2rem;
            line-height: 1.05;
        }

        .admin-page-subtitle {
            margin: 0.45rem 0 0;
            color: var(--admin-text-soft);
            max-width: 60rem;
            line-height: 1.55;
        }

        .admin-card {
            background: var(--admin-surface);
            border: 1px solid var(--admin-border);
            border-radius: 1rem;
            padding: 1.25rem;
            box-shadow: var(--admin-shadow);
        }

        .admin-card + .admin-card,
        .admin-card + .admin-table-card,
        .admin-table-card + .admin-card {
            margin-top: 1rem;
        }

        .admin-card-title {
            margin: 0;
            font-size: 1.15rem;
        }

        .admin-card-subtitle {
            margin: 0.4rem 0 0;
            color: var(--admin-text-soft);
            line-height: 1.5;
        }

        .admin-stat-grid,
        .admin-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 1rem;
        }

        .admin-stat-card {
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
            border: 1px solid var(--admin-border);
            border-radius: 1rem;
            padding: 1.1rem 1.15rem;
            box-shadow: var(--admin-shadow);
        }

        .admin-stat-label {
            display: block;
            color: var(--admin-text-soft);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .admin-stat-value {
            margin: 0;
            font-size: 2rem;
            font-weight: 700;
            line-height: 1;
        }

        .admin-stat-note {
            margin: 0.5rem 0 0;
            color: var(--admin-text-soft);
            font-size: 0.92rem;
        }

        .admin-table-card {
            overflow: hidden;
            background: var(--admin-surface);
            border: 1px solid var(--admin-border);
            border-radius: 1rem;
            box-shadow: var(--admin-shadow);
        }

        .admin-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: var(--admin-surface);
        }

        .admin-table thead th {
            padding: 0.9rem 1rem;
            text-align: left;
            font-size: 0.8rem;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            color: var(--admin-text-soft);
            background: #f8fafc;
            border-bottom: 1px solid var(--admin-border);
        }

        .admin-table tbody td {
            padding: 1rem;
            border-top: 1px solid var(--admin-border);
            vertical-align: top;
        }

        .admin-table tbody tr:first-child td {
            border-top: 0;
        }

        .admin-table tbody tr:hover {
            background: #fbfdff;
        }

        .admin-cell-title {
            font-weight: 600;
            color: var(--admin-text);
        }

        .admin-cell-meta {
            margin-top: 0.25rem;
            color: var(--admin-text-soft);
            font-size: 0.92rem;
            line-height: 1.45;
        }

        .admin-action-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.55rem;
        }

        .admin-btn-link,
        .admin-btn-primary,
        .admin-btn-secondary,
        .admin-btn-danger,
        .admin-btn-muted {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            min-height: 2.6rem;
            padding: 0.7rem 1rem;
            border-radius: 999px;
            border: 1px solid transparent;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            cursor: pointer;
        }

        .admin-btn-link,
        .admin-btn-primary {
            color: #fff;
            background: var(--admin-primary);
            box-shadow: 0 8px 20px rgba(29, 78, 216, 0.18);
        }

        .admin-btn-secondary {
            color: var(--admin-text);
            background: #fff;
            border-color: var(--admin-border-strong);
        }

        .admin-btn-danger {
            color: var(--admin-danger);
            background: #fff;
            border-color: #fca5a5;
        }

        .admin-btn-muted {
            color: var(--admin-text-soft);
            background: var(--admin-surface-soft);
            border-color: var(--admin-border);
        }

        .admin-stack {
            display: grid;
            gap: 1rem;
        }

        .admin-form-grid {
            display: grid;
            gap: 0.75rem;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        }

        .admin-inline-form {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
            align-items: center;
        }

        .admin-inline-form select,
        .admin-inline-form input,
        .admin-form-grid select,
        .admin-form-grid input,
        .admin-form-grid textarea {
            width: 100%;
            min-height: 2.7rem;
            padding: 0.7rem 0.85rem;
            border-radius: 0.8rem;
            border: 1px solid var(--admin-border-strong);
            background: #fff;
            color: var(--admin-text);
        }

        .admin-inline-form select,
        .admin-inline-form input {
            width: auto;
            min-width: 140px;
        }

        .admin-readonly-note {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.45rem 0.7rem;
            border-radius: 999px;
            background: #f1f5f9;
            color: var(--admin-text-soft);
            border: 1px solid var(--admin-border);
            font-size: 0.88rem;
            font-weight: 600;
        }

        .admin-info-card {
            background: var(--admin-surface);
            border: 1px solid var(--admin-border);
            border-radius: 1rem;
            padding: 1rem 1.05rem;
            box-shadow: var(--admin-shadow);
        }

        .admin-info-label {
            display: block;
            margin-bottom: 0.45rem;
            color: var(--admin-text-soft);
            font-size: 0.82rem;
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }

        .admin-info-value {
            margin: 0;
            font-weight: 600;
            line-height: 1.5;
        }

        .admin-info-helper {
            margin: 0.35rem 0 0;
            color: var(--admin-text-soft);
            font-size: 0.92rem;
            line-height: 1.45;
        }

        .admin-history {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            gap: 0.8rem;
        }

        .admin-history-item {
            padding: 0.95rem 1rem;
            border: 1px solid var(--admin-border);
            border-radius: 0.9rem;
            background: #fff;
        }

        .admin-history-meta {
            margin-top: 0.35rem;
            color: var(--admin-text-soft);
            font-size: 0.92rem;
        }

        .admin-table-note {
            display: block;
            color: var(--admin-text-soft);
            font-size: 0.9rem;
            margin-top: 0.35rem;
            line-height: 1.45;
        }

        @media (max-width: 960px) {
            .admin-layout {
                grid-template-columns: 1fr;
            }

            .admin-main {
                padding: 1rem;
            }

            .admin-page-header {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>
</head>
<body>
<div class="admin-layout">
    <?php require VIEW_PATH . '/admin/partials/sidebar.php'; ?>
    <main class="admin-main">
        <div class="admin-shell">
        <?php $success = flash('success'); $warning = flash('warning'); $error = flash('error'); ?>
        <?php if ($success): ?><?php $message = $success; $type = 'success'; require VIEW_PATH . '/components/alert.php'; ?><?php endif; ?>
        <?php if ($warning): ?><?php $message = $warning; $type = 'warning'; require VIEW_PATH . '/components/alert.php'; ?><?php endif; ?>
        <?php if ($error): ?><?php $message = $error; $type = 'error'; require VIEW_PATH . '/components/alert.php'; ?><?php endif; ?>
