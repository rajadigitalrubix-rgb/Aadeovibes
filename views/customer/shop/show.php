<?php
/**
 * Customer Product Detail View
 */
require VIEWS_PATH . '/customer/layouts/header.php';
?>

<div class="container" style="padding-top: var(--space-8); padding-bottom: var(--space-16);">
    
    <!-- Breadcrumbs -->
    <nav style="margin-bottom: var(--space-6); font-size: var(--text-sm); color: var(--color-gray-500);">
        <a href="/" style="color: inherit; text-decoration: none;">Home</a> 
        <span style="margin: 0 var(--space-2);">/</span>
        <?php if ($product['category_slug']): ?>
            <a href="/category/<?= htmlspecialchars($product['category_slug']) ?>" style="color: inherit; text-decoration: none;">
                <?= htmlspecialchars($product['category_name']) ?>
            </a>
            <span style="margin: 0 var(--space-2);">/</span>
        <?php endif; ?>
        <span style="color: var(--color-charcoal);"><?= htmlspecialchars($product['name']) ?></span>
    </nav>

    <!-- Product Top Section -->
    <div style="display: grid; grid-template-columns: 1fr; gap: var(--space-12); align-items: start;">
        <style>
            @media (min-width: 768px) {
                .product-detail-grid { grid-template-columns: 1fr 1fr; }
            }
        </style>
        <div class="product-detail-grid" style="display: grid; gap: var(--space-12);">
            
            <!-- Media Gallery -->
            <div class="product-gallery">
                <div style="width: 100%; aspect-ratio: 3/4; background: var(--color-gray-200); margin-bottom: var(--space-4); display: flex; align-items: center; justify-content: center; color: var(--color-gray-400);">
                    MAIN PRODUCT IMAGE
                </div>
                <div style="display: flex; gap: var(--space-2);">
                    <!-- Thumbnails -->
                    <div style="width: 80px; aspect-ratio: 3/4; background: var(--color-gray-300); cursor: pointer;"></div>
                    <div style="width: 80px; aspect-ratio: 3/4; background: var(--color-gray-200); cursor: pointer;"></div>
                    <div style="width: 80px; aspect-ratio: 3/4; background: var(--color-gray-200); cursor: pointer;"></div>
                </div>
            </div>

            <!-- Product Info -->
            <div class="product-info">
                <?php if ($product['brand_name']): ?>
                    <div style="text-transform: uppercase; letter-spacing: 1px; font-size: var(--text-xs); font-weight: var(--weight-bold); color: var(--color-gray-500); margin-bottom: var(--space-2);">
                        <?= htmlspecialchars($product['brand_name']) ?>
                    </div>
                <?php endif; ?>
                
                <h1 style="font-family: var(--font-heading); font-size: var(--text-3xl); margin-bottom: var(--space-4);">
                    <?= htmlspecialchars($product['name']) ?>
                </h1>
                
                <div style="font-size: var(--text-2xl); font-weight: var(--weight-medium); margin-bottom: var(--space-6); display: flex; gap: var(--space-3); align-items: center;">
                    <span>₹<?= number_format((float)$product['price'], 2) ?></span>
                    <?php if ($product['compare_at_price']): ?>
                        <span style="color: var(--color-gray-400); text-decoration: line-through; font-size: var(--text-lg);">
                            ₹<?= number_format((float)$product['compare_at_price'], 2) ?>
                        </span>
                        <?php 
                            $discount = round((($product['compare_at_price'] - $product['price']) / $product['compare_at_price']) * 100);
                        ?>
                        <span style="color: var(--color-error); font-size: var(--text-sm); font-weight: var(--weight-bold); background: #ffebee; padding: 2px 8px; border-radius: var(--radius-sm);">
                            <?= $discount ?>% OFF
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Add to Cart Form -->
                <form action="/cart/add" method="POST" style="margin-bottom: var(--space-8); padding-bottom: var(--space-8); border-bottom: 1px solid var(--color-gray-200);">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

                    <!-- Color Variants (Placeholder) -->
                    <div style="margin-bottom: var(--space-6);">
                        <div style="font-weight: var(--weight-medium); margin-bottom: var(--space-2);">Color</div>
                        <div class="color-options" style="display: flex; gap: var(--space-3);">
                            <label class="color-option">
                                <input type="radio" name="color" value="black" checked>
                                <span class="color-swatch" style="background-color: #000;"></span>
                            </label>
                            <label class="color-option">
                                <input type="radio" name="color" value="navy">
                                <span class="color-swatch" style="background-color: #000080;"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Size Variants (Placeholder) -->
                    <div style="margin-bottom: var(--space-6);">
                        <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-2);">
                            <span style="font-weight: var(--weight-medium);">Size</span>
                            <a href="#" style="font-size: var(--text-sm); color: var(--color-gray-500); text-decoration: underline;">Size Guide</a>
                        </div>
                        <div class="size-options" style="display: flex; flex-wrap: wrap; gap: var(--space-3);">
                            <?php foreach (['S', 'M', 'L', 'XL'] as $size): ?>
                                <label class="size-option">
                                    <input type="radio" name="size" value="<?= $size ?>" <?= $size === 'M' ? 'checked' : '' ?>>
                                    <span class="size-label"><?= $size ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div style="display: flex; gap: var(--space-4); align-items: stretch; margin-top: var(--space-8);">
                        <div class="quantity-selector">
                            <button type="button" class="quantity-btn" onclick="this.nextElementSibling.stepDown()">-</button>
                            <input type="number" name="quantity" value="1" min="1" max="10" class="quantity-input">
                            <button type="button" class="quantity-btn" onclick="this.previousElementSibling.stepUp()">+</button>
                        </div>
                        <button type="submit" class="btn btn--primary" style="flex-grow: 1;">Add to Cart</button>
                        <button type="button" class="btn btn--outline" aria-label="Add to Wishlist">♡</button>
                    </div>
                </form>

                <!-- Description -->
                <div>
                    <h3 style="font-size: var(--text-lg); margin-bottom: var(--space-3);">Product Description</h3>
                    <div style="line-height: 1.7; color: var(--color-gray-600);">
                        <?= nl2br(htmlspecialchars($product['description'] ?: 'No description available.')) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
/* Scoped styles for detail view */
.color-option input[type="radio"],
.size-option input[type="radio"] {
    display: none;
}
.color-swatch {
    display: inline-block;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    border: 2px solid transparent;
    cursor: pointer;
    box-shadow: 0 0 0 1px var(--color-gray-300);
}
.color-option input[type="radio"]:checked + .color-swatch {
    border-color: var(--color-white);
    box-shadow: 0 0 0 2px var(--color-charcoal);
}
.size-label {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 48px;
    height: 48px;
    border: 1px solid var(--color-gray-300);
    border-radius: var(--radius-sm);
    cursor: pointer;
    font-weight: var(--weight-medium);
    transition: all 0.2s ease;
}
.size-option input[type="radio"]:checked + .size-label {
    background: var(--color-charcoal);
    color: var(--color-white);
    border-color: var(--color-charcoal);
}
.size-option input[type="radio"]:hover:not(:checked) + .size-label {
    border-color: var(--color-charcoal);
}
</style>

<?php require VIEWS_PATH . '/customer/layouts/footer.php'; ?>
