<!DOCTYPE html>
<html lang="fr">
<head>
    <?php
    $currentPath = $currentPath ?? '/';
    $canonicalUrl = $canonicalUrl ?? (SITE_URL . $currentPath);
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title><?= e($pageTitle ?? 'Guerre en Iran') ?></title>
    <meta name="description" content="<?= e($pageDescription ?? 'Site d\'information sur le conflit en Iran') ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($pageTitle ?? 'Guerre en Iran') ?>">
    <meta property="og:description" content="<?= e($pageDescription ?? '') ?>">
    <meta property="og:url" content="<?= e($canonicalUrl) ?>">
    <meta property="og:locale" content="fr_FR">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($pageTitle ?? 'Guerre en Iran') ?>">
    <meta name="twitter:description" content="<?= e($pageDescription ?? '') ?>">

    <link rel="icon" type="image/svg+xml" href="<?= e(assetUrl('/static/images/favicon.svg')) ?>">

    <link rel="preload" as="style" href="<?= e(assetUrl('/static/css/style.css')) ?>" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="<?= e(assetUrl('/static/css/style.css')) ?>"></noscript>
</head>
<body>
    <a href="#main-content" class="skip-link">Aller au contenu principal</a>

    <header class="site-header">
        <div class="container">
            <div class="header-inner">
                <a href="/" class="logo">
                    <span class="logo-text">Guerre en Iran</span>
                    <span class="logo-tagline">Information & Analyses</span>
                </a>

                <button class="menu-toggle" aria-label="Menu" aria-expanded="false">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

                <nav class="main-nav" role="navigation" aria-label="Navigation principale">
                    <ul class="nav-list">
                        <li><a href="/" <?= $currentPath === '/' ? 'aria-current="page"' : '' ?>>Accueil</a></li>
                        <?php if (isset($categories)): ?>
                            <?php foreach ($categories as $cat): ?>
                                <li>
                                    <a href="/categorie/<?= e($cat['slug']) ?>"
                                       <?= str_starts_with($currentPath, '/categorie/' . $cat['slug']) ? 'aria-current="page"' : '' ?>>
                                        <?= e($cat['name']) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </header>
