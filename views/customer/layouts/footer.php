<?php
/**
 * Customer Layout — Footer partial
 */
?>
</main><!-- /#main-content -->

<!-- ============================================================
     CONTACT / LET'S TALK SECTION (before footer)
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
                            <div class="contact-detail-item__value">
                                <?= htmlspecialchars($siteSettings['contact_phone'] ?? '+91 9999999999') ?>
                            </div>
                        </div>
                    </div>
                    <div class="contact-detail-item">
                        <span class="contact-detail-item__icon">✉️</span>
                        <div>
                            <div class="contact-detail-item__label">EMAIL</div>
                            <div class="contact-detail-item__value">
                                <?= htmlspecialchars($siteSettings['contact_email'] ?? 'hello@aadeovibes.com') ?>
                            </div>
                        </div>
                    </div>
                    <div class="contact-detail-item">
                        <span class="contact-detail-item__icon">📍</span>
                        <div>
                            <div class="contact-detail-item__label">LOCATION</div>
                            <div class="contact-detail-item__value">
                                <?= htmlspecialchars($siteSettings['contact_address'] ?? 'India') ?>
                            </div>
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

<!-- ============================================================
     SITE FOOTER
     ============================================================ -->
<footer class="site-footer" role="contentinfo">
    <div class="container">

        <!-- Footer Main Grid -->
        <div class="site-footer__grid">

            <!-- Brand Column -->
            <div class="footer-brand">
                <?php
                $footerLogo = $siteSettings['site_logo'] ?? '';
                ?>
                <?php if ($footerLogo): ?>
                    <div class="footer-brand__logo">
                        <img src="<?= htmlspecialchars($footerLogo) ?>" alt="Aadeo Vibes" style="height:48px;width:auto;object-fit:contain;">
                    </div>
                <?php else: ?>
                    <div class="footer-brand__logo">Aadeo <span>Vibes</span></div>
                <?php endif; ?>

                <p class="footer-brand__desc">
                    Premium fashion for every occasion. Discover curated collections that blend style, comfort &amp; quality.
                </p>

                <div class="footer-contact-list">
                    <div class="footer-contact-list__item">
                        <span>📍</span>
                        <span><?= htmlspecialchars($siteSettings['contact_address'] ?? 'India') ?></span>
                    </div>
                    <div class="footer-contact-list__item">
                        <span>✉️</span>
                        <a href="mailto:<?= htmlspecialchars($siteSettings['contact_email'] ?? 'hello@aadeovibes.com') ?>">
                            <?= htmlspecialchars($siteSettings['contact_email'] ?? 'hello@aadeovibes.com') ?>
                        </a>
                    </div>
                    <div class="footer-contact-list__item">
                        <span>📞</span>
                        <a href="tel:<?= htmlspecialchars($siteSettings['contact_phone'] ?? '') ?>">
                            <?= htmlspecialchars($siteSettings['contact_phone'] ?? '+91 9999999999') ?>
                        </a>
                    </div>
                </div>

                <!-- Social Icons -->
                <div class="footer-social">
                    <a href="<?= htmlspecialchars($siteSettings['social_facebook'] ?? '#') ?>" class="footer-social__link" aria-label="Facebook" target="_blank" rel="noopener">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                    </a>
                    <a href="<?= htmlspecialchars($siteSettings['social_instagram'] ?? '#') ?>" class="footer-social__link" aria-label="Instagram" target="_blank" rel="noopener">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                    </a>
                    <a href="<?= htmlspecialchars($siteSettings['social_youtube'] ?? '#') ?>" class="footer-social__link" aria-label="YouTube" target="_blank" rel="noopener">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 00-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 00-1.95 1.96A29 29 0 001 12a29 29 0 00.46 5.58A2.78 2.78 0 003.41 19.54C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 001.95-1.95A29 29 0 0023 12a29 29 0 00-.46-5.58z"/><polygon fill="#1B4D4D" points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02"/></svg>
                    </a>
                    <?php
                    $waNumber = preg_replace('/\D/', '', $siteSettings['social_whatsapp'] ?? $siteSettings['contact_phone'] ?? '');
                    if ($waNumber): ?>
                    <a href="https://wa.me/<?= htmlspecialchars($waNumber) ?>" class="footer-social__link" aria-label="WhatsApp" target="_blank" rel="noopener">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/></svg>
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Categories Column -->
            <div>
                <h3 class="footer-col__title">Categories</h3>
                <nav class="footer-links" aria-label="Category links">
                    <a href="/category/men" class="footer-links__item">Men</a>
                    <a href="/category/women" class="footer-links__item">Women</a>
                    <a href="/category/kids" class="footer-links__item">Kids</a>
                    <a href="/category/ethnic-wear" class="footer-links__item">Ethnic Wear</a>
                    <a href="/category/western-wear" class="footer-links__item">Western Wear</a>
                    <a href="/category/accessories" class="footer-links__item">Accessories</a>
                    <a href="/shop?filter=new_arrival" class="footer-links__item">New Arrivals</a>
                    <a href="/shop?filter=best_seller" class="footer-links__item">Best Sellers</a>
                    <a href="/shop?sale=1" class="footer-links__item">Sale</a>
                </nav>
            </div>

            <!-- Useful Links Column -->
            <div>
                <h3 class="footer-col__title">Useful Links</h3>
                <nav class="footer-links" aria-label="Useful links">
                    <a href="/account" class="footer-links__item">My Account</a>
                    <a href="/track-order" class="footer-links__item">Track Order</a>
                    <a href="/returns" class="footer-links__item">Returns &amp; Exchanges</a>
                    <a href="/size-guide" class="footer-links__item">Size Guide</a>
                    <a href="/faq" class="footer-links__item">FAQ</a>
                    <a href="/contact" class="footer-links__item">Contact Us</a>
                    <a href="/shipping" class="footer-links__item">Shipping Policy</a>
                    <a href="/privacy-policy" class="footer-links__item">Privacy Policy</a>
                    <a href="/terms" class="footer-links__item">Terms of Service</a>
                </nav>
            </div>

            <!-- Newsletter Column -->
            <div class="footer-newsletter">
                <h3 class="footer-col__title">Newsletter Signup</h3>
                <p class="footer-newsletter__desc">
                    Subscribe to our newsletter and get <strong>10% off</strong> your first purchase.
                </p>
                <form action="/newsletter/subscribe" method="POST" class="footer-newsletter-form">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? '') ?>">
                    <div class="footer-newsletter-input-wrap">
                        <input type="email" name="email" class="footer-newsletter-input" placeholder="Enter email address" required aria-label="Email address">
                        <button type="submit" class="footer-newsletter-btn" aria-label="Subscribe">Subscribe</button>
                    </div>
                </form>
            </div>

        </div><!-- /.site-footer__grid -->

        <!-- Footer Bottom Bar -->
        <div class="site-footer__bottom">
            <!-- Payment Icons -->
            <div class="footer-payment-icons">
                <?php $paymentImg = $siteSettings['footer_payment_icons'] ?? ''; ?>
                <?php if ($paymentImg): ?>
                    <img src="<?= htmlspecialchars($paymentImg) ?>" alt="Payment Methods" style="max-height:36px;object-fit:contain;">
                <?php else: ?>
                    <span class="footer-payment-badge">UPI</span>
                    <span class="footer-payment-badge">NetBanking</span>
                    <span class="footer-payment-badge">Paytm</span>
                    <span class="footer-payment-badge">PayPal</span>
                    <span class="footer-payment-badge">RuPay</span>
                    <span class="footer-payment-badge">Visa</span>
                    <span class="footer-payment-badge">Mastercard</span>
                <?php endif; ?>
            </div>

            <!-- Business hours & Contact -->
            <div class="footer-bottom-info">
                <?= htmlspecialchars($siteSettings['business_hours'] ?? '10:00am – 6:00pm IST, Mon–Sat') ?>
                &nbsp;|&nbsp;
                <?= htmlspecialchars($siteSettings['contact_phone'] ?? '+91 9999999999') ?>
                &nbsp;|&nbsp;
                <a href="mailto:<?= htmlspecialchars($siteSettings['contact_email'] ?? '') ?>">
                    <?= htmlspecialchars($siteSettings['contact_email'] ?? 'hello@aadeovibes.com') ?>
                </a>
            </div>

            <!-- Copyright -->
            <p class="footer-copyright">
                <?= htmlspecialchars($siteSettings['site_name'] ?? 'Aadeo Vibes') ?> — Premium Fashion
                &nbsp;|&nbsp; All Rights Reserved &copy; <?= date('Y') ?>
                <a href="https://aadeo.digitalrubix.site/" style="color:inherit;opacity:0.6;">aadeovibes.com</a>
            </p>

        </div><!-- /.site-footer__bottom -->

    </div><!-- /.container -->

    <!-- ── LOGO MARQUEE ──────────────────────────────────── -->
    <div class="footer-marquee-wrap" aria-hidden="true">
        <div class="footer-marquee-track">
            <?php
            $logoText = $siteSettings['site_name'] ?? 'AADEO VIBES';
            $logoImg  = $siteSettings['site_logo'] ?? '';
            for ($i = 0; $i < 10; $i++):
            ?>
                <?php if ($logoImg): ?>
                    <span class="footer-marquee-item">
                        <img src="<?= htmlspecialchars($logoImg) ?>" alt="" style="height:28px;opacity:0.25;filter:brightness(2);">
                    </span>
                <?php else: ?>
                    <span class="footer-marquee-item"><?= htmlspecialchars(strtoupper($logoText)) ?></span>
                <?php endif; ?>
            <?php endfor; ?>
            <!-- Duplicate for seamless loop -->
            <?php for ($i = 0; $i < 10; $i++): ?>
                <?php if ($logoImg): ?>
                    <span class="footer-marquee-item">
                        <img src="<?= htmlspecialchars($logoImg) ?>" alt="" style="height:28px;opacity:0.25;filter:brightness(2);">
                    </span>
                <?php else: ?>
                    <span class="footer-marquee-item"><?= htmlspecialchars(strtoupper($logoText)) ?></span>
                <?php endif; ?>
            <?php endfor; ?>
        </div>
    </div>

