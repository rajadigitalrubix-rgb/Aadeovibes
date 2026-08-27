<?php
/**
 * Customer Layout — Header partial
 * Included in: views/customer/layouts/main.php
 *
 * Available vars:
 * - $currentUser (array|null)
 * - $csrfToken   (string)
 * - $cartCount   (int) — injected by BaseController
 */

$cartCount     = $_SESSION['cart_count'] ?? 0;
$wishlistCount = $_SESSION['wishlist_count'] ?? 0;
$siteSettings  = $_SESSION['site_settings'] ?? [];
$announcementText = $siteSettings['announcement_text'] ?? 'Free shipping on orders above ₹999 | Use code WELCOME10 for 10% off';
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

    <!-- JSON-LD Schema Markup for Products -->
    <?php if (isset($product)): ?>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org/",
      "@type": "Product",
      "name": "<?= $this->escape($product['name']) ?>",
      "description": "<?= $this->escape($pageDescription ?? $product['name']) ?>",
      "sku": "<?= $this->escape($product['sku']) ?>",
      "offers": {
        "@type": "Offer",
        "priceCurrency": "INR",
        "price": "<?= $product['price'] ?>",
        "availability": "<?= $product['stock_quantity'] > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock' ?>"
      }
    }
    </script>
    <?php endif; ?>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/assets/img/favicon.ico">
    <link rel="apple-touch-icon"         href="/assets/img/apple-touch-icon.png">

    <!-- CSRF -->
    <meta name="csrf-token" content="<?= $this->escape($csrfToken) ?>">

    <!-- Stylesheets -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="/assets/css/design-system.css">
    <link rel="stylesheet" href="/assets/css/main.css">
    <?php if (!empty($extraCss)): ?>
        <?php foreach ($extraCss as $css): ?>
            <link rel="stylesheet" href="<?= $this->escape($css) ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>

<!-- Skip link for accessibility -->
<a href="#main-content" class="skip-link">Skip to main content</a>

<!-- Announcement Bar -->
<div id="announcement-bar" class="announcement-bar" role="banner">
    <p class="announcement-bar__text"><?= $this->escape($announcementText) ?></p>
    <button class="announcement-bar__close" aria-label="Close announcement">✕</button>
</div>

<!-- Site Header -->
<header class="site-header" role="banner">
    <div class="container site-header__inner">

        <!-- Mobile Menu Toggle -->
        <button class="mobile-menu-toggle" data-mobile-menu aria-label="Open menu" aria-expanded="false">
            <span class="mobile-menu-toggle__line"></span>
            <span class="mobile-menu-toggle__line"></span>
            <span class="mobile-menu-toggle__line"></span>
        </button>

        <!-- Logo -->
        <a href="/" class="site-logo" aria-label="Aadeo Vibes home">
            <span class="site-logo__text">Aadeo <span>Vibes</span></span>
        </a>

        <!-- Desktop Navigation -->
        <nav class="site-nav" aria-label="Main navigation">
            <div class="site-nav__item">
                <a href="/products" class="site-nav__link">New Arrivals</a>
            </div>
            <div class="site-nav__item">
                <a href="/category/women" class="site-nav__link">Women ▾</a>
                <div class="site-nav__dropdown">
                    <a href="/category/women/tops" class="site-nav__dropdown-item">Tops & Blouses</a>
                    <a href="/category/women/dresses" class="site-nav__dropdown-item">Dresses</a>
                    <a href="/category/women/bottoms" class="site-nav__dropdown-item">Bottoms</a>
                    <a href="/category/women/western" class="site-nav__dropdown-item">Western Wear</a>
                    <a href="/category/women/ethnic" class="site-nav__dropdown-item">Ethnic Wear</a>
                </div>
            </div>
            <div class="site-nav__item">
                <a href="/category/men" class="site-nav__link">Men ▾</a>
                <div class="site-nav__dropdown">
                    <a href="/category/men/shirts" class="site-nav__dropdown-item">Shirts</a>
                    <a href="/category/men/t-shirts" class="site-nav__dropdown-item">T-Shirts</a>
                    <a href="/category/men/bottoms" class="site-nav__dropdown-item">Trousers & Jeans</a>
                    <a href="/category/men/ethnic" class="site-nav__dropdown-item">Ethnic Wear</a>
                </div>
            </div>
            <div class="site-nav__item">
                <a href="/category/accessories" class="site-nav__link">Accessories</a>
            </div>
            <div class="site-nav__item">
                <a href="/products?sale=1" class="site-nav__link" style="color: var(--color-cta);">Sale 🔥</a>
            </div>
        </nav>

        <!-- Header Actions -->
        <div class="header-actions">
            <!-- Search -->
            <div class="header-search hidden-mobile">
                <span class="header-search__icon" aria-hidden="true">🔍</span>
                <input
                    type="search"
                    id="search-input-main"
                    class="header-search__input"
                    placeholder="Search for products..."
                    autocomplete="off"
                    aria-label="Search products"
                    role="combobox"
                    aria-haspopup="listbox"
                    aria-autocomplete="list"
                    aria-expanded="false"
                >
                <div id="search-suggestions" class="search-suggestions" role="listbox" hidden></div>
            </div>

            <!-- Wishlist -->
            <a href="<?= $currentUser ? '/wishlist' : '/login?redirect=/wishlist' ?>"
               class="header-icon-btn"
               aria-label="Wishlist (<?= $wishlistCount ?> items)">
                <span aria-hidden="true">♡</span>
                <?php if ($wishlistCount > 0): ?>
                    <span class="header-icon-btn__badge" data-wishlist-count><?= $wishlistCount ?></span>
                <?php endif; ?>
            </a>

            <!-- Cart -->
            <button class="header-icon-btn" data-cart-open aria-label="Shopping cart (<?= $cartCount ?> items)">
                <span aria-hidden="true">🛍️</span>
                <span class="header-icon-btn__badge" data-cart-count style="display: <?= $cartCount > 0 ? 'flex' : 'none' ?>">
                    <?= $cartCount ?>
                </span>
            </button>

            <!-- Account -->
            <?php if ($currentUser): ?>
                <div class="site-nav__item">
                    <a href="/account" class="header-icon-btn" aria-label="My account">
                        <span aria-hidden="true">👤</span>
                    </a>
                </div>
            <?php else: ?>
                <a href="/login" class="btn btn--secondary btn--sm hidden-mobile">Sign in</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<!-- Mobile Drawer -->
