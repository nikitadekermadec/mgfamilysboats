<?php
$brandName = (string) site_setting('company_name', config('front.brand.name', "MG Family Boats"));
$brandSignature = (string) config('front.brand.signature', 'Electric Lagoon Escape');
$brandLogo = asset('images/brand/mg-family-boats-logo.png');
$pageDescription = (string) ($pageDescription ?? t('meta.default_description'));
$appName = (string) config('app.name');
$pageTitleText = (string) ($pageTitle ?? $appName);
$documentTitle = $pageTitleText === $appName ? $appName : $pageTitleText . ' | ' . $appName;
$robots = (string) ($robots ?? 'index, follow');
$currentPath = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
$ogImage = production_url('assets/' . ltrim((string) config('front.seo.og_image', 'images/site/saint-louis-bay.webp'), '/'));
$hasMarineAmbient = (bool) ($marineAmbient ?? false);
$marineAmbientCssPath = public_path('assets/css/marine-ambient.css');
$marineAmbientCssVersion = is_file($marineAmbientCssPath) ? (string) filemtime($marineAmbientCssPath) : (string) time();
$frontPremiumCssPath = public_path('assets/css/front-premium.css');
$frontPremiumCssVersion = is_file($frontPremiumCssPath) ? (string) filemtime($frontPremiumCssPath) : (string) time();
$companyWhatsapp = (string) site_setting('company_whatsapp', config('front.contact.whatsapp', ''));
$whatsappHref = preg_replace('/[^\d]/', '', $companyWhatsapp) ?: $companyWhatsapp;
$languages = supported_locales();
$currentLanguage = current_locale();
$currentLanguageInfo = locale_info($currentLanguage);
$defaultLanguage = (string) config('i18n.default', 'fr');
$canonicalPath = localized_path($currentPath !== '' ? $currentPath : '/', [], $currentLanguage, $currentLanguage !== $defaultLanguage);
$canonicalUrl = production_url($canonicalPath);
$ogLocales = ['fr' => 'fr_FR', 'en' => 'en_GB', 'es' => 'es_ES', 'ru' => 'ru_RU'];
$navItems = [
    ['label' => t('nav.included'), 'href' => '/#included'],
    ['label' => t('nav.availability'), 'href' => '/#availability'],
    ['label' => t('nav.contact'), 'href' => '/#contact'],
];
?>
<!doctype html>
<html lang="<?= e((string) ($currentLanguageInfo['html'] ?? $currentLanguage)); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($documentTitle); ?></title>
    <meta name="description" content="<?= e($pageDescription); ?>">
    <meta name="robots" content="<?= e($robots); ?>">
    <link rel="canonical" href="<?= e($canonicalUrl); ?>">
    <meta property="og:url" content="<?= e($canonicalUrl); ?>">
    <?php foreach ($languages as $code => $language): ?>
        <?php $alternatePath = localized_path($currentPath !== '' ? $currentPath : '/', [], (string) $code, (string) $code !== $defaultLanguage); ?>
        <link rel="alternate" hreflang="<?= e((string) ($language['html'] ?? $code)); ?>" href="<?= e(production_url($alternatePath)); ?>">
    <?php endforeach; ?>
    <link rel="alternate" hreflang="x-default" href="<?= e(production_url(localized_path($currentPath !== '' ? $currentPath : '/', [], $defaultLanguage, false))); ?>">
    <meta property="og:title" content="<?= e($documentTitle); ?>">
    <meta property="og:description" content="<?= e($pageDescription); ?>">
    <meta property="og:image" content="<?= e($ogImage); ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="<?= e((string) ($ogLocales[$currentLanguage] ?? 'fr_FR')); ?>">
    <link rel="icon" href="<?= e(url('favicon.ico')); ?>" sizes="any">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= e(url('favicon-16x16.png')); ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= e(url('favicon-32x32.png')); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= e(url('apple-touch-icon.png')); ?>">
    <link rel="manifest" href="<?= e(url('site.webmanifest')); ?>">
    <meta name="theme-color" content="<?= e((string) config('front.seo.theme_color', '#0d4265')); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Manrope:wght@400;500;600;700;800&family=Sora:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')); ?>">
    <link rel="stylesheet" href="<?= e(asset('css/front-premium.css') . '?v=' . $frontPremiumCssVersion); ?>">
    <?php if ($hasMarineAmbient): ?>
        <link rel="stylesheet" href="<?= e(asset('css/marine-ambient.css') . '?v=' . $marineAmbientCssVersion); ?>">
    <?php endif; ?>
</head>
<body class="site-front">
<header class="site-header" data-site-header>
    <nav class="navbar navbar-expand-lg">
        <div class="container py-3 premium-nav-shell">
            <a class="navbar-brand site-brand" href="<?= e(localized_path('/')); ?>" aria-label="<?= e($brandName); ?>">
                <img class="site-brand-logo" src="<?= e($brandLogo); ?>" alt="<?= e($brandName . ' - ' . $brandSignature); ?>">
            </a>

            <div class="d-flex align-items-center gap-2 order-lg-3">
                <div class="dropdown site-language-dropdown">
                    <button class="btn site-language-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="<?= e(t('nav.language_aria')); ?>">
                        <i class="bi bi-flag-fill" aria-hidden="true"></i>
                        <span><?= e($languages[$currentLanguage]['short']); ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end site-language-menu">
                        <?php foreach ($languages as $code => $language): ?>
                            <?php
                            $languageQuery = $_GET;
                            $languageQuery['lang'] = $code;
                            $languageHref = localized_path($currentPath !== '' ? $currentPath : '/', $languageQuery, $code, true);
                            ?>
                            <li>
                                <a class="dropdown-item <?= $currentLanguage === $code ? 'active' : ''; ?>" href="<?= e($languageHref); ?>" hreflang="<?= e($code); ?>">
                                    <span class="site-language-flag" aria-hidden="true"><?= e($language['flag']); ?></span>
                                    <span><?= e($language['label']); ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php if ($whatsappHref !== ''): ?>
                    <a href="https://wa.me/<?= e($whatsappHref); ?>" class="btn btn-outline-light rounded-pill px-3 site-whatsapp-pill" target="_blank" rel="noopener noreferrer">
                        <i class="bi bi-whatsapp"></i>
                        <span>WhatsApp</span>
                    </a>
                <?php endif; ?>
                <a href="<?= e(localized_path('/reservation')); ?>" class="btn btn-dark rounded-pill px-4 site-contact-pill"><?= e(t('nav.reserve')); ?></a>
                <button class="navbar-toggler border-0 shadow-none p-0 premium-menu-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#siteNavbar" aria-controls="siteNavbar" aria-expanded="false" aria-label="<?= e(t('nav.menu_aria')); ?>">
                    <span class="premium-menu-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse justify-content-center" id="siteNavbar">
                <ul class="navbar-nav align-items-lg-center gap-lg-2 site-nav-list">
                    <?php foreach ($navItems as $item): ?>
                        <li class="nav-item">
                            <a
                                class="nav-link <?= is_current_path((string) $item['href']) ? 'active' : ''; ?>"
                                href="<?= e(localized_path((string) $item['href'])); ?>"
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