</footer>

<style>
/* ── FOOTER MARQUEE ── */
.footer-marquee-wrap {
    overflow: hidden;
    background: #153d3d;
    padding: 0.8rem 0;
    border-top: 1px solid rgba(255,255,255,0.06);
}
.footer-marquee-track {
    display: flex;
    align-items: center;
    gap: 2.5rem;
    white-space: nowrap;
    animation: marqueeScroll 22s linear infinite;
    width: max-content;
}
.footer-marquee-track:hover { animation-play-state: paused; }
.footer-marquee-item {
    font-family: var(--font-heading, 'Cormorant Garamond', serif);
    font-size: 1.6rem;
    font-weight: 800;
    letter-spacing: 0.12em;
    color: rgba(248,246,243,0.18);
    text-transform: uppercase;
    user-select: none;
    flex-shrink: 0;
}
@keyframes marqueeScroll {
    0%   { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}
</style>

<!-- JavaScript -->
<script src="/assets/js/app.js" defer></script>
<?php if (!empty($extraJs)): ?>
    <?php foreach ($extraJs as $js): ?>
        <script src="<?= htmlspecialchars($js) ?>" defer></script>
    <?php endforeach; ?>
<?php endif; ?>

<!-- Inline page scripts -->
<?php if (!empty($inlineJs)): ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        <?= $inlineJs ?>
    });
    </script>
