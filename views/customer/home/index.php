<?php
/**
 * Homepage View
 * Data: $featured, $newArrivals, $bestSellers, $categories, $offerCategories, $sliders, $homeSettings
 */
require VIEWS_PATH . '/customer/layouts/header.php';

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
/* ============================================================
   HERO SLIDER
   ============================================================ */
.hero-slider-section {
    position: relative;
    width: 100%;
    height: 100vh;
    background-color: #163E3E;
    overflow: hidden;
}
.heroSwiper {
    width: 100%;
    height: 100%;
}
.hero-slide {
    position: relative;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}
.hero-slide__bg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: 0;
    transition: transform 8s ease;
}
.heroSwiper .swiper-slide-active .hero-slide__bg {
    transform: scale(1.05);
}
.hero-slide__overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to bottom,
        rgba(22, 62, 62, 0.25) 0%,
        rgba(22, 62, 62, 0.55) 60%,
        rgba(22, 62, 62, 0.85) 100%
    );
    z-index: 1;
}
.hero-slide__content {
    position: relative;
    z-index: 2;
    text-align: center;
    padding: 2rem;
    max-width: 800px;
    animation: heroFadeIn 0.8s ease forwards;
}
@keyframes heroFadeIn {
    from { opacity: 0; transform: translateY(30px); }
    to   { opacity: 1; transform: translateY(0); }
}
.hero-slide__eyebrow {
    color: #f0d080;
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 0.3em;
    text-transform: uppercase;
    margin-bottom: 1rem;
}
.hero-slide__title {
    color: #fff;
    font-size: clamp(2.5rem, 6vw, 5rem);
    font-weight: 900;
    line-height: 1.05;
    margin-bottom: 1rem;
    letter-spacing: -0.02em;
    text-shadow: 0 2px 20px rgba(0,0,0,0.4);
}
.hero-slide__title em {
    font-style: normal;
    color: #f0d080;
}
.hero-slide__subtitle {
    color: rgba(255,255,255,0.9);
    font-size: 1.1rem;
    margin-bottom: 2rem;
    max-width: 550px;
    margin-left: auto;
    margin-right: auto;
}
.hero-slide__cta-wrap {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}
.hero-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: #f0d080;
    color: #1B4D4D;
    font-weight: 700;
    font-size: 0.95rem;
    padding: 0.875rem 2rem;
    border-radius: 50px;
    text-decoration: none;
    transition: all 0.3s ease;
    letter-spacing: 0.05em;
    text-transform: uppercase;
}
.hero-btn-primary:hover {
    background: #fff;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.25);
}
.hero-btn-ghost {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: transparent;
    color: #fff;
    font-weight: 600;
    font-size: 0.95rem;
    padding: 0.875rem 2rem;
    border-radius: 50px;
    border: 2px solid rgba(255,255,255,0.5);
    text-decoration: none;
    transition: all 0.3s ease;
}
.hero-btn-ghost:hover {
    border-color: #f0d080;
    color: #f0d080;
}
.swiper-button-next,
.swiper-button-prev {
    color: #f0d080 !important;
    background: rgba(27,77,77,0.5);
    width: 48px !important;
    height: 48px !important;
    border-radius: 50%;
    transition: background 0.2s;
}
.swiper-button-next:after,
.swiper-button-prev:after {
    font-size: 18px !important;
}
.swiper-button-next:hover,
.swiper-button-prev:hover {
    background: #1B4D4D;
}
.swiper-pagination-bullet { background: rgba(255,255,255,0.5); opacity: 1; }
.swiper-pagination-bullet-active { background: #f0d080; }

/* ============================================================
   CURRENT OFFERS — 4 GRID BOXES
   ============================================================ */
.offers-section {
    background: #F8F6F3;
    padding: 5rem 0;
}
.offers-section__header {
    text-align: center;
    margin-bottom: 3rem;
}
.offers-section__eyebrow {
    display: inline-block;
    color: #1B4D4D;
    font-weight: 700;
    letter-spacing: 0.2em;
    font-size: 0.8rem;
    text-transform: uppercase;
    background: rgba(240,208,128,0.3);
    padding: 0.3rem 1rem;
    border-radius: 50px;
    margin-bottom: 0.75rem;
}
.offers-section__title {
    font-size: clamp(1.8rem, 4vw, 2.8rem);
    font-weight: 800;
    color: #1B4D4D;
    margin-bottom: 0.5rem;
}
.offers-section__subtitle {
    color: #6b7280;
    font-size: 1rem;
}
.offers-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.25rem;
}
@media (max-width: 1024px) { .offers-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 600px)  { .offers-grid { grid-template-columns: 1fr; } }

