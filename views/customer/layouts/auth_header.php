<?php
/**
 * Customer Layout — Auth Header partial
 * Minimal header without navigation for auth pages
 */

$siteSettings  = $_SESSION['site_settings'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- SEO -->
    <meta property="og:title"       content="<?= $this->escape($pageTitle ?? 'Aadeo Vibes') ?>">
    <meta property="og:description" content="<?= $this->escape($pageDescription ?? 'Premium fashion for every occasion.') ?>">
    <meta property="og:image"       content="<?= $this->escape(getenv('APP_URL') ?? '') ?>/assets/img/og-image.jpg">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/assets/img/favicon.ico">
    <link rel="apple-touch-icon"         href="/assets/img/apple-touch-icon.png">

    <!-- CSRF -->
    <meta name="csrf-token" content="<?= $this->escape($csrfToken) ?>">

    <!-- Stylesheets -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <title><?= $this->escape($pageTitle ?? 'Aadeo Vibes') ?></title>
    
    <link rel="stylesheet" href="/assets/css/design-system.css?v=<?= time() ?>">
    <link rel="stylesheet" href="/assets/css/main.css?v=<?= time() ?>">
    <?php if (!empty($extraCss)): ?>
        <?php foreach ($extraCss as $css): ?>
            <link rel="stylesheet" href="<?= $this->escape($css) ?>?v=<?= time() ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>

<!-- Toast Container (JS inserts toasts here) -->
<div class="toast-container" aria-live="polite"></div>

<!-- Main Content -->
<main id="main-content">
