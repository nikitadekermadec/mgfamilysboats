<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title><?= e((string) ($pageTitle ?? 'Admin')); ?> | Admin - <?= e((string) config('app.name')); ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/app.css')); ?>">
    <style>
                :root {
                    --admin-bg: #eef4f8;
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
                    --admin-shadow: 0 16px 38px rgba(15, 23, 42, 0.07);
                    --admin-shadow-strong: 0 24px 70px rgba(15, 23, 42, 0.12);
                }

        * {
            box-sizing: border-box;
        }

                body {
                    margin: 0;
                    background:
                        radial-gradient(circle at top left, rgba(59, 130, 246, 0.12), transparent 30rem),
                        linear-gradient(180deg, #f8fafc 0%, var(--admin-bg) 100%);
                    color: var(--admin-text);
                    font-family: "Manrope", "Segoe UI", system-ui, -apple-system, sans-serif;
                }

                .admin-layout {
                    display: grid;
                    grid-template-columns: 280px 1fr;
                    min-height: 100vh;
                }

                .admin-main {
                    padding: clamp(1rem, 2vw, 1.75rem);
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
                    margin-bottom: 1.4rem;
                    padding: 1.15rem 1.25rem;
                    border: 1px solid rgba(226, 232, 240, 0.9);
                    border-radius: 1.15rem;
                    background: rgba(255, 255, 255, 0.86);
                    box-shadow: var(--admin-shadow);
                }

                .admin-page-title {
                    margin: 0;
                    font-size: clamp(1.65rem, 3vw, 2.15rem);
                    line-height: 1.08;
                    letter-spacing: -0.02em;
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
                    border-radius: 1.15rem;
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
                    font-size: 1.18rem;
                    line-height: 1.2;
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
                    border-radius: 1.15rem;
                    padding: 1.2rem;
                    box-shadow: var(--admin-shadow);
                }

                .admin-stat-card:first-child {
                    border-color: rgba(245, 158, 11, 0.32);
                    background: linear-gradient(180deg, #fff 0%, #fffbeb 100%);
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
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
            overscroll-behavior-inline: contain;
            background: var(--admin-surface);
            border: 1px solid var(--admin-border);
                    border-radius: 1.15rem;
                    box-shadow: var(--admin-shadow);
            scrollbar-width: thin;
            scrollbar-color: var(--admin-border-strong) transparent;
        }

        .admin-table-card::-webkit-scrollbar {
            height: 0.55rem;
        }

        .admin-table-card::-webkit-scrollbar-thumb {
            background: var(--admin-border-strong);
            border-radius: 999px;
        }

        .admin-table-card::-webkit-scrollbar-track {
            background: transparent;
        }

        .admin-table {
            width: 100%;
            min-width: 820px;
            border-collapse: separate;
            border-spacing: 0;
            background: var(--admin-surface);
        }

                .admin-table thead th {
                    padding: 0.95rem 1rem;
            text-align: left;
            font-size: 0.8rem;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            color: var(--admin-text-soft);
                    background: #f1f5f9;
                    border-bottom: 1px solid var(--admin-border);
                }

                .admin-table tbody td {
                    padding: 1.05rem 1rem;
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
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease, background 0.18s ease;
        }

        .admin-btn-link:hover,
        .admin-btn-primary:hover,
        .admin-btn-secondary:hover,
        .admin-btn-danger:hover,
        .admin-btn-muted:hover {
            transform: translateY(-1px);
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
            border-color: #94a3b8;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.06);
        }

        .admin-btn-secondary:hover {
            background: #f8fafc;
            border-color: #64748b;
        }

        .admin-btn-danger {
            color: #fff;
            background: var(--admin-danger);
            border-color: var(--admin-danger);
            box-shadow: 0 10px 24px rgba(185, 28, 28, 0.18);
        }

        .admin-btn-danger:hover {
            background: #991b1b;
            border-color: #991b1b;
        }

        .admin-btn-muted {
            color: var(--admin-text-soft);
            background: var(--admin-surface-soft);
            border-color: var(--admin-border);
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible,
        .admin-btn-link:focus-visible,
        .admin-btn-primary:focus-visible,
        .admin-btn-secondary:focus-visible,
        .admin-btn-danger:focus-visible,
        .admin-btn-muted:focus-visible {
            outline: 3px solid rgba(29, 78, 216, 0.55);
            outline-offset: 3px;
            box-shadow: 0 0 0 0.22rem rgba(147, 197, 253, 0.38);
        }

        a:focus:not(:focus-visible),
        button:focus:not(:focus-visible) {
            outline: none;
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
                    border-radius: 1.15rem;
                    padding: 1.1rem 1.15rem;
                    box-shadow: var(--admin-shadow);
                }

                .admin-info-card:hover,
                .admin-stat-card:hover,
                .admin-card:hover {
                    border-color: var(--admin-border-strong);
                }

                .admin-info-card--payment {
                    border-color: rgba(29, 78, 216, 0.18);
                    background: linear-gradient(180deg, #fff 0%, var(--admin-primary-soft) 100%);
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

                .admin-sidebar {
                    position: sticky;
                    top: 0;
                    align-self: start;
                    min-height: 100vh;
                    padding: 1.25rem;
                    color: #fff;
                    background:
                        radial-gradient(circle at top left, rgba(59, 130, 246, 0.22), transparent 16rem),
                        linear-gradient(180deg, #0f172a 0%, #111827 100%);
                    border-right: 1px solid rgba(148, 163, 184, 0.2);
                }

                .admin-sidebar-brand {
                    padding-bottom: 1rem;
                    border-bottom: 1px solid rgba(148, 163, 184, 0.18);
                }

                .admin-sidebar-brand h2 {
                    margin: 0;
                    font-size: 1.2rem;
                    letter-spacing: -0.01em;
                }

                .admin-sidebar-brand p {
                    margin: 0.35rem 0 0;
                    color: #cbd5e1;
                    line-height: 1.45;
                    font-size: 0.92rem;
                }

                .admin-sidebar-nav {
                    display: grid;
                    gap: 0.35rem;
                    margin-top: 1rem;
                }

                .admin-sidebar-link {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 0.75rem;
                    min-height: 2.75rem;
                    padding: 0.72rem 0.9rem;
                    border: 1px solid transparent;
                    border-radius: 0.9rem;
                    color: #cbd5e1;
                    text-decoration: none;
                    font-weight: 650;
                    transition: background 0.18s ease, border-color 0.18s ease, color 0.18s ease, transform 0.18s ease;
                }

                .admin-sidebar-link:hover,
                .admin-sidebar-link.is-active {
                    color: #fff;
                    background: rgba(255, 255, 255, 0.12);
                    border-color: rgba(255, 255, 255, 0.18);
                    transform: translateX(2px);
                }

                .admin-sidebar-link.is-maintenance {
                    color: #94a3b8;
                    font-size: 0.95rem;
                }

                .admin-sidebar-section {
                    margin: 0.9rem 0 0.2rem;
                    padding: 0 0.9rem;
                    color: #94a3b8;
                    font-size: 0.72rem;
                    font-weight: 800;
                    letter-spacing: 0.08em;
                    text-transform: uppercase;
                }

                .admin-sidebar-logout {
                    margin-top: 1rem;
                }

                .admin-sidebar-logout .btn {
                    width: 100%;
                    min-height: 2.75rem;
                    background: #334155;
                    color: #fff;
                    border-radius: 999px;
                }

                .admin-settings-form {
                    display: grid;
                    gap: 1rem;
                }

                .admin-form-section {
                    display: grid;
                    gap: 0.85rem;
                    padding: 1rem;
                    border: 1px solid var(--admin-border);
                    border-radius: 1rem;
                    background: var(--admin-surface-soft);
                }

                .admin-form-section h2 {
                    margin: 0;
                    font-size: 1.05rem;
                }

                .admin-form-label {
                    display: grid;
                    gap: 0.4rem;
                    color: var(--admin-text);
                    font-weight: 650;
                }

                .admin-form-helper {
                    color: var(--admin-text-soft);
                    font-size: 0.9rem;
                    line-height: 1.45;
                }

                .admin-danger-zone {
                    border-color: #fca5a5;
                    border-left: 6px solid var(--admin-danger);
                    background: linear-gradient(180deg, #fff 0%, var(--admin-danger-soft) 100%);
                }

                @media (max-width: 960px) {
                    .admin-layout {
                        grid-template-columns: 1fr;
                    }

                    .admin-sidebar {
                        position: static;
                        min-height: 0;
                        padding: 0.8rem;
                        border-right: 0;
                        border-bottom: 1px solid rgba(148, 163, 184, 0.2);
                    }

                    .admin-sidebar-brand {
                        padding-bottom: 0.75rem;
                    }

                    .admin-sidebar-nav {
                        grid-template-columns: repeat(auto-fit, minmax(9rem, 1fr));
                        gap: 0.45rem;
                    }

                    .admin-sidebar-section {
                        grid-column: 1 / -1;
                        margin-top: 0.45rem;
                    }

                    .admin-sidebar-link {
                        min-height: 2.45rem;
                        padding: 0.62rem 0.75rem;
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