.offer-card {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    cursor: pointer;
    text-decoration: none;
    display: block;
    aspect-ratio: 3/4;
    background: #1B4D4D;
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}
.offer-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 50px rgba(27,77,77,0.25);
}
.offer-card__img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}
.offer-card:hover .offer-card__img {
    transform: scale(1.06);
}
.offer-card__overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to bottom, transparent 30%, rgba(27,62,62,0.92) 100%);
}
.offer-card__badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: #f0d080;
    color: #1B4D4D;
    font-weight: 800;
    font-size: 0.85rem;
    padding: 0.35rem 0.8rem;
    border-radius: 50px;
    letter-spacing: 0.05em;
    z-index: 2;
}
.offer-card__content {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 1.5rem;
    z-index: 2;
}
.offer-card__name {
    color: #F8F6F3;
    font-size: 1.2rem;
    font-weight: 700;
    margin-bottom: 0.35rem;
}
.offer-card__desc {
    color: rgba(248,246,243,0.75);
    font-size: 0.85rem;
    margin-bottom: 0.75rem;
}
.offer-card__cta {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    color: #f0d080;
    font-weight: 600;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    transition: gap 0.2s;
}
.offer-card:hover .offer-card__cta { gap: 0.7rem; }

/* ============================================================
   WHY CHOOSE US — FULL SECTION WITH IMAGE
   ============================================================ */
.why-section {
    background: #1B4D4D;
    padding: 5rem 0;
}
.why-section__inner {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: center;
}
@media (max-width: 768px) { .why-section__inner { grid-template-columns: 1fr; gap: 2rem; } }
.why-section__eyebrow {
    color: #f0d080;
    font-weight: 700;
    letter-spacing: 0.2em;
    font-size: 0.8rem;
    text-transform: uppercase;
    margin-bottom: 0.75rem;
}
.why-section__title {
    font-size: clamp(1.8rem, 3.5vw, 2.5rem);
    font-weight: 800;
    color: #F8F6F3;
    margin-bottom: 0.75rem;
    line-height: 1.2;
}
.why-section__subtitle {
    color: rgba(248,246,243,0.75);
    font-size: 1rem;
    margin-bottom: 2rem;
    line-height: 1.6;
}
.why-features {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.25rem;
}
.why-feature-card {
    background: rgba(248,246,243,0.08);
    border: 1px solid rgba(248,246,243,0.12);
    border-radius: 12px;
    padding: 1.25rem;
    transition: background 0.2s, transform 0.2s;
}
.why-feature-card:hover {
    background: rgba(248,246,243,0.12);
    transform: translateY(-3px);
}
.why-feature-card__icon {
    font-size: 2rem;
    margin-bottom: 0.6rem;
    display: block;
}
.why-feature-card__title {
    color: #F8F6F3;
    font-weight: 700;
    font-size: 0.95rem;
    margin-bottom: 0.3rem;
}
.why-feature-card__desc {
    color: rgba(248,246,243,0.65);
    font-size: 0.82rem;
    line-height: 1.5;
}
.why-section__img-wrap {
    position: relative;
}
.why-section__img {
    width: 100%;
    border-radius: 20px;
    object-fit: cover;
    box-shadow: 0 30px 60px rgba(0,0,0,0.4);
}
.why-section__img-badge {
    position: absolute;
    bottom: -1.5rem;
    left: -1.5rem;
    background: #f0d080;
    color: #1B4D4D;
    padding: 1.25rem 1.75rem;
    border-radius: 16px;
    font-weight: 800;
    font-size: 1.5rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    text-align: center;
    line-height: 1.2;
}
.why-section__img-badge span {
    display: block;
    font-size: 0.75rem;
    font-weight: 600;
    opacity: 0.8;
}

/* ============================================================
   MISSION & VISION
   ============================================================ */
