<?php
/**
 * Homepage View
 * Data: $featured, $newArrivals, $bestSellers, $categories
 */
require VIEWS_PATH . '/customer/layouts/header.php';

/**
 * @param array $product
 * @return string
 */
function productCard(array $p, $ctrl): string {
    $price    = $p['sale_price'] && $p['sale_price'] < $p['base_price'] ? $p['sale_price'] : $p['base_price'];
    $original = $p['sale_price'] && $p['sale_price'] < $p['base_price'] ? $p['base_price'] : null;
    $discount = $original ? round((1 - ($price / $original)) * 100) . '% OFF' : '';
    $image    = $p['image'] ?: '/assets/img/placeholder-product.jpg';
    $badge    = $p['badge'] ?? ($p['is_new_arrival'] ? 'New' : ($p['is_best_seller'] ? 'Best Seller' : ''));
    $stars    = str_repeat('★', (int)round($p['average_rating'])) . str_repeat('☆', 5 - (int)round($p['average_rating']));

    return '
    <article class="product-card" aria-label="' . htmlspecialchars($p['name']) . '">
        <div class="product-card__image-wrap">
            <a href="/products/' . htmlspecialchars($p['slug']) . '" tabindex="-1" aria-hidden="true">
                <img class="product-card__img"
                     src="' . htmlspecialchars($image) . '"
                     alt="' . htmlspecialchars($p['name']) . '"
                     loading="lazy"
                     width="400" height="534">
            </a>
            ' . ($badge ? '<span class="product-card__badge badge badge--new">' . htmlspecialchars($badge) . '</span>' : '') . '
            <div class="product-card__actions">
                <button class="product-card__action-btn wishlist-btn"
                        data-wishlist-product="' . $p['id'] . '"
                        aria-label="Add to wishlist"
                        aria-pressed="false">♡</button>
                <button class="product-card__action-btn"
                        data-add-to-cart=""
                        data-product-id="' . $p['id'] . '"
                        aria-label="Quick add to cart">🛒</button>
            </div>
        </div>
        <div class="product-card__body">
            ' . ($p['brand_name'] ? '<div class="product-card__brand">' . htmlspecialchars($p['brand_name']) . '</div>' : '') . '
            <a href="/products/' . htmlspecialchars($p['slug']) . '" class="product-card__name">' . htmlspecialchars($p['name']) . '</a>
            ' . ($p['average_rating'] > 0 ? '
            <div class="product-card__rating" aria-label="Rating: ' . $p['average_rating'] . ' out of 5">
                <span class="product-card__stars" aria-hidden="true">' . $stars . '</span>
                <span class="product-card__rating-count">(' . $p['review_count'] . ')</span>
            </div>' : '') . '
            <div class="product-card__pricing">
                <span class="product-card__price">₹' . number_format($price, 0) . '</span>
                ' . ($original ? '<span class="product-card__price--original">₹' . number_format($original, 0) . '</span>' : '') . '
                ' . ($discount  ? '<span class="product-card__discount">' . $discount . '</span>' : '') . '
            </div>
            <button class="btn btn--primary product-card__add-btn"
                    data-add-to-cart=""
                    data-product-id="' . $p['id'] . '"
                    aria-label="Add ' . htmlspecialchars($p['name']) . ' to cart">
                Add to Cart
            </button>
        </div>
    </article>';
}
?>

<!-- ============================================================
     HERO SECTION
     ============================================================ -->
<section class="hero" aria-labelledby="hero-heading">
    <div class="container hero__inner">
        <div class="hero__content">
            <div class="hero__label">
                <span aria-hidden="true">✨</span>
                New Collection 2025
            </div>
            <h1 class="hero__title" id="hero-heading">
                Fashion That<br>
                <em>Speaks</em> Your Style
            </h1>
            <p class="hero__description">
                Explore curated collections crafted for the bold, the elegant, and the free-spirited.
                Premium quality. Unbeatable prices.
            </p>
            <div class="hero__ctas">
                <a href="/products?filter=new_arrival" class="btn btn--primary btn--lg">
                    Shop New Arrivals
                </a>
                <a href="/products" class="btn btn--ghost btn--lg" style="color:white; border-color:rgba(255,255,255,0.35);">
                    Explore All
                </a>
            </div>
        </div>
        <div class="hero__image-wrap" aria-hidden="true">
            <img class="hero__image"
                 src="/assets/img/hero-collection.jpg"
                 alt="New collection showcase"
                 width="600" height="600"
                 loading="eager"
                 fetchpriority="high">
        </div>
    </div>
