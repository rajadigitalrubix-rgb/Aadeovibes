<?php
/**
 * Customer Login View
 */
$extraCss = ['/assets/css/auth.css'];
require VIEWS_PATH . '/customer/layouts/header.php';
?>

<div class="auth-page">
    <!-- Left Decorative Panel -->
    <div class="auth-panel">
        <a href="/" class="auth-panel__logo" aria-label="Aadeo Vibes home">
            Aadeo <span>Vibes</span>
        </a>
        <div class="auth-panel__content">
            <p class="auth-panel__eyebrow">Welcome Back</p>
            <h1 class="auth-panel__heading">
                Step back into<br>
                <em>premium</em> style.
            </h1>
            <p class="auth-panel__description">
                Sign in to manage your orders, track shipments, and access your curated wishlist of exclusive fashion pieces.
            </p>

            <div class="auth-panel__card">
                <img src="/assets/img/hero-collection.jpg" alt="Featured product" class="auth-panel__card-img">
                <div class="auth-panel__card-text">
                    <div class="auth-panel__card-name">Midnight Velvet Dress</div>
                    <div class="auth-panel__card-price">₹4,999</div>
                    <span class="auth-panel__card-badge">Back in Stock</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Form Panel -->
    <div class="auth-form-panel">
        <div class="auth-form">
            <div class="auth-form-header">
                <h2 class="auth-form-header__title">Sign In</h2>
                <p class="auth-form-header__subtitle">Enter your email and password to access your account.</p>
            </div>

            <?php if (!empty($flash['error'])): ?>
                <div class="alert alert--error" style="margin-bottom: var(--space-6);">
                    <?= htmlspecialchars($flash['error']) ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($flash['success'])): ?>
                <div class="alert alert--success" style="margin-bottom: var(--space-6);">
                    <?= htmlspecialchars($flash['success']) ?>
                </div>
            <?php endif; ?>

            <form action="/login" method="POST" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect ?? '/account') ?>">

                <div class="auth-form__group">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="auth-input-wrap">
                        <span class="auth-input-icon">✉️</span>
                        <input type="email" id="email" name="email" class="form-input" required autocomplete="email">
                    </div>
                </div>

                <div class="auth-form__group">
                    <div class="flex justify-between items-center mb-2">
                        <label for="password" class="form-label mb-0">Password</label>
                        <a href="/forgot-password" class="auth-forgot-link">Forgot password?</a>
                    </div>
                    <div class="auth-input-wrap">
                        <span class="auth-input-icon">🔒</span>
                        <input type="password" id="password" name="password" class="form-input" required autocomplete="current-password">
                        <button type="button" class="auth-password-toggle" aria-label="Toggle password visibility">👁️</button>
                    </div>
                </div>

                <button type="submit" class="btn btn--primary btn--full auth-form__submit">
                    Sign In
                </button>

                <div class="auth-divider">Or continue with</div>

                <div class="auth-social">
                    <button type="button" class="auth-social__btn" disabled>
                        <img src="https://www.google.com/favicon.ico" alt="" width="16" height="16">
                        Sign in with Google (Coming Soon)
                    </button>
                </div>

                <div class="auth-bottom-link">
                    Don't have an account? <a href="/register">Create an account</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$inlineJs = <<<JS
// Password toggle functionality
document.querySelectorAll('.auth-password-toggle').forEach(btn => {
    btn.addEventListener('click', function() {
        const input = this.previousElementSibling;
        if (input.type === 'password') {
            input.type = 'text';
            this.textContent = '🙈';
        } else {
            input.type = 'password';
            this.textContent = '👁️';
        }
    });
});
JS;

require VIEWS_PATH . '/customer/layouts/footer.php';
?>
