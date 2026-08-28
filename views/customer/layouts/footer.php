<?php
/**
 * Customer Layout — Footer partial
 */
?>
</main><!-- /#main-content -->

<!-- Site Footer -->
<footer class="site-footer" role="contentinfo" style="color: #F8F6F3;">
    <div class="container">
        <div class="site-footer__grid">

            <!-- Brand Column -->
            <div class="footer-brand">
                <?php
                // Load site logo from settings if available
                $footerLogo = $siteSettings['site_logo'] ?? '';
                ?>
                <?php if ($footerLogo): ?>
                    <div class="footer-brand__logo">
                        <img src="<?= htmlspecialchars($footerLogo) ?>" alt="Aadeo Vibes" style="height:42px;width:auto;">
                    </div>
                <?php else: ?>
                    <div class="footer-brand__logo" style="color:#F8F6F3;">Aadeo <span style="color:#f0d080;">Vibes</span></div>
                <?php endif; ?>
                <p class="footer-brand__desc">
                    Premium fashion for every occasion. Discover curated collections that blend style,
                    comfort, and quality at prices you'll love.
                </p>
                <div class="footer-social">
                    <!-- Instagram -->
                    <a href="<?= htmlspecialchars($siteSettings['social_instagram'] ?? '#') ?>" class="footer-social__link" aria-label="Instagram" target="_blank" rel="noopener">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/e/e7/Instagram_logo_2016.svg" alt="Instagram" style="width:24px;height:24px;">
                    </a>
                    <!-- Facebook -->
                    <a href="<?= htmlspecialchars($siteSettings['social_facebook'] ?? '#') ?>" class="footer-social__link" aria-label="Facebook" target="_blank" rel="noopener">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/b/b8/2021_Facebook_icon.svg" alt="Facebook" style="width:24px;height:24px;">
                    </a>
                    <!-- Pinterest -->
                    <a href="<?= htmlspecialchars($siteSettings['social_pinterest'] ?? '#') ?>" class="footer-social__link" aria-label="Pinterest" target="_blank" rel="noopener">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/0/08/Pinterest-logo.png" alt="Pinterest" style="width:24px;height:24px;">
                    </a>
                    <!-- YouTube -->
                    <a href="<?= htmlspecialchars($siteSettings['social_youtube'] ?? '#') ?>" class="footer-social__link" aria-label="YouTube" target="_blank" rel="noopener">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/0/09/YouTube_full-color_icon_%282017%29.svg" alt="YouTube" style="width:24px;height:24px;">
                    </a>
                    <!-- WhatsApp -->
                    <?php 
                    $waNumber = preg_replace('/\D/', '', $siteSettings['social_whatsapp'] ?? $siteSettings['contact_phone'] ?? '');
                    if ($waNumber):
                    ?>
                    <a href="https://wa.me/<?= htmlspecialchars($waNumber) ?>" class="footer-social__link" aria-label="WhatsApp" target="_blank" rel="noopener">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp" style="width:24px;height:24px;">
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="footer-col__title">Quick Links</h3>
                <nav class="footer-links" aria-label="Quick links">
                    <a href="/shop?filter=new_arrival" class="footer-links__item">New Arrivals</a>
                    <a href="/shop?filter=best_seller"  class="footer-links__item">Best Sellers</a>
                    <a href="/shop?sale=1"              class="footer-links__item">Sale</a>
                    <a href="/category/women"           class="footer-links__item">Women</a>
                    <a href="/category/men"             class="footer-links__item">Men</a>
                    <a href="/category/accessories"     class="footer-links__item">Accessories</a>
                </nav>
            </div>

            <!-- Customer Service -->
            <div>
                <h3 class="footer-col__title">Customer Service</h3>
                <nav class="footer-links" aria-label="Customer service links">
                    <a href="/track-order"   class="footer-links__item">Track Your Order</a>
                    <a href="/returns"        class="footer-links__item">Returns &amp; Exchanges</a>
                    <a href="/size-guide"     class="footer-links__item">Size Guide</a>
                    <a href="/faq"            class="footer-links__item">FAQ</a>
                    <a href="/contact"        class="footer-links__item">Contact Us</a>
                    <a href="/shipping"       class="footer-links__item">Shipping Policy</a>
                </nav>
            </div>

            <!-- Newsletter -->
            <div class="footer-newsletter">
                <h4 class="site-footer__title">Join the Vibe</h4>
                <p class="footer-newsletter__desc">Subscribe to our newsletter and get <strong>10% off</strong> your first purchase. Plus, early access to new drops.</p>
                <form action="/newsletter/subscribe" method="POST" class="newsletter-form">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? '') ?>">
                    <div class="newsletter-input-group">
                        <input type="email" name="email" class="newsletter-input" placeholder="Your email address" required aria-label="Email address">
                        <button type="submit" class="newsletter-btn" aria-label="Subscribe">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </button>
                    </div>
                </form>
                <p class="form-hint" style="margin-top: 0.75rem; color: rgba(255,255,255,0.4); font-size: 0.75rem;">
                    By subscribing, you agree to our <a href="/privacy-policy" style="color: inherit; text-decoration: underline;">Privacy Policy</a>.
                </p>
            </div>

        </div><!-- /.site-footer__grid -->

        <!-- Footer Bottom -->
        <div class="site-footer__bottom">
            <p class="footer-copyright">
                &copy; <?= date('Y') ?> Aadeo Vibes. All rights reserved.
                &nbsp;|&nbsp;
                <a href="/privacy-policy" style="color: inherit; border-bottom: 1px solid rgba(255,255,255,0.3);">Privacy Policy</a>
                &nbsp;|&nbsp;
                <a href="/terms"          style="color: inherit; border-bottom: 1px solid rgba(255,255,255,0.3);">Terms of Service</a>
            </p>
            <div class="footer-payment" style="justify-content: flex-end; width: 100%;">
                <?php $paymentIcons = $siteSettings['footer_payment_icons'] ?? ''; ?>
                <?php if ($paymentIcons): ?>
                    <img src="<?= htmlspecialchars($paymentIcons) ?>" alt="Payment Methods" style="height: 30px; width: auto; object-fit: contain;">
                <?php endif; ?>
            </div>
        </div>

    </div><!-- /.container -->