.mission-section {
    background: #F8F6F3;
    padding: 5rem 0;
}
.mission-inner {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: center;
}
@media (max-width: 768px) { .mission-inner { grid-template-columns: 1fr; } }
.mission-img {
    width: 100%;
    border-radius: 20px;
    object-fit: cover;
    box-shadow: 0 20px 50px rgba(27,77,77,0.15);
}
.mission-eyebrow {
    color: #1B4D4D;
    font-weight: 700;
    letter-spacing: 0.2em;
    font-size: 0.8rem;
    text-transform: uppercase;
    margin-bottom: 0.75rem;
}
.mission-title {
    font-size: clamp(1.8rem, 3.5vw, 2.5rem);
    font-weight: 800;
    color: #1B4D4D;
    margin-bottom: 2rem;
    line-height: 1.2;
}
.mission-tab {
    margin-bottom: 1.75rem;
    padding-left: 1.25rem;
    border-left: 3px solid #f0d080;
}
.mission-tab h3 {
    font-size: 1.1rem;
    font-weight: 700;
    color: #1B4D4D;
    margin-bottom: 0.4rem;
}
.mission-tab p {
    color: #4b5563;
    line-height: 1.7;
    font-size: 0.95rem;
}

/* ============================================================
   TESTIMONIALS
   ============================================================ */
.testimonial-section {
    background: #163E3E;
    padding: 5rem 0;
}
.testimonial-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
}
@media (max-width: 900px) { .testimonial-grid { grid-template-columns: 1fr; } }
.testimonial-card {
    background: rgba(248,246,243,0.07);
    border: 1px solid rgba(248,246,243,0.12);
    border-radius: 16px;
    padding: 2rem;
    transition: transform 0.3s ease, background 0.3s ease;
}
.testimonial-card:hover {
    transform: translateY(-5px);
    background: rgba(248,246,243,0.11);
}
.testimonial-card__stars { color: #f0d080; font-size: 1.1rem; margin-bottom: 1rem; }
.testimonial-card__quote { color: #F8F6F3; font-style: italic; line-height: 1.7; margin-bottom: 1.5rem; }
.testimonial-card__author {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    border-top: 1px solid rgba(248,246,243,0.1);
    padding-top: 1rem;
}
.testimonial-card__avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: #f0d080;
    color: #1B4D4D;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 1.1rem;
    flex-shrink: 0;
}
.testimonial-card__name { color: #F8F6F3; font-weight: 700; font-size: 0.95rem; }
.testimonial-card__location { color: rgba(248,246,243,0.6); font-size: 0.8rem; }

/* ============================================================
   LET'S TALK / CONTACT SECTION
   ============================================================ */
.contact-section {
    background: linear-gradient(135deg, #1B4D4D 0%, #163E3E 100%);
    padding: 6rem 0;
}
.contact-section__inner {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 5rem;
    align-items: center;
}
@media (max-width: 900px) {
    .contact-section__inner { grid-template-columns: 1fr; gap: 3rem; }
}
.contact-info-panel__eyebrow {
    display: inline-block;
    background: rgba(240,208,128,0.2);
    color: #f0d080;
    font-weight: 700;
    letter-spacing: 0.18em;
    font-size: 0.78rem;
    text-transform: uppercase;
    padding: 0.35rem 1rem;
    border-radius: 50px;
    margin-bottom: 1rem;
}
.contact-info-panel__title {
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 800;
    color: #F8F6F3;
    margin-bottom: 1rem;
    line-height: 1.15;
}
.contact-info-panel__desc {
    color: rgba(248,246,243,0.75);
    line-height: 1.8;
    margin-bottom: 2.5rem;
    font-size: 1rem;
}
.contact-details { display: flex; flex-direction: column; gap: 1.25rem; }
.contact-detail-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}
.contact-detail-item__icon {
    font-size: 1.4rem;
    flex-shrink: 0;
    margin-top: 0.1rem;
}
.contact-detail-item__label {
    font-size: 0.72rem;
    letter-spacing: 0.15em;
    color: #f0d080;
    font-weight: 700;
    text-transform: uppercase;
    margin-bottom: 0.25rem;
}
.contact-detail-item__value {
    color: rgba(248,246,243,0.9);
    font-size: 0.95rem;
    line-height: 1.5;
}
/* Contact Form */
.contact-form-panel {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 20px;
    padding: 2.5rem;
    backdrop-filter: blur(10px);
}
.contact-form { display: flex; flex-direction: column; gap: 1.25rem; }
.contact-form__row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}
@media (max-width: 500px) { .contact-form__row { grid-template-columns: 1fr; } }
.contact-form__field { display: flex; flex-direction: column; }
.contact-form__input {
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 10px;
    padding: 0.85rem 1.1rem;
    color: #F8F6F3;
    font-size: 0.95rem;
    font-family: inherit;
    outline: none;
    transition: border-color 0.2s, background 0.2s;
    width: 100%;
    box-sizing: border-box;
}
.contact-form__input::placeholder { color: rgba(248,246,243,0.45); }
.contact-form__input:focus {
    border-color: #f0d080;
    background: rgba(255,255,255,0.12);
}
.contact-form__select { cursor: pointer; }
.contact-form__select option { background: #1B4D4D; color: #F8F6F3; }
.contact-form__textarea { resize: vertical; min-height: 120px; }
.contact-form__btn {
    background: #f0d080;
    color: #1B4D4D;
    border: none;
    border-radius: 10px;
    padding: 1rem 2rem;
    font-weight: 800;
    font-size: 0.95rem;
    letter-spacing: 0.08em;
    cursor: pointer;
    font-family: inherit;
    transition: background 0.25s, transform 0.2s, box-shadow 0.2s;
    align-self: flex-start;
}
.contact-form__btn:hover {
    background: #e6c760;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(240,208,128,0.3);
}
</style>

<!-- ============================================================
     HERO SLIDER — FULL HEIGHT
     ============================================================ -->
<?php if (!empty($sliders)): ?>
<section class="hero-slider-section" aria-label="Featured Collections Slider">
    <div class="swiper heroSwiper">
        <div class="swiper-wrapper">
            <?php foreach ($sliders as $i => $slider): ?>
            <div class="swiper-slide">
                <div class="hero-slide">
                    <img src="<?= htmlspecialchars($slider['image'] ?? $slider['image_path'] ?? '') ?>"
                         alt="<?= htmlspecialchars($slider['title']) ?>"
                         class="hero-slide__bg"
                         loading="<?= $i === 0 ? 'eager' : 'lazy' ?>">
                    <div class="hero-slide__overlay"></div>
                    <div class="hero-slide__content">
                        <?php if ($slider['subtitle']): ?>
                            <div class="hero-slide__eyebrow"><?= htmlspecialchars($slider['subtitle']) ?></div>
                        <?php endif; ?>
                        <h1 class="hero-slide__title">
                            <?= nl2br(str_replace(['&lt;em&gt;', '&lt;/em&gt;'], ['<em>', '</em>'], htmlspecialchars($slider['title'] ?? ''))) ?>
                        </h1>
                        <?php
                        $btnText = $slider['button_text'] ?? '';
                        $btnLink = $slider['link'] ?? $slider['button_link'] ?? '/shop';
                        if ($btnText && $btnLink):
                        ?>
                        <div class="hero-slide__cta-wrap">
                            <a href="<?= htmlspecialchars($btnLink) ?>" class="hero-btn-primary">
                                <?= htmlspecialchars($btnText) ?> →
                            </a>
                            <a href="/shop" class="hero-btn-ghost">View All</a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    new Swiper('.heroSwiper', {
      loop: true,
      speed: 800,
      autoplay: { delay: 5000, disableOnInteraction: false },
      pagination: { el: '.swiper-pagination', clickable: true },
      navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
      effect: 'fade',
      fadeEffect: { crossFade: true }
    });
  });
