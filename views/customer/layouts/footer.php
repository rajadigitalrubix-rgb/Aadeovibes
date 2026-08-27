<?php
/**
 * Customer Layout — Footer partial
 */
?>
</main><!-- /#main-content -->

<!-- Site Footer -->
<footer class="site-footer" role="contentinfo" style="background-color: #163E3E; color: #F8F6F3;">
    <div class="container">
        <div class="site-footer__grid">

            <!-- Brand Column -->
            <div class="footer-brand">
                <div class="footer-brand__logo" style="color: #F8F6F3;">Aadeo <span>Vibes</span></div>
                <p class="footer-brand__desc">
                    Premium fashion for every occasion. Discover curated collections that blend style,
                    comfort, and quality at prices you'll love.
                </p>
                <div class="footer-social">
                    <a href="#" class="footer-social__link" aria-label="Instagram">📸</a>
                    <a href="#" class="footer-social__link" aria-label="Facebook">📘</a>
                    <a href="#" class="footer-social__link" aria-label="Pinterest">📌</a>
                    <a href="#" class="footer-social__link" aria-label="YouTube">▶️</a>
                    <a href="#" class="footer-social__link" aria-label="WhatsApp">💬</a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="footer-col__title">Quick Links</h3>
                <nav class="footer-links" aria-label="Quick links">
                    <a href="/shop?filter=new_arrival" class="footer-links__item">New Arrivals</a>
                    <a href="/shop?filter=best_seller"  class="footer-links__item">Best Sellers</a>
                    <a href="/shop?sale=1"              class="footer-links__item">Sale</a>
                    <a href="/category/women"               class="footer-links__item">Women</a>
                    <a href="/category/men"                 class="footer-links__item">Men</a>
                    <a href="/category/accessories"         class="footer-links__item">Accessories</a>
                </nav>
            </div>

            <!-- Customer Service -->
            <div>
                <h3 class="footer-col__title">Customer Service</h3>
                <nav class="footer-links" aria-label="Customer service links">
                    <a href="/track-order"        class="footer-links__item">Track Your Order</a>
                    <a href="/returns"             class="footer-links__item">Returns & Exchanges</a>
                    <a href="/size-guide"          class="footer-links__item">Size Guide</a>
                    <a href="/faq"                 class="footer-links__item">FAQ</a>
                    <a href="/contact"             class="footer-links__item">Contact Us</a>
                    <a href="/shipping"            class="footer-links__item">Shipping Policy</a>
                </nav>
            </div>

            <!-- Newsletter -->
            <div>
                <h4 class="site-footer__title">Newsletter</h4>
                <p>Subscribe to get special offers, free giveaways, and once-in-a-lifetime deals.</p>
                <form action="/newsletter/subscribe" method="POST" style="display: flex; gap: var(--space-2); margin-top: var(--space-4);">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? '') ?>">
                    <input type="email" name="email" class="form-input" placeholder="Enter your email" required style="flex: 1;">
                    <button type="submit" class="btn btn--primary">Subscribe</button>
                </form>
                <p class="form-hint" style="margin-top: var(--space-3); color: rgba(255,255,255,0.35);">
                    No spam. Unsubscribe anytime.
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
            <div class="footer-payment">
                <span class="footer-payment__label">We accept:</span>
                <div class="footer-payment__icons">
                    <span title="Visa"             style="font-size:24px;">💳</span>
                    <span title="Mastercard"       style="font-size:24px;">💳</span>
                    <span title="UPI"              style="font-size:24px;">📱</span>
                    <span title="Cash on Delivery" style="font-size:24px;">💵</span>
                </div>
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
.site-footer a, 
.site-footer .footer-col__title,
.site-footer .site-footer__title,
.site-footer .footer-brand__desc,
.site-footer p {
    color: #F8F6F3 !important;
}
.site-footer a:hover {
    color: #f0d080 !important; /* Gold hover */
}
</style>

</body>
</html>