<nav id="mobile-drawer" class="mobile-drawer" aria-label="Mobile menu" aria-hidden="true">
    <div class="mobile-drawer__overlay"></div>
    <div class="mobile-drawer__panel">
        <div class="mobile-drawer__header">
            <span class="site-logo__text">Aadeo <span style="color:var(--color-cta)">Vibes</span></span>
            <button class="modal__close mobile-drawer__close" aria-label="Close menu">✕</button>
        </div>

        <div class="mobile-nav">
            <a href="/products"         class="mobile-nav__link">New Arrivals</a>
            <a href="/category/women"   class="mobile-nav__link">Women</a>
            <a href="/category/men"     class="mobile-nav__link">Men</a>
            <a href="/category/accessories" class="mobile-nav__link">Accessories</a>
            <a href="/products?sale=1"  class="mobile-nav__link" style="color:var(--color-cta)">Sale 🔥</a>
            <a href="/search"           class="mobile-nav__link">Search</a>
        </div>

        <div style="margin-top: var(--space-8);">
            <?php if ($currentUser): ?>
                <a href="/account" class="btn btn--dark btn--full">My Account</a>
            <?php else: ?>
                <a href="/login" class="btn btn--dark btn--full">Sign In</a>
                <a href="/register" class="btn btn--ghost btn--full" style="margin-top:var(--space-3)">Create Account</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Cart Sidebar -->
<div id="cart-sidebar" class="cart-sidebar" aria-label="Shopping cart" role="dialog" aria-modal="true">
    <div class="cart-sidebar__overlay"></div>
    <div class="cart-sidebar__panel">
        <div class="cart-sidebar__header">
            <span class="cart-sidebar__title">Your Cart</span>
            <button class="modal__close cart-sidebar__close" aria-label="Close cart">✕</button>
        </div>
        <div class="cart-sidebar__body">
            <div class="empty-state">
                <div class="empty-state__icon">🛍️</div>
                <div class="empty-state__title">Your cart is empty</div>
                <p class="empty-state__description">Add some items to get started.</p>
            </div>
        </div>
        <div class="cart-sidebar__footer">
            <a href="/cart" class="btn btn--primary btn--full">View Cart & Checkout</a>
        </div>
    </div>
</div>

<!-- Toast Container (JS inserts toasts here) -->
<div class="toast-container" aria-live="polite"></div>

<!-- Main Content -->
<main id="main-content">