</section>

<!-- ============================================================
     TRUST BADGES
     ============================================================ -->
<section class="section section--sm" style="background: var(--color-white); border-bottom: 1px solid var(--color-gray-100);">
    <div class="container">
        <ul class="flex flex-wrap justify-center" style="gap: var(--space-8); list-style: none;" role="list">
            <?php $trust = [
                ['🚚', 'Free Shipping', 'On orders above ₹999'],
                ['↩️', 'Easy Returns',  '7-day hassle-free returns'],
                ['🔒', '100% Secure',   'Safe & encrypted checkout'],
                ['💎', 'Premium Quality', 'Curated & quality-checked'],
                ['🎧', '24/7 Support',   'We\'re always here to help'],
            ]; ?>
            <?php foreach ($trust as $item): ?>
            <li style="display:flex; align-items:center; gap:var(--space-3); min-width:160px;">
                <span style="font-size:28px;" aria-hidden="true"><?= $item[0] ?></span>
                <div>
                    <div style="font-size:var(--text-sm); font-weight:var(--weight-semibold); color:var(--color-charcoal);"><?= htmlspecialchars($item[1]) ?></div>
                    <div style="font-size:var(--text-xs); color:var(--color-gray-500);"><?= htmlspecialchars($item[2]) ?></div>
                </div>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- ============================================================
     CATEGORIES SECTION
     ============================================================ -->
<?php if (!empty($categories)): ?>
<section class="section" aria-labelledby="categories-heading">
    <div class="container">
        <div class="section-header">
            <div class="section-header__left">
                <p class="section-header__eyebrow">Browse by Category</p>
                <h2 class="section-header__title" id="categories-heading">Shop by Collection</h2>
            </div>
            <a href="/products" class="section-header__view-all">View all →</a>
        </div>
        <div class="category-grid">
            <?php foreach ($categories as $cat): ?>
            <a href="/category/<?= htmlspecialchars($cat['slug']) ?>" class="category-card" aria-label="<?= htmlspecialchars($cat['name']) ?>">
                <img class="category-card__img"
                     src="<?= htmlspecialchars($cat['image'] ?: '/assets/img/placeholder-category.jpg') ?>"
                     alt="<?= htmlspecialchars($cat['name']) ?>"
                     loading="lazy" width="300" height="400">
                <div class="category-card__overlay" aria-hidden="true"></div>
                <div class="category-card__content">
                    <div class="category-card__name"><?= htmlspecialchars($cat['name']) ?></div>
                    <div class="category-card__count">Shop now →</div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     FEATURED PRODUCTS
     ============================================================ -->
<?php if (!empty($featured)): ?>
<section class="section" style="background: var(--color-gray-50);" aria-labelledby="featured-heading">
    <div class="container">
        <div class="section-header">
            <div class="section-header__left">
                <p class="section-header__eyebrow">Curated for You</p>
                <h2 class="section-header__title" id="featured-heading">Featured Products</h2>
            </div>
            <a href="/products?filter=featured" class="section-header__view-all">View all →</a>
        </div>
        <div class="product-grid">
            <?php foreach ($featured as $p): ?>
                <?= productCard($p, $this) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     NEW ARRIVALS
     ============================================================ -->
