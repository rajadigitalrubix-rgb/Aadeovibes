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
            <a href="/product/' . htmlspecialchars($p['slug']) . '" tabindex="-1" aria-hidden="true">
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
            <a href="/product/' . htmlspecialchars($p['slug']) . '" class="product-card__name">' . htmlspecialchars($p['name']) . '</a>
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

<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<style>
.hero-slider-section {
    position: relative;
    width: 100%;
    min-height: 85vh;
    background-color: var(--color-charcoal);
}
.heroSwiper {
    width: 100%;
    height: 85vh;
}
.hero-custom {
    position: relative;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}
.hero-custom__bg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: 0;
    opacity: 1;
}
.hero-custom__content {
    position: relative;
    z-index: 2;
    text-align: center;
    padding: var(--space-8);
    display: flex;
    flex-direction: column;
    align-items: center;
}
.hero-custom__eyebrow {
    color: var(--color-white);
    font-size: 0.85rem;
    font-weight: 600;
    letter-spacing: 0.25em;
    text-transform: uppercase;
    margin-bottom: var(--space-4);
}
.hero-custom__title {
    color: var(--color-white);
    font-size: clamp(3rem, 6vw, 5.5rem);
    font-weight: 800;
    line-height: 1;
    margin-bottom: var(--space-4);
    letter-spacing: -0.02em;
}
.hero-custom__title span {
    color: #9DB4A0;
}
.hero-custom__desc {
    color: var(--color-white);
    font-size: var(--text-lg);
    max-width: 600px;
    margin: 0 auto var(--space-8);
    line-height: 1.6;
}
.hero-custom__actions {
    display: flex;
    gap: var(--space-4);
    justify-content: center;
}
</style>

<!-- ============================================================
     HERO SECTION
     ============================================================ -->
<?php if (!empty($sliders)): ?>
<section class="hero-slider-section">
    <div class="swiper heroSwiper">
        <div class="swiper-wrapper">
            <?php foreach ($sliders as $slider): ?>
            <div class="swiper-slide">
                <div class="hero-custom">
                    <!-- Added a dark gradient overlay for text readability -->
                    <div class="hero-custom__overlay" style="position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.6) 100%); z-index: 1;"></div>
                    <img src="<?= htmlspecialchars($slider['image_path']) ?>" alt="<?= htmlspecialchars($slider['title']) ?>" class="hero-custom__bg" loading="eager">
                    <div class="hero-custom__content">
                        <?php if ($slider['subtitle']): ?>
                            <div class="hero-custom__eyebrow"><?= htmlspecialchars($slider['subtitle']) ?></div>
                        <?php endif; ?>
                        
                        <?php if ($slider['title']): ?>
                            <h1 class="hero-custom__title">
                                <?= nl2br(htmlspecialchars($slider['title'])) ?>
                            </h1>
                        <?php endif; ?>
                        
                        <?php if ($slider['button_text'] && $slider['button_link']): ?>
                            <div class="hero-custom__actions">
                                <a href="<?= htmlspecialchars($slider['button_link']) ?>" class="btn btn--primary btn--lg"><?= htmlspecialchars($slider['button_text']) ?></a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <!-- Add Pagination -->
        <div class="swiper-pagination"></div>
        <!-- Add Navigation -->
        <div class="swiper-button-next" style="color: var(--color-cta);"></div>
        <div class="swiper-button-prev" style="color: var(--color-cta);"></div>
    </div>
</section>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const swiper = new Swiper('.heroSwiper', {
      loop: true,
      autoplay: {
        delay: 5000,
        disableOnInteraction: false,
      },
      pagination: {
        el: '.swiper-pagination',
        clickable: true,
      },
      navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
      },
      effect: 'fade',
      fadeEffect: {
        crossFade: true
      }
    });
  });
</script>
<?php else: ?>
    <!-- Fallback if no sliders are defined -->
    <section class="hero-custom" style="min-height: 85vh; background-color: var(--color-charcoal); display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden;">
        <div class="hero-custom__overlay" style="position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.6) 100%); z-index: 1;"></div>
        <img src="/assets/img/hero-collection.jpg" alt="Aadeo Vibes Hero" class="hero-custom__bg" loading="eager" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; z-index: 0; opacity: 1;">
        <div class="hero-custom__content" style="position: relative; z-index: 2; text-align: center; padding: var(--space-8); display: flex; flex-direction: column; align-items: center;">
            <div class="hero-custom__eyebrow" style="color: var(--color-white); font-size: 0.85rem; font-weight: 600; letter-spacing: 0.25em; text-transform: uppercase; margin-bottom: var(--space-4);">Fashion · Accessories · Kidswear · Home Furnishing</div>
            <h1 class="hero-custom__title" style="color: var(--color-white); font-size: clamp(3rem, 6vw, 5.5rem); font-weight: 800; line-height: 1; margin-bottom: var(--space-4); letter-spacing: -0.02em;">Wear the<br><span style="color: #9DB4A0;">Difference.</span></h1>
            <p class="hero-custom__desc" style="color: var(--color-white); font-size: var(--text-lg); max-width: 600px; margin: 0 auto var(--space-8); line-height: 1.6;">Discover collections designed for modern living and individual expression.</p>
            <div class="hero-custom__actions" style="display: flex; gap: var(--space-4); justify-content: center;">
                <a href="/shop" class="btn btn--primary btn--lg">Explore Collections</a>
                <a href="/about" class="btn btn--ghost btn--lg" style="color: white; border-color: rgba(255,255,255,0.4);">Our Story</a>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- ============================================================
     FEATURED COLLECTION (DYNAMIC)
     ============================================================ -->