<?php endif; ?>

<style>
/* ============================================================
   CONTACT SECTION — "LET'S TALK"
   ============================================================ */
.contact-section {
    background: #F8F6F3;
    padding: 5rem 0;
}
.contact-section__inner {
    display: grid;
    grid-template-columns: 1fr 1.4fr;
    gap: 3rem;
    align-items: stretch;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 8px 40px rgba(27,77,77,0.10);
    overflow: hidden;
}
@media (max-width: 768px) {
    .contact-section__inner { grid-template-columns: 1fr; }
}

/* Left Info Panel */
.contact-info-panel {
    background: linear-gradient(145deg, rgba(27,77,77,0.07) 0%, rgba(240,208,128,0.12) 100%);
    padding: 2.5rem;
}
.contact-info-panel__eyebrow {
    display: inline-block;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: #1B4D4D;
    background: rgba(240,208,128,0.3);
    padding: 0.25rem 0.9rem;
    border-radius: 50px;
    margin-bottom: 1rem;
}
.contact-info-panel__title {
    font-family: var(--font-heading, 'Cormorant Garamond', serif);
    font-size: clamp(2rem, 4vw, 2.8rem);
    font-weight: 800;
    color: #1B4D4D;
    margin-bottom: 0.75rem;
    line-height: 1.15;
}
.contact-info-panel__desc {
    color: #6b7280;
    font-size: 0.95rem;
    line-height: 1.6;
    margin-bottom: 2rem;
}
.contact-details { display: flex; flex-direction: column; gap: 1.25rem; }
.contact-detail-item {
    display: flex;
    align-items: flex-start;
    gap: 0.9rem;
    padding: 0.9rem 1.1rem;
    background: #fff;
    border-radius: 12px;
    border: 1px solid rgba(27,77,77,0.08);
    transition: box-shadow 0.2s, transform 0.2s;
}
.contact-detail-item:hover {
    box-shadow: 0 4px 16px rgba(27,77,77,0.10);
    transform: translateY(-2px);
}
.contact-detail-item__icon { font-size: 1.3rem; flex-shrink: 0; }
.contact-detail-item__label {
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #9ca3af;
    margin-bottom: 0.2rem;
}
.contact-detail-item__value {
    font-size: 0.95rem;
    font-weight: 600;
    color: #1B4D4D;
}