</script>
<?php else: ?>
<!-- Fallback Hero -->
<section class="hero-slider-section">
    <div class="hero-slide">
        <img src="/assets/img/hero-collection.jpg" alt="Aadeo Vibes" class="hero-slide__bg" loading="eager">
        <div class="hero-slide__overlay"></div>
        <div class="hero-slide__content">
            <div class="hero-slide__eyebrow">Fashion · Accessories · Kidswear</div>
            <h1 class="hero-slide__title">Wear the <em>Difference.</em></h1>
            <p class="hero-slide__subtitle">Discover collections designed for modern living and individual expression.</p>
            <div class="hero-slide__cta-wrap">
                <a href="/shop" class="hero-btn-primary">Explore Collections →</a>
                <a href="/about" class="hero-btn-ghost">Our Story</a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     TRUST BADGES BAR
     ============================================================ -->
<section style="background: #1B4D4D; padding: 1rem 0; border-bottom: 1px solid rgba(255,255,255,0.1);">
    <div class="container">
        <ul style="display: flex; flex-wrap: wrap; justify-content: center; gap: 2rem; list-style: none; margin: 0; padding: 0;">
            <?php
            $quickTrust = [
                ['🚚', 'Free Shipping above ₹999'],
                ['↩️', '7-Day Easy Returns'],
                ['🔒', '100% Secure Checkout'],
                ['💎', 'Premium Quality'],
                ['🎧', '24/7 Support'],
            ];
            foreach ($quickTrust as [$icon, $text]): ?>
            <li style="display: flex; align-items: center; gap: 0.5rem; color: rgba(248,246,243,0.9); font-size: 0.85rem; font-weight: 500;">
                <span aria-hidden="true"><?= $icon ?></span> <?= $text ?>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- ============================================================
     CURRENT OFFERS
     ============================================================ -->
