<?php
/**
 * Customer Layout — Header partial
 * Available vars: $currentUser, $csrfToken, $cartCount, $siteSettings (from BaseController)
 */

$cartCount        = $_SESSION['cart_count'] ?? 0;
$wishlistCount    = $_SESSION['wishlist_count'] ?? 0;
// $siteSettings is already injected by BaseController::render() — do NOT overwrite it
if (empty($siteSettings)) {
    $siteSettings = $_SESSION['site_settings'] ?? [];
}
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

    <!-- Favicon (dynamic from settings) -->
    <?php
    $faviconUrl = $siteSettings['site_favicon'] ?? '';
    if ($faviconUrl):
    ?>
    <link rel="icon" href="<?= htmlspecialchars($faviconUrl) ?>">
    <link rel="apple-touch-icon" href="<?= htmlspecialchars($faviconUrl) ?>">
    <?php else: ?>
    <link rel="icon" type="image/x-icon" href="/assets/img/favicon.ico">
    <link rel="apple-touch-icon"         href="/assets/img/apple-touch-icon.png">
    <?php endif; ?>

    <!-- CSRF -->
    <meta name="csrf-token" content="<?= $this->escape($csrfToken) ?>">

    <!-- Stylesheets -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="/assets/css/design-system.css?v=<?= time() ?>">
    <link rel="stylesheet" href="/assets/css/main.css?v=<?= time() ?>">
    <?php if (!empty($extraCss)): ?>
        <?php foreach ($extraCss as $css): ?>
            <link rel="stylesheet" href="<?= $this->escape($css) ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    <style>
    .site-nav__item.has-dropdown { position: relative; }
    .site-nav__dropdown {
        position: absolute; top: 100%; left: 0; min-width: 200px;
        background: #fff; box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        border-radius: 8px; padding: 0.5rem 0;
        opacity: 0; visibility: hidden; transform: translateY(10px);
        transition: all 0.3s ease; z-index: 100;
    }
    .site-nav__item.has-dropdown:hover .site-nav__dropdown {
        opacity: 1; visibility: visible; transform: translateY(0);
    }
    .site-nav__dropdown-link {
        display: block; padding: 0.75rem 1.5rem; color: #4b5563;
        font-size: 0.9rem; font-weight: 500; text-decoration: none;
        transition: background 0.2s, color 0.2s;
    }
    .site-nav__dropdown-link:hover {
        background: #f3f4f6; color: #1B4D4D;
    }
    </style>
</head>
<body>

<!-- Skip link for accessibility -->
<a href="#main-content" class="skip-link">Skip to main content</a>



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
            <?php
            $headerLogo = $siteSettings['site_logo'] ?? '';
            if ($headerLogo):
            ?>
                <img src="<?= htmlspecialchars($headerLogo) ?>" alt="Aadeo Vibes" style="height:42px;width:auto;object-fit:contain;">
            <?php else: ?>
                <span class="site-logo__text">Aadeo <span>Vibes</span></span>
            <?php endif; ?>
        </a>

        <!-- Desktop Navigation -->
        <nav class="site-nav" aria-label="Main navigation">
            <div class="site-nav__item">
                <a href="/new-arrivals" class="site-nav__link">New Arrivals ✨</a>
            </div>
            <?php if (!empty($topCategories)): ?>
                <?php foreach ($topCategories as $category): ?>
                    <div class="site-nav__item <?= !empty($category['children']) ? 'has-dropdown' : '' ?>">
                        <a href="/category/<?= $this->escape($category['slug']) ?>" class="site-nav__link">
                            <?= $this->escape($category['name']) ?>
                        </a>
                        <?php if (!empty($category['children'])): ?>
                            <div class="site-nav__dropdown">
                                <?php foreach ($category['children'] as $child): ?>
                                    <a href="/category/<?= $this->escape($child['slug']) ?>" class="site-nav__dropdown-link">
                                        <?= $this->escape($child['name']) ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            <div class="site-nav__item">
                <a href="/shop?sale=1" class="site-nav__link" style="color: var(--color-cta);">Sale 🔥</a>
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
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                <span class="header-icon-btn__badge" data-wishlist-count style="display:<?= $wishlistCount > 0 ? 'flex' : 'flex' ?>"><?= $wishlistCount ?></span>
            </a>

            <!-- Cart -->
            <button class="header-icon-btn" data-cart-open aria-label="Shopping cart (<?= $cartCount ?> items)">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                <span class="header-icon-btn__badge" data-cart-count style="display:flex"><?= $cartCount ?></span>
            </button>

            <!-- Account -->
            <?php if ($currentUser): ?>
                <div class="site-nav__item">
                    <a href="/account" class="header-icon-btn" aria-label="My account">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </a>
                </div>
            <?php else: ?>
                <a href="/login" class="header-icon-btn" aria-label="Sign in">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </a>
                <a href="/login" class="btn btn--secondary btn--sm hidden-mobile" style="margin-left:0.5rem;">Sign in</a>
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
            <a href="/new-arrivals" class="mobile-nav__link">New Arrivals ✨</a>
            <?php if (!empty($topCategories)): ?>
                <?php foreach ($topCategories as $category): ?>
                    <a href="/category/<?= $this->escape($category['slug']) ?>" class="mobile-nav__link"><?= $this->escape($category['name']) ?></a>
                    <?php if (!empty($category['children'])): ?>
                        <?php foreach ($category['children'] as $child): ?>
                            <a href="/category/<?= $this->escape($child['slug']) ?>" class="mobile-nav__link" style="padding-left: 2rem; font-size: 1rem; color: #6b7280;">- <?= $this->escape($child['name']) ?></a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
            <a href="/shop?sale=1"  class="mobile-nav__link" style="color:var(--color-cta)">Sale 🔥</a>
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
