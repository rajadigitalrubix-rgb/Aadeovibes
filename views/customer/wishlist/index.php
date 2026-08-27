<?php
/**
 * Customer Wishlist View
 */
require VIEWS_PATH . '/customer/layouts/header.php';
?>

<div class="container" style="padding-top: var(--space-8); padding-bottom: var(--space-16); min-height: 60vh;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-8);">
        <h1 style="font-family: var(--font-heading); font-size: var(--text-3xl);">My Wishlist</h1>
        <a href="/shop" class="btn btn--outline">Continue Shopping</a>
    </div>

    <?php if (!empty($flash['success'])): ?>
        <div class="alert alert--success" style="margin-bottom: var(--space-6);">
            <?= htmlspecialchars($flash['success']) ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($flash['info'])): ?>
        <div class="alert alert--info" style="margin-bottom: var(--space-6);">
            <?= htmlspecialchars($flash['info']) ?>
        </div>
    <?php endif; ?>

    <?php if (empty($products)): ?>
        <div class="empty-state" style="padding: var(--space-12) 0; background: var(--color-gray-50); border-radius: var(--radius-lg);">
            <div class="empty-state__icon" style="font-size: 4rem; color: var(--color-gray-300); margin-bottom: var(--space-4);">❤️</div>
            <div class="empty-state__title" style="font-size: var(--text-xl); font-weight: var(--weight-bold); margin-bottom: var(--space-2);">Your wishlist is empty</div>
            <p class="empty-state__description" style="color: var(--color-gray-500); margin-bottom: var(--space-6);">Save items you love here and buy them later.</p>
            <a href="/shop" class="btn btn--primary">Discover Products</a>
        </div>
    <?php else: ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: var(--space-6);">
            <?php foreach ($products as $product): ?>
                <div class="product-card" style="border: 1px solid var(--color-gray-200); border-radius: var(--radius-md); overflow: hidden; background: white; transition: box-shadow 0.3s ease;">
                    
                    <a href="/product/<?= htmlspecialchars($product['slug']) ?>" style="display: block; position: relative;">
                        <img src="<?= htmlspecialchars($product['featured_image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width: 100%; height: 300px; object-fit: cover;">
                        <?php if ($product['sale_price'] && $product['sale_price'] < $product['base_price']): ?>
                            <span class="badge badge--primary" style="position: absolute; top: var(--space-3); left: var(--space-3);">Sale</span>
                        <?php endif; ?>
                    </a>
                    
                    <div style="padding: var(--space-4);">
                        <div style="color: var(--color-gray-500); font-size: var(--text-xs); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: var(--space-1);">
                            <?= htmlspecialchars($product['category_name'] ?? 'Clothing') ?>
                        </div>
                        <h3 style="font-size: var(--text-lg); margin-bottom: var(--space-2);">
                            <a href="/product/<?= htmlspecialchars($product['slug']) ?>" style="color: inherit; text-decoration: none;">
                                <?= htmlspecialchars($product['name']) ?>
                            </a>
                        </h3>
                        
                        <div style="display: flex; align-items: center; gap: var(--space-2); margin-bottom: var(--space-4);">
                            <?php if ($product['sale_price'] && $product['sale_price'] < $product['base_price']): ?>
                                <span style="font-weight: var(--weight-bold); color: var(--color-charcoal); font-size: var(--text-lg);">₹<?= number_format((float)$product['sale_price'], 2) ?></span>
                                <span style="color: var(--color-gray-400); text-decoration: line-through; font-size: var(--text-sm);">₹<?= number_format((float)$product['base_price'], 2) ?></span>
                            <?php else: ?>
                                <span style="font-weight: var(--weight-bold); color: var(--color-charcoal); font-size: var(--text-lg);">₹<?= number_format((float)$product['base_price'], 2) ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <div style="display: flex; gap: var(--space-2);">
                            <form action="/cart/add" method="POST" style="flex: 1;">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn--primary" style="width: 100%;">Add to Cart</button>
                            </form>
                            
                            <form action="/wishlist/remove" method="POST">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <button type="submit" class="btn btn--outline" style="width: 48px; padding: 0; display: flex; align-items: center; justify-content: center; border-color: var(--color-error); color: var(--color-error);" title="Remove from Wishlist">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<?php require VIEWS_PATH . '/customer/layouts/footer.php'; ?>