<?php if (!empty($currentOffers)): ?>
<section class="offers-section" aria-labelledby="offers-heading">
    <div class="container">
        <div class="offers-section__header" style="text-align: center;">
            <div class="offers-section__eyebrow">🔥 Limited Time</div>
            <h2 class="offers-section__title" id="offers-heading">
                <?= htmlspecialchars($homeSettings['home_current_offers_title'] ?? 'Current Offers') ?>
            </h2>
            <p class="offers-section__subtitle">
                <?= htmlspecialchars($homeSettings['home_current_offers_desc'] ?? 'Handpicked deals across your favourite categories.') ?>
            </p>
        </div>

        <div class="category-grid">
            <?php foreach ($currentOffers as $offer): ?>
            <a href="<?= htmlspecialchars($offer['link'] ?: '/offer/' . $offer['id']) ?>" class="category-card" aria-label="<?= htmlspecialchars($offer['title']) ?>">
                <img class="category-card__img"
                     src="<?= htmlspecialchars($offer['image'] ?: '/assets/img/hero-collection.jpg') ?>"
                     alt="<?= htmlspecialchars($offer['title']) ?>"
                     loading="lazy" width="300" height="400">
                <div class="category-card__overlay" aria-hidden="true"></div>
                <div class="category-card__content">
                    <div class="category-card__name"><?= htmlspecialchars($offer['title']) ?></div>
                    <div class="category-card__count"><?= htmlspecialchars($offer['discount_text']) ?></div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- SHOP BY CATEGORY moved here — right below Current Offers -->
<?php if (!empty($collectionCategories)): ?>
<section class="section" style="background: #fff; padding: 5rem 0;" aria-labelledby="categories-heading">
    <div class="container">
        <div class="section-header" style="text-align: center; justify-content: center;">
            <div class="section-header__left" style="width: 100%;">
                <p class="section-header__eyebrow">Browse by Category</p>
                <h2 class="section-header__title" id="categories-heading">Shop by Category</h2>
            </div>
        </div>
        <div class="category-grid">
            <?php foreach ($collectionCategories as $cat): ?>
            <a href="/category/<?= htmlspecialchars($cat['slug']) ?>" class="category-card" aria-label="<?= htmlspecialchars($cat['name']) ?>">
                <img class="category-card__img"
                     src="<?= htmlspecialchars($cat['image'] ?: '/assets/img/hero-collection.jpg') ?>"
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
     BEST COLLECTIONS
     ============================================================ -->
<?php if (!empty($bestCollections)): ?>
<section class="best-coll section-padding" style="background: #fff; padding: 5rem 0;">
    <div class="container">
        <div class="section-header" style="text-align: center; justify-content: center;">
            <div class="section-header__left" style="width: 100%;">
                <p class="section-header__eyebrow">Handpicked For You</p>
                <h2 class="section-header__title">Best Collection</h2>
            </div>
        </div>
        
        <div class="category-grid">
            <?php foreach ($bestCollections as $col): ?>
            <a href="/collection/<?= htmlspecialchars($col['slug']) ?>" class="category-card" aria-label="<?= htmlspecialchars($col['name']) ?>">
                <img class="category-card__img"
                     src="/assets/img/hero-collection.jpg"
                     alt="<?= htmlspecialchars($col['name']) ?>"
                     loading="lazy" width="300" height="400">
                <div class="category-card__overlay" aria-hidden="true"></div>
                <div class="category-card__content">
                    <div class="category-card__name"><?= htmlspecialchars($col['name']) ?></div>
                    <div class="category-card__count">Explore →</div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>


<!-- ============================================================
     WHY CHOOSE US — FULL SECTION
     ============================================================ -->
