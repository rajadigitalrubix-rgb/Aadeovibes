<?php
/**
 * Admin Layout — Header partial
 */
$currentUser = $_SESSION['user_name'] ?? 'Admin';
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->escape($pageTitle ?? 'Admin Dashboard') ?> — Aadeo Vibes</title>
    
    <link rel="icon" type="image/x-icon" href="/assets/img/favicon.ico">
    <meta name="csrf-token" content="<?= $this->escape($csrfToken) ?>">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="/assets/css/design-system.css">
    <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body class="admin-body">

<div class="admin-layout">

<?php require __DIR__ . '/sidebar.php'; ?>

<!-- Main Content Area -->
<div class="admin-main">

    <!-- Header -->
    <header class="admin-header">
        <div class="admin-header__left">
            <button class="admin-menu-toggle" id="admin-menu-toggle" aria-label="Toggle Menu">☰</button>
            <div class="admin-header__search">
                <span class="admin-header__search-icon">🔍</span>
                <input type="search" class="admin-header__search-input" placeholder="Search orders, products, users...">
            </div>
        </div>
        <div class="admin-header__right">

            <a href="/" target="_blank" class="btn btn--outline btn--sm" style="margin-right: var(--space-4);">
                View Store
            </a>
            <div class="admin-header__user">
                <div class="admin-header__avatar">
                    <?= strtoupper(substr($currentUser, 0, 1)) ?>
                </div>
                <span class="hidden-mobile"><?= $this->escape($currentUser) ?></span>
            </div>
        </div>
    </header>

    <!-- Page Content -->
    <main class="admin-content">
        <?php if (!empty($flash['error'])): ?>
            <div class="alert alert--error" style="margin-bottom: var(--space-6);">
                <?= htmlspecialchars($flash['error']) ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($flash['success'])): ?>
            <div class="alert alert--success" style="margin-bottom: var(--space-6);">
                <?= htmlspecialchars($flash['success']) ?>
            </div>
        <?php endif; ?>
