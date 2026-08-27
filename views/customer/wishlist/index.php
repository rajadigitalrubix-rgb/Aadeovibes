<?php
/**
 * Customer Wishlist View
 */
require VIEWS_PATH . '/customer/layouts/header.php';
?>

<div class="container" style="padding-top: var(--space-8); padding-bottom: var(--space-16);">
    
    <div style="display: grid; grid-template-columns: 1fr; gap: var(--space-8);">
        <style>
            @media (min-width: 768px) {
                .account-layout { grid-template-columns: 250px 1fr; }
            }
        </style>
        <div class="account-layout" style="display: grid; gap: var(--space-8); align-items: start;">
            
            <!-- Sidebar -->
            <aside style="background: var(--color-gray-100); padding: var(--space-6); border-radius: var(--radius-lg);">
                <nav style="display: flex; flex-direction: column; gap: var(--space-2);">
                    <a href="/account" style="padding: var(--space-3); border-radius: var(--radius-md); color: var(--color-gray-600); text-decoration: none;">Dashboard</a>
                    <a href="/account/profile" style="padding: var(--space-3); border-radius: var(--radius-md); color: var(--color-gray-600); text-decoration: none;">Edit Profile</a>
                    <a href="/wishlist" style="padding: var(--space-3); background: var(--color-white); border-radius: var(--radius-md); font-weight: var(--weight-medium); color: var(--color-charcoal); text-decoration: none; box-shadow: var(--shadow-sm);">Wishlist</a>
                    <form action="/logout" method="POST" style="margin-top: var(--space-4);">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                        <button type="submit" style="width: 100%; text-align: left; padding: var(--space-3); background: none; border: none; color: var(--color-error); cursor: pointer; font-family: inherit; font-size: inherit;">Log Out</button>
                    </form>
                </nav>
            </aside>

            <!-- Main Content -->
            <div>
                <h1 style="font-family: var(--font-heading); font-size: var(--text-3xl); margin-bottom: var(--space-6);">
                    My Wishlist
                </h1>

                <?php if (empty($products)): ?>
                    <div class="empty-state" style="padding: var(--space-8) 0;">
                        <div class="empty-state__icon">♡</div>
                        <div class="empty-state__title">Your wishlist is empty</div>
                        <p class="empty-state__description">Save items you love to your wishlist.</p>
                        <a href="/shop" class="btn btn--outline" style="margin-top: var(--space-4);">Continue Shopping</a>
                    </div>
                <?php else: ?>
                    <div class="product-grid">
                        <?php foreach ($products as $prod): ?>
                            <div class="product-card">
                                <div class="product-card__image-wrap">
                                    <a href="/product/<?= htmlspecialchars($prod['slug']) ?>">
                                        <div style="width:100%; aspect-ratio: 3/4; background: var(--color-gray-200); display: flex; align-items: center; justify-content: center; color: var(--color-gray-400);">
                                            IMAGE
                                        </div>
                                    </a>
                                </div>
                                <div class="product-card__info">
                                    <h3 class="product-card__title">
                                        <a href="/product/<?= htmlspecialchars($prod['slug']) ?>"><?= htmlspecialchars($prod['name']) ?></a>
                                    </h3>
                                    <div class="product-card__price">
                                        <span class="current">₹<?= number_format((float)$prod['price'], 2) ?></span>
                                    </div>
                                    <div style="margin-top: var(--space-3);">
                                        <a href="/product/<?= htmlspecialchars($prod['slug']) ?>" class="btn btn--outline btn--sm btn--full">View Product</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            
        </div>
    </div>
</div>

<?php require VIEWS_PATH . '/customer/layouts/footer.php'; ?>