<?php if (!empty($homeSettings['home_featured_collection_title'])): ?>
<section class="section section--sm" style="background: url('<?= htmlspecialchars($homeSettings['home_featured_collection_image'] ?? '') ?>') center/cover no-repeat; position: relative;">
    <div style="position: absolute; inset: 0; background: rgba(0,0,0,0.5);"></div>
    <div class="container" style="position: relative; z-index: 1; text-align: center; color: var(--color-white); padding: var(--space-12) 0;">
        <p class="section-header__eyebrow" style="color: var(--color-gold);"><?= htmlspecialchars($homeSettings['home_featured_collection_subtitle'] ?? '') ?></p>
        <h2 class="heading-2" style="color: var(--color-white); margin-bottom: var(--space-6);"><?= htmlspecialchars($homeSettings['home_featured_collection_title']) ?></h2>
        <?php if (!empty($homeSettings['home_featured_collection_link'])): ?>
            <a href="<?= htmlspecialchars($homeSettings['home_featured_collection_link']) ?>" class="btn btn--primary btn--lg">Discover Now</a>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     TRUST BADGES (WHY CHOOSE US)
     ============================================================ -->
<section class="section section--sm" style="background: var(--color-white); border-bottom: 1px solid var(--color-gray-100);">
    <div class="container">
        <ul class="flex flex-wrap justify-center" style="gap: var(--space-8); list-style: none;" role="list">
            <?php 
            $trust = json_decode($homeSettings['home_why_choose_us'] ?? '[]', true);
            if (empty($trust)) {
                $trust = [
                    ['icon' => '🚚', 'title' => 'Free Shipping', 'desc' => 'On orders above ₹999'],
                    ['icon' => '↩️', 'title' => 'Easy Returns',  'desc' => '7-day hassle-free returns'],
                    ['icon' => '🔒', 'title' => '100% Secure',   'desc' => 'Safe & encrypted checkout'],
                    ['icon' => '💎', 'title' => 'Premium Quality', 'desc' => 'Curated & quality-checked'],
                    ['icon' => '🎧', 'title' => '24/7 Support',   'desc' => 'We\'re always here to help'],
                ];
            }
            ?>
            <?php foreach ($trust as $item): ?>
            <li style="display:flex; align-items:center; gap:var(--space-3); min-width:160px;">
                <span style="font-size:28px;" aria-hidden="true"><?= htmlspecialchars($item['icon'] ?? '') ?></span>
                <div>
                    <div style="font-size:var(--text-sm); font-weight:var(--weight-semibold); color:var(--color-charcoal);"><?= htmlspecialchars($item['title'] ?? '') ?></div>
                    <div style="font-size:var(--text-xs); color:var(--color-gray-500);"><?= htmlspecialchars($item['desc'] ?? '') ?></div>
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
            <a href="/shop" class="section-header__view-all">View all →</a>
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
            <a href="/shop?filter=featured" class="section-header__view-all">View all →</a>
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
            <a href="/shop?filter=new_arrival" class="section-header__view-all">View all →</a>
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
     CURRENT OFFERS
     ============================================================ -->
<?php if (!empty($homeSettings['home_current_offers_title'])): ?>
<section class="section section--sm" style="background: <?= !empty($homeSettings['home_current_offers_image']) ? 'url(\''.htmlspecialchars($homeSettings['home_current_offers_image']).'\') center/cover no-repeat' : 'linear-gradient(135deg, var(--color-charcoal), var(--color-deep-plum))' ?>; position: relative;" aria-labelledby="promo-heading">
    <div style="position: absolute; inset: 0; background: rgba(0,0,0,0.6);"></div>
    <div class="container" style="position: relative; z-index: 1; text-align: center; color: white;">
        <p class="section-header__eyebrow" style="color: var(--color-gold); margin-bottom: var(--space-3);">Limited Time Offer</p>
        <h2 class="heading-2" id="promo-heading" style="color: white; margin-bottom: var(--space-4);">
            <?= htmlspecialchars($homeSettings['home_current_offers_title']) ?>
        </h2>
        <p style="color: rgba(255,255,255,0.8); margin-bottom: var(--space-8); font-size: var(--text-md);">
            <?= nl2br(htmlspecialchars($homeSettings['home_current_offers_desc'] ?? '')) ?>
        </p>
        <?php if (!empty($homeSettings['home_current_offers_btn_link'])): ?>
            <a href="<?= htmlspecialchars($homeSettings['home_current_offers_btn_link']) ?>" class="btn btn--primary btn--xl"><?= htmlspecialchars($homeSettings['home_current_offers_btn_text'] ?? 'Shop Now') ?></a>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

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
            <a href="/shop?filter=best_seller" class="section-header__view-all">View all →</a>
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
     OUR MISSION & VISION
     ============================================================ -->
