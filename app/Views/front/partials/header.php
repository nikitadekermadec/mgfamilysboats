<?php
$brandName = (string) site_setting('company_name', config('front.brand.name', "MG Family Boats"));
$brandSignature = (string) config('front.brand.signature', 'Electric Lagoon Escape');
$brandLogo = asset('images/brand/mg-family-boats-logo.png');
$pageDescription = (string) ($pageDescription ?? config('front.brand.description', 'Location de bateaux sans permis à Marie-Galante.'));
$navItems = [
    ['label' => 'Accueil', 'href' => '/'],
    ['label' => 'Nos bateaux', 'href' => '/boats'],
    ['label' => 'Réserver', 'href' => '/reservation'],
    ['label' => 'À propos', 'href' => '/about'],
];
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e((string) ($pageTitle ?? config('app.name'))); ?> | <?= e((string) config('app.name')); ?></title>
    <meta name="description" content="<?= e($pageDescription); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Sora:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')); ?>">
</head>
<body class="site-front">
<header class="site-header" data-site-header>
    <nav class="navbar navbar-expand-lg">
        <div class="container py-3">
            <a class="navbar-brand site-brand" href="/" aria-label="<?= e($brandName); ?>">
                <img class="site-brand-logo" src="<?= e($brandLogo); ?>" alt="<?= e($brandName . ' - ' . $brandSignature); ?>">
            </a>

            <div class="d-flex align-items-center gap-2 order-lg-3">
                <a href="/contact" class="btn btn-dark rounded-pill px-4 site-contact-pill">Contact</a>
                <button class="navbar-toggler border-0 shadow-none p-0" type="button" data-bs-toggle="collapse" data-bs-target="#siteNavbar" aria-controls="siteNavbar" aria-expanded="false" aria-label="Ouvrir le menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse justify-content-center" id="siteNavbar">
                <ul class="navbar-nav align-items-lg-center gap-lg-2 site-nav-list">
                    <?php foreach ($navItems as $item): ?>
                        <li class="nav-item">
                            <a
                                class="nav-link <?= is_current_path((string) $item['href']) ? 'active' : ''; ?>"
                                href="<?= e((string) $item['href']); ?>"
                                <?= is_current_path((string) $item['href']) ? 'aria-current="page"' : ''; ?>
                            >
                                <?= e((string) $item['label']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>

<main class="site-main">
    <div class="container site-flash-shell">
        <?php $success = flash('success'); $error = flash('error'); ?>
        <?php if ($success): ?><?php $message = $success; $type = 'success'; require VIEW_PATH . '/components/alert.php'; ?><?php endif; ?>
        <?php if ($error): ?><?php $message = $error; $type = 'error'; require VIEW_PATH . '/components/alert.php'; ?><?php endif; ?>
    </div>
