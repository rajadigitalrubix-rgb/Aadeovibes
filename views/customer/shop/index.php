<?php
/**
 * Customer Shop / Category / Search View
 */
require VIEWS_PATH . '/customer/layouts/header.php';
?>

<div class="container" style="padding-top: var(--space-8); padding-bottom: var(--space-16);">
    
    <!-- Page Header -->
    <div style="margin-bottom: var(--space-8); text-align: center;">
        <h1 style="font-family: var(--font-heading); font-size: var(--text-4xl); margin-bottom: var(--space-2);">
            <?= htmlspecialchars($pageTitle) ?>
        </h1>
        <?php if (isset($category) && $category['description']): ?>
            <p style="color: var(--color-gray-500); max-width: 600px; margin: 0 auto;">
                <?= htmlspecialchars($category['description']) ?>
            </p>
        <?php elseif (isset($query)): ?>
            <p style="color: var(--color-gray-500);">Showing results for "<?= htmlspecialchars($query) ?>"</p>
        <?php endif; ?>
    </div>

    <div style="display: grid; grid-template-columns: 250px 1fr; gap: var(--space-8); align-items: start;">
        
        <!-- Sidebar (Filters) -->
        <aside class="shop-sidebar hidden-mobile">
            <div style="margin-bottom: var(--space-8);">
                <h3 style="font-size: var(--text-lg); margin-bottom: var(--space-4); border-bottom: 1px solid var(--color-gray-200); padding-bottom: var(--space-2);">Categories</h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: var(--space-2);">
                        <a href="/shop" style="color: <?= !isset($category) && !isset($query) ? 'var(--color-charcoal); font-weight: bold;' : 'var(--color-gray-600);' ?> text-decoration: none;">All Products</a>
                    </li>
                    <?php foreach ($categories as $cat): ?>
                        <li style="margin-bottom: var(--space-2);">
                            <a href="/category/<?= htmlspecialchars($cat['slug']) ?>" 
                               style="color: <?= (isset($category) && $category['id'] == $cat['id']) ? 'var(--color-charcoal); font-weight: bold;' : 'var(--color-gray-600);' ?> text-decoration: none;">
                                <?= htmlspecialchars($cat['name']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>

        <!-- Product Grid -->
        <main>
            <!-- Sort & Filter Toggle (Mobile) -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-6); padding-bottom: var(--space-4); border-bottom: 1px solid var(--color-gray-200);">
                <span style="color: var(--color-gray-500); font-size: var(--text-sm);">Showing <?= count($products) ?> products</span>
                <select class="form-input" style="width: auto; padding-block: var(--space-2);">
                    <option value="newest">Newest Arrivals</option>
                    <option value="price_asc">Price: Low to High</option>
                    <option value="price_desc">Price: High to Low</option>
                </select>
            </div>

            <?php if (empty($products)): ?>
                <div class="empty-state" style="padding: var(--space-12) 0;">
                    <div class="empty-state__icon">🔍</div>
                    <div class="empty-state__title">No products found</div>
                    <p class="empty-state__description">Try adjusting your filters or search criteria.</p>
                    <a href="/shop" class="btn btn--primary" style="margin-top: var(--space-4);">Clear Filters</a>
                </div>
            <?php else: ?>
                <div class="product-grid">
                    <?php foreach ($products as $prod): ?>
                        <div class="product-card">
                            <div class="product-card__image-wrap">
                                <!-- Placeholder Image for now -->
                                <a href="/product/<?= htmlspecialchars($prod['slug']) ?>">
                                    <div style="width:100%; aspect-ratio: 3/4; background: var(--color-gray-200); display: flex; align-items: center; justify-content: center; color: var(--color-gray-400);">
                                        IMAGE
                                    </div>
                                </a>
                                <button class="btn-wishlist" aria-label="Add to wishlist">♡</button>
                                <?php if ($prod['compare_at_price']): ?>
                                    <span class="product-badge product-badge--sale">Sale</span>
                                <?php endif; ?>
                            </div>
                            <div class="product-card__info">
                                <?php if ($prod['brand_name']): ?>
                                    <div class="product-card__brand"><?= htmlspecialchars($prod['brand_name']) ?></div>
                                <?php endif; ?>
                                <h3 class="product-card__title">
                                    <a href="/product/<?= htmlspecialchars($prod['slug']) ?>"><?= htmlspecialchars($prod['name']) ?></a>
                                </h3>
                                <div class="product-card__price">
                                    <span class="current">₹<?= number_format((float)$prod['price'], 2) ?></span>
                                    <?php if ($prod['compare_at_price']): ?>
                                        <span class="original">₹<?= number_format((float)$prod['compare_at_price'], 2) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <div class="pagination" style="margin-top: var(--space-12);">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <?php 
                                $params = $_GET;
                                $params['page'] = $i;
                                $qs = http_build_query($params);
                            ?>
                            <a href="?<?= $qs ?>" class="pagination__btn <?= $page === $i ? 'pagination__btn--active' : '' ?>">
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </main>
    </div>
</div>

<?php require VIEWS_PATH . '/customer/layouts/footer.php'; ?>