<section class="why-section" aria-labelledby="why-heading">
    <div class="container">
        <div class="why-section__inner">
            <div>
                <div class="why-section__eyebrow">Why Aadeo Vibes?</div>
                <h2 class="why-section__title" id="why-heading">Fashion You Can<br>Trust Completely</h2>
                <p class="why-section__subtitle">We believe in delivering not just clothes, but confidence. Here's what makes shopping with us different.</p>
                <div class="why-features">
                    <?php
                    $trust = json_decode($homeSettings['home_why_choose_us'] ?? '[]', true);
                    if (empty($trust)) {
                        $trust = [
                            ['icon' => '🚚', 'title' => 'Free Shipping',    'desc' => 'On all orders above ₹999. Pan India delivery.'],
                            ['icon' => '↩️', 'title' => 'Easy Returns',     'desc' => '7-day hassle-free returns, no questions asked.'],
                            ['icon' => '🔒', 'title' => '100% Secure',      'desc' => 'Safe & encrypted checkout. Your data is private.'],
                            ['icon' => '💎', 'title' => 'Premium Quality',  'desc' => 'Every piece is curated and quality-checked by experts.'],
                            ['icon' => '🎧', 'title' => '24/7 Support',     'desc' => 'Our team is always here to help you.'],
                            ['icon' => '🌿', 'title' => 'Sustainable',      'desc' => 'Eco-friendly packaging and ethical manufacturing.'],
                        ];
                    }
                    foreach ($trust as $item): ?>
                    <div class="why-feature-card">
                        <span class="why-feature-card__icon" aria-hidden="true"><?= htmlspecialchars($item['icon'] ?? '') ?></span>
                        <div class="why-feature-card__title"><?= htmlspecialchars($item['title'] ?? '') ?></div>
                        <div class="why-feature-card__desc"><?= htmlspecialchars($item['desc'] ?? '') ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="why-section__img-wrap">
                <img src="<?= htmlspecialchars($homeSettings['home_why_image'] ?? '/assets/img/hero-collection.jpg') ?>"
                     alt="Why choose Aadeo Vibes"
                     class="why-section__img"
                     loading="lazy">
                <div class="why-section__img-badge">
                    10K+
                    <span>Happy Customers</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     OUR MISSION & VISION
     ============================================================ -->
<?php if (!empty($homeSettings['home_mission_text']) || !empty($homeSettings['home_vision_text'])): ?>
<section class="mission-section" aria-labelledby="mission-heading">
    <div class="container">
        <div class="mission-inner">
            <?php if (!empty($homeSettings['home_mission_image'])): ?>
            <div>
                <img src="<?= htmlspecialchars($homeSettings['home_mission_image']) ?>"
                     alt="Our Mission & Vision"
                     class="mission-img"
                     loading="lazy">
            </div>
            <?php endif; ?>
            <div>
                <div class="mission-eyebrow">Our Purpose</div>
                <h2 class="mission-title" id="mission-heading">Mission &amp; Vision</h2>
                <?php if (!empty($homeSettings['home_mission_text'])): ?>
                <div class="mission-tab">
                    <h3>🎯 Our Mission</h3>
                    <p><?= nl2br(htmlspecialchars($homeSettings['home_mission_text'])) ?></p>
                </div>
                <?php endif; ?>
                <?php if (!empty($homeSettings['home_vision_text'])): ?>
                <div class="mission-tab">
                    <h3>🌟 Our Vision</h3>
                    <p><?= nl2br(htmlspecialchars($homeSettings['home_vision_text'])) ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     TESTIMONIALS
     ============================================================ -->
