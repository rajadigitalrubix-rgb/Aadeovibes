<?php
/**
 * Customer Forgot Password View
 */
$extraCss = ['/assets/css/auth.css'];
require VIEWS_PATH . '/customer/layouts/auth_header.php';
?>

<div class="auth-page">
    <!-- Left Decorative Panel -->
    <div class="auth-panel" style="background: linear-gradient(145deg, var(--color-deep-plum) 0%, var(--color-midnight) 100%);">
        <a href="/" class="auth-panel__logo" aria-label="Aadeo Vibes home">
            Aadeo <span>Vibes</span>
        </a>
        <div class="auth-panel__content">
            <h1 class="auth-panel__heading">
                Lost your<br>
                <em>password?</em>
            </h1>
            <p class="auth-panel__description">
                Don't worry, it happens to the best of us. Enter your email and we'll send you a link to get back into your account safely.
            </p>
        </div>
    </div>

    <!-- Right Form Panel -->
    <div class="auth-form-panel">
        <div class="auth-form">
            <a href="/login" class="auth-form-header__back">← Back to sign in</a>
            
            <div class="auth-form-header">
                <h2 class="auth-form-header__title">Reset Password</h2>
                <p class="auth-form-header__subtitle">Enter the email address associated with your account.</p>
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
            <?php else: ?>

            <form action="/forgot-password" method="POST" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

                <div class="auth-form__group">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="auth-input-wrap">
                        <span class="auth-input-icon">✉️</span>
                        <input type="email" id="email" name="email" class="form-input" required autocomplete="email">
                    </div>
                </div>

                <button type="submit" class="btn btn--primary btn--full auth-form__submit">
                    Send Reset Link
                </button>
            </form>
            
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
require VIEWS_PATH . '/customer/layouts/auth_footer.php';
?>