<?php if (!empty($newArrivals)): ?>
<section class="section" aria-labelledby="new-arrivals-heading">
    <div class="container">
        <div class="section-header">
            <div class="section-header__left">
                <p class="section-header__eyebrow">Just Dropped</p>
                <h2 class="section-header__title" id="new-arrivals-heading">New Arrivals ✨</h2>
            </div>
            <a href="/products?filter=new_arrival" class="section-header__view-all">View all →</a>
        </div>
        <div class="product-grid">
            <?php foreach ($newArrivals as $p): ?>
                <?= productCard($p, $this) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     PROMOTIONAL BANNER
     ============================================================ -->
<section class="section section--sm" style="background: linear-gradient(135deg, var(--color-charcoal), var(--color-deep-plum));" aria-labelledby="promo-heading">
    <div class="container" style="text-align: center; color: white;">
        <p class="section-header__eyebrow" style="color: var(--color-gold); margin-bottom: var(--space-3);">Limited Time Offer</p>
        <h2 class="heading-2" id="promo-heading" style="color: white; margin-bottom: var(--space-4);">
            Up to 50% Off Sale Picks
        </h2>
        <p style="color: rgba(255,255,255,0.7); margin-bottom: var(--space-8); font-size: var(--text-md);">
            Don't miss our biggest sale of the season.
        </p>
        <a href="/products?sale=1" class="btn btn--primary btn--xl">Shop the Sale</a>
    </div>
</section>

<!-- ============================================================
     BEST SELLERS
     ============================================================ -->
<?php if (!empty($bestSellers)): ?>
<section class="section" style="background: var(--color-gray-50);" aria-labelledby="best-sellers-heading">
    <div class="container">
        <div class="section-header">
            <div class="section-header__left">
                <p class="section-header__eyebrow">Customer Favourites</p>
                <h2 class="section-header__title" id="best-sellers-heading">Best Sellers 🔥</h2>
            </div>
            <a href="/products?filter=best_seller" class="section-header__view-all">View all →</a>
        </div>
        <div class="product-grid">
            <?php foreach ($bestSellers as $p): ?>
                <?= productCard($p, $this) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     TESTIMONIALS
     ============================================================ -->
<section class="section testimonial-section" aria-labelledby="testimonials-heading">
    <div class="container">
        <div class="section-header" style="margin-bottom: var(--space-12);">
            <div class="section-header__left">
                <p class="section-header__eyebrow" style="color: var(--color-gold);">Real Reviews</p>
                <h2 class="section-header__title" id="testimonials-heading" style="color: white;">What Our Customers Say</h2>
            </div>
        </div>
        <div class="testimonial-grid">
            <?php
            $testimonials = [
                ['quote' => '"The quality is absolutely stunning. I ordered 3 dresses and each one exceeded my expectations. Will definitely shop again!"', 'name' => 'Priya Sharma', 'location' => 'Mumbai, India', 'rating' => 5],
                ['quote' => '"Fast delivery, beautiful packaging, and the fabric is so comfortable. Aadeo Vibes has become my go-to fashion store."',   'name' => 'Rahul Verma',  'location' => 'Delhi, India',   'rating' => 5],
                ['quote' => '"Ordered a kurta set for a wedding and received SO many compliments. The fit guide was accurate and returns were easy."',   'name' => 'Ananya Patel',  'location' => 'Bangalore, India', 'rating' => 5],
            ];
            foreach ($testimonials as $t): ?>
            <article class="testimonial-card">
                <div class="testimonial-card__stars" aria-label="<?= $t['rating'] ?> out of 5 stars" style="color: var(--color-gold); margin-bottom: var(--space-4);">
                    <?= str_repeat('★', $t['rating']) ?>
                </div>
                <blockquote class="testimonial-card__quote"><?= htmlspecialchars($t['quote']) ?></blockquote>
                <div class="testimonial-card__author">
                    <div class="testimonial-card__avatar" style="background:var(--color-gray-600); display:flex;align-items:center;justify-content:center;font-size:18px;" aria-hidden="true">👤</div>
                    <div>
                        <div class="testimonial-card__name"><?= htmlspecialchars($t['name']) ?></div>
                        <div class="testimonial-card__location"><?= htmlspecialchars($t['location']) ?></div>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require VIEWS_PATH . '/customer/layouts/footer.php'; ?>