<section class="testimonial-section" aria-labelledby="testimonials-heading">
    <div class="container">
        <div style="text-align: center; margin-bottom: 3rem;">
            <p style="color: #f0d080; font-weight: 700; letter-spacing: 0.2em; font-size: 0.8rem; text-transform: uppercase; margin-bottom: 0.75rem;">Real Reviews</p>
            <h2 style="color: #F8F6F3; font-size: clamp(1.8rem, 3.5vw, 2.5rem); font-weight: 800;" id="testimonials-heading">What Our Customers Say</h2>
        </div>
        <div class="testimonial-grid">
            <?php
            $testimonials = json_decode($homeSettings['home_testimonials'] ?? '[]', true);
            if (empty($testimonials)) {
                $testimonials = [
                    ['quote' => 'The quality is absolutely stunning. I ordered 3 dresses and each one exceeded my expectations. Will definitely shop again!', 'name' => 'Priya Sharma', 'location' => 'Mumbai, India', 'rating' => 5],
                    ['quote' => 'Fast delivery, beautiful packaging, and the fabric is so comfortable. Aadeo Vibes has become my go-to fashion store.',   'name' => 'Rahul Verma',  'location' => 'Delhi, India',   'rating' => 5],
                    ['quote' => 'Ordered a kurta set for a wedding and received SO many compliments. The fit guide was accurate and returns were easy.',   'name' => 'Ananya Patel',  'location' => 'Bangalore, India', 'rating' => 5],
                ];
            }
            foreach ($testimonials as $t): ?>
            <article class="testimonial-card">
                <div class="testimonial-card__stars" aria-label="<?= $t['rating'] ?? 5 ?> out of 5 stars">
                    <?= str_repeat('★', $t['rating'] ?? 5) ?>
                </div>
                <blockquote class="testimonial-card__quote">"<?= htmlspecialchars($t['quote'] ?? '') ?>"</blockquote>
                <div class="testimonial-card__author">
                    <div class="testimonial-card__avatar" aria-hidden="true"><?= strtoupper(substr($t['name'] ?? 'U', 0, 1)) ?></div>
                    <div>
                        <div class="testimonial-card__name"><?= htmlspecialchars($t['name'] ?? '') ?></div>
                        <div class="testimonial-card__location"><?= htmlspecialchars($t['location'] ?? '') ?></div>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     LET'S TALK — CONTACT SECTION (home page only)
     ============================================================ -->
<section class="contact-section" aria-labelledby="contact-heading">
    <div class="container">
        <div class="contact-section__inner">

            <!-- Left: Info Panel -->
            <div class="contact-info-panel">
                <div class="contact-info-panel__eyebrow">📩 Get In Touch</div>
                <h2 class="contact-info-panel__title" id="contact-heading">Let's Talk</h2>
                <p class="contact-info-panel__desc">
                    Reach out for any queries about orders, products, or anything else. We are here to help.
                </p>
                <div class="contact-details">
                    <div class="contact-detail-item">
                        <span class="contact-detail-item__icon">📞</span>
                        <div>
                            <div class="contact-detail-item__label">CALL US</div>
                            <div class="contact-detail-item__value"><?= htmlspecialchars($siteSettings['contact_phone'] ?? '+91 9999999999') ?></div>
                        </div>
                    </div>
                    <div class="contact-detail-item">
                        <span class="contact-detail-item__icon">✉️</span>
                        <div>
                            <div class="contact-detail-item__label">EMAIL</div>
                            <div class="contact-detail-item__value"><?= htmlspecialchars($siteSettings['contact_email'] ?? 'hello@aadeovibes.com') ?></div>
                        </div>
                    </div>
                    <div class="contact-detail-item">
                        <span class="contact-detail-item__icon">📍</span>
                        <div>
                            <div class="contact-detail-item__label">LOCATION</div>
                            <div class="contact-detail-item__value"><?= htmlspecialchars(($siteSettings['contact_address'] ?? '') . ' ' . ($siteSettings['contact_city'] ?? 'India')) ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Contact Form -->
            <div class="contact-form-panel">
                <form class="contact-form" id="contactForm" action="/contact/send" method="POST" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? '') ?>">
                    <div class="contact-form__row">
                        <div class="contact-form__field">
                            <input type="text" name="name" id="cf_name" class="contact-form__input" placeholder="Your Name" required autocomplete="name">
                        </div>
                        <div class="contact-form__field">
                            <input type="email" name="email" id="cf_email" class="contact-form__input" placeholder="Your Email" required autocomplete="email">
                        </div>
                    </div>
                    <div class="contact-form__field">
                        <select name="subject" id="cf_subject" class="contact-form__input contact-form__select">
                            <option value="" disabled selected>Select Subject...</option>
                            <option value="order">Order Enquiry</option>
                            <option value="return">Return / Exchange</option>
                            <option value="product">Product Query</option>
                            <option value="wholesale">Wholesale / Bulk</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="contact-form__field">
                        <textarea name="message" id="cf_message" class="contact-form__input contact-form__textarea" placeholder="Your Message..." required rows="4"></textarea>
                    </div>
                    <button type="submit" class="contact-form__btn" id="contactSubmitBtn">
                        SEND MESSAGE →
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>

<?php require VIEWS_PATH . '/customer/layouts/footer.php'; ?>