</footer>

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
/* Footer Color Distinction */
.site-footer {
    background-color: #1B4D4D !important;
}
.site-footer a,
.site-footer .footer-col__title,
.site-footer .site-footer__title,
.site-footer .footer-brand__desc,
.site-footer p {
    color: #F8F6F3 !important;
}
.site-footer a:hover {
    color: #f0d080 !important;
}

/* Social Media Icon Buttons */
.footer-social {
    display: flex;
    gap: 0.65rem;
    margin-top: 1.25rem;
    flex-wrap: wrap;
}
.footer-social__link {
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.2s;
    text-decoration: none;
}
.footer-social__link:hover {
    transform: translateY(-3px);
}
.footer-social__link img {
    border-radius: 4px;
}

/* Newsletter Form */
.footer-newsletter {
    background: rgba(255, 255, 255, 0.03);
    padding: 1.5rem;
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.05);
}
.footer-newsletter__desc {
    font-size: 0.9rem;
    line-height: 1.5;
    margin-bottom: 1.25rem;
    color: rgba(248, 246, 243, 0.8) !important;
}
.newsletter-input-group {
    display: flex;
    position: relative;
}
.newsletter-input {
    width: 100%;
    background: transparent;
    border: 0;
    border-bottom: 2px solid rgba(255, 255, 255, 0.2);
    color: #F8F6F3;
    padding: 0.75rem 2.5rem 0.75rem 0;
    font-size: 1rem;
    transition: border-color 0.3s;
    outline: none;
}
.newsletter-input::placeholder {
    color: rgba(255, 255, 255, 0.4);
}
.newsletter-input:focus {
    border-bottom-color: #f0d080;
}
.newsletter-btn {
    position: absolute;
    right: 0;
    top: 50%;
    transform: translateY(-50%);
    background: transparent;
    border: none;
    color: #f0d080;
    cursor: pointer;
    padding: 0.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.3s;
}
.newsletter-btn:hover {
    transform: translateY(-50%) translateX(3px);
}

/* Footer Bottom Layout */
.site-footer__bottom {
    margin-top: 3rem;
    padding-top: 2rem;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 1.5rem;
}
.footer-copyright {
    color: rgba(255, 255, 255, 0.6) !important;
    font-size: 0.85rem;
    margin: 0;
}
.footer-copyright a {
    color: rgba(255, 255, 255, 0.6) !important;
    transition: color 0.3s;
    text-decoration: none;
}
.footer-copyright a:hover {
    color: #f0d080 !important;
    border-color: #f0d080 !important;
}
</style>

</body>
</html>