/* Right Form Panel */
.contact-form-panel {
    padding: 2.5rem 2.5rem 2.5rem 2rem;
    display: flex;
    align-items: center;
}
.contact-form {
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 1.1rem;
}
.contact-form__row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}
@media (max-width: 480px) { .contact-form__row { grid-template-columns: 1fr; } }
.contact-form__field { width: 100%; }
.contact-form__input {
    width: 100%;
    padding: 0.85rem 1rem;
    border: 1.5px solid #e5e7eb;
    border-radius: 10px;
    font-size: 0.95rem;
    color: #374151;
    background: #fafafa;
    outline: none;
    transition: border-color 0.25s, box-shadow 0.25s;
    font-family: inherit;
    box-sizing: border-box;
}
.contact-form__input:focus {
    border-color: #1B4D4D;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(27,77,77,0.08);
}
.contact-form__input::placeholder { color: #9ca3af; }
.contact-form__select { appearance: none; cursor: pointer; }
.contact-form__textarea { resize: vertical; min-height: 110px; }
.contact-form__btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    background: #1B4D4D;
    color: #f0d080;
    font-weight: 700;
    font-size: 0.9rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    padding: 0.9rem 2rem;
    border: none;
    border-radius: 50px;
    cursor: pointer;
    transition: background 0.25s, transform 0.2s, box-shadow 0.2s;
    align-self: flex-start;
}
.contact-form__btn:hover {
    background: #153d3d;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(27,77,77,0.25);
}

/* ============================================================
   FOOTER REDESIGN
   ============================================================ */
.site-footer {
    background: #1B4D4D;
    color: rgba(248,246,243,0.85);
    padding-top: 4rem;
}
.site-footer__grid {
    display: grid;
    grid-template-columns: 1.6fr 1fr 1fr 1.2fr;
    gap: 2.5rem;
    padding-bottom: 3rem;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}
@media (max-width: 1024px) { .site-footer__grid { grid-template-columns: 1fr 1fr; } }
@media (max-width: 640px)  { .site-footer__grid { grid-template-columns: 1fr; } }