<?php if (!empty($homeSettings['home_mission_text']) || !empty($homeSettings['home_vision_text'])): ?>
<section class="section" style="background-color: #F8F6F3; color: #1B4D4D;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: var(--space-12); align-items: center;">
            <div>
                <p class="section-header__eyebrow" style="color: #1B4D4D; font-weight: bold;">Our Purpose</p>
                <h2 class="heading-2" style="color: #1B4D4D; margin-bottom: var(--space-6);">Mission & Vision</h2>
                
                <?php if(!empty($homeSettings['home_mission_text'])): ?>
                <div style="margin-bottom: var(--space-6);">
                    <h3 style="font-size: var(--text-xl); font-weight: bold; margin-bottom: var(--space-2);">Our Mission</h3>
                    <p style="font-size: var(--text-md); line-height: 1.6;"><?= nl2br(htmlspecialchars($homeSettings['home_mission_text'])) ?></p>
                </div>
                <?php endif; ?>

                <?php if(!empty($homeSettings['home_vision_text'])): ?>
                <div>
                    <h3 style="font-size: var(--text-xl); font-weight: bold; margin-bottom: var(--space-2);">Our Vision</h3>
                    <p style="font-size: var(--text-md); line-height: 1.6;"><?= nl2br(htmlspecialchars($homeSettings['home_vision_text'])) ?></p>
                </div>
                <?php endif; ?>
            </div>
            
            <?php if(!empty($homeSettings['home_mission_image'])): ?>
            <div>
                <img src="<?= htmlspecialchars($homeSettings['home_mission_image']) ?>" alt="Mission and Vision" style="width: 100%; border-radius: 12px; box-shadow: 0 20px 40px rgba(27, 77, 77, 0.15);">
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     TESTIMONIALS
     ============================================================ -->
<section class="section testimonial-section" aria-labelledby="testimonials-heading" style="background-color: #1B4D4D;">
    <div class="container">
        <div class="section-header" style="margin-bottom: var(--space-12);">
            <div class="section-header__left">
                <p class="section-header__eyebrow" style="color: #f0d080;">Real Reviews</p>
                <h2 class="section-header__title" id="testimonials-heading" style="color: #F8F6F3;">What Our Customers Say</h2>
            </div>
        </div>
        <div class="testimonial-grid">
            <?php
            $testimonials = json_decode($homeSettings['home_testimonials'] ?? '[]', true);
            if (empty($testimonials)) {
                $testimonials = [
                    ['quote' => '"The quality is absolutely stunning. I ordered 3 dresses and each one exceeded my expectations. Will definitely shop again!"', 'name' => 'Priya Sharma', 'location' => 'Mumbai, India', 'rating' => 5],
                    ['quote' => '"Fast delivery, beautiful packaging, and the fabric is so comfortable. Aadeo Vibes has become my go-to fashion store."',   'name' => 'Rahul Verma',  'location' => 'Delhi, India',   'rating' => 5],
                    ['quote' => '"Ordered a kurta set for a wedding and received SO many compliments. The fit guide was accurate and returns were easy."',   'name' => 'Ananya Patel',  'location' => 'Bangalore, India', 'rating' => 5],
                ];
            }
            foreach ($testimonials as $t): ?>
            <article class="testimonial-card" style="background: rgba(248, 246, 243, 0.1); border: 1px solid rgba(248, 246, 243, 0.2); backdrop-filter: blur(10px);">
                <div class="testimonial-card__stars" aria-label="<?= $t['rating'] ?? 5 ?> out of 5 stars" style="color: #f0d080; margin-bottom: var(--space-4);">
                    <?= str_repeat('★', $t['rating'] ?? 5) ?>
                </div>
                <blockquote class="testimonial-card__quote" style="color: #F8F6F3; font-style: italic;"><?= htmlspecialchars($t['quote'] ?? '') ?></blockquote>
                <div class="testimonial-card__author" style="border-top: 1px solid rgba(248,246,243,0.1); padding-top: var(--space-4);">
                    <div class="testimonial-card__avatar" style="background:#f0d080; color: #1B4D4D; display:flex;align-items:center;justify-content:center;font-size:18px; font-weight: bold;" aria-hidden="true"><?= strtoupper(substr($t['name'] ?? 'U', 0, 1)) ?></div>
                    <div>
                        <div class="testimonial-card__name" style="color: #F8F6F3; font-weight: bold;"><?= htmlspecialchars($t['name'] ?? '') ?></div>
                        <div class="testimonial-card__location" style="color: rgba(248,246,243,0.7);"><?= htmlspecialchars($t['location'] ?? '') ?></div>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require VIEWS_PATH . '/customer/layouts/footer.php'; ?>