/* Brand */
.footer-brand__logo {
    font-family: var(--font-heading, 'Cormorant Garamond', serif);
    font-size: 2rem;
    font-weight: 800;
    color: #f0d080;
    margin-bottom: 0.85rem;
    letter-spacing: 0.02em;
}
.footer-brand__logo span { color: #fff; }
.footer-brand__logo img { height: 48px; width: auto; object-fit: contain; }

.footer-brand__desc {
    font-size: 0.87rem;
    line-height: 1.65;
    color: rgba(248,246,243,0.7);
    margin-bottom: 1.25rem;
}

/* Contact list inside footer brand */
.footer-contact-list { display: flex; flex-direction: column; gap: 0.6rem; margin-bottom: 1.25rem; }
.footer-contact-list__item {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    font-size: 0.86rem;
    color: rgba(248,246,243,0.75);
}
.footer-contact-list__item a {
    color: rgba(248,246,243,0.75);
    text-decoration: none;
    transition: color 0.2s;
}
.footer-contact-list__item a:hover { color: #f0d080; }

/* Social */
.footer-social { display: flex; gap: 0.6rem; flex-wrap: wrap; }
.footer-social__link {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    border: 1.5px solid rgba(255,255,255,0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgba(248,246,243,0.7);
    text-decoration: none;
    transition: all 0.2s;
}
.footer-social__link:hover {
    background: #f0d080;
    border-color: #f0d080;
    color: #1B4D4D;
}

/* Columns */
.footer-col__title {
    font-size: 0.82rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    color: #fff;
    margin-bottom: 1.1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid rgba(240,208,128,0.35);
}

.footer-links { display: flex; flex-direction: column; gap: 0.5rem; }
.footer-links__item {
    font-size: 0.875rem;
    color: rgba(248,246,243,0.7);
    text-decoration: none;
    transition: color 0.2s, padding-left 0.2s;
    display: inline-block;
}
.footer-links__item:hover { color: #f0d080; padding-left: 4px; }

/* Newsletter */
.footer-newsletter__desc {
    font-size: 0.875rem;
    color: rgba(248,246,243,0.7);
    line-height: 1.55;
    margin-bottom: 1.1rem;
}
.footer-newsletter-input-wrap {
    display: flex;
    gap: 0.5rem;
    align-items: center;
    background: rgba(255,255,255,0.07);
    border: 1.5px solid rgba(255,255,255,0.15);
    border-radius: 8px;
    padding: 0.3rem 0.3rem 0.3rem 0.85rem;
    transition: border-color 0.2s;
}
.footer-newsletter-input-wrap:focus-within { border-color: #f0d080; }
.footer-newsletter-input {
    background: transparent;
    border: none;
    color: #F8F6F3;
    font-size: 0.875rem;
    outline: none;
    flex: 1;
    min-width: 0;
}
.footer-newsletter-input::placeholder { color: rgba(255,255,255,0.35); }
.footer-newsletter-btn {
    background: #f0d080;
    color: #1B4D4D;
    border: none;
    border-radius: 6px;
    padding: 0.55rem 0.9rem;
    font-size: 0.8rem;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
    transition: background 0.2s;
}
.footer-newsletter-btn:hover { background: #e8c560; }

/* Footer Bottom */
.site-footer__bottom {
    padding: 1.75rem 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1rem;
    text-align: center;
}
.footer-payment-icons {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    justify-content: center;
}
.footer-payment-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(255,255,255,0.95);
    color: #374151;
    font-size: 0.75rem;
    font-weight: 700;
    padding: 0.35rem 0.75rem;
    border-radius: 6px;
    letter-spacing: 0.03em;
    box-shadow: 0 2px 4px rgba(0,0,0,0.10);
}
.footer-bottom-info {
    font-size: 0.82rem;
    color: rgba(248,246,243,0.6);
}
.footer-bottom-info a {
    color: rgba(248,246,243,0.6);
    text-decoration: none;
    transition: color 0.2s;
}
.footer-bottom-info a:hover { color: #f0d080; }
.footer-copyright {
    font-size: 0.8rem;
    color: rgba(248,246,243,0.45);
    margin: 0;
}
</style>

</body>
</html>
