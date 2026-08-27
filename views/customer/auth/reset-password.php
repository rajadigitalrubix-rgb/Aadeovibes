<?php
/**
 * Customer Reset Password View
 */
$extraCss = ['/assets/css/auth.css'];
require VIEWS_PATH . '/customer/layouts/auth_header.php';
?>

<div class="auth-page">
    <!-- Left Decorative Panel -->
    <div class="auth-panel" style="background: linear-gradient(145deg, var(--color-midnight) 0%, var(--color-charcoal) 100%);">
        <a href="/" class="auth-panel__logo" aria-label="Aadeo Vibes home">
            Aadeo <span>Vibes</span>
        </a>
        <div class="auth-panel__content">
            <h1 class="auth-panel__heading">
                Secure your<br>
                <em>account.</em>
            </h1>
            <p class="auth-panel__description">
                Create a strong, new password to keep your account safe and your shopping experience secure.
            </p>
        </div>
    </div>

    <!-- Right Form Panel -->
    <div class="auth-form-panel">
        <div class="auth-form">
            <div class="auth-form-header">
                <h2 class="auth-form-header__title">Create New Password</h2>
                <p class="auth-form-header__subtitle">Enter your new password below.</p>
            </div>

            <?php if (!empty($flash['error'])): ?>
                <div class="alert alert--error" style="margin-bottom: var(--space-6);">
                    <?= htmlspecialchars($flash['error']) ?>
                </div>
            <?php endif; ?>

            <form action="/reset-password/<?= htmlspecialchars($token) ?>" method="POST" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

                <div class="auth-form__group">
                    <label for="password" class="form-label">New Password</label>
                    <div class="auth-input-wrap">
                        <span class="auth-input-icon">🔒</span>
                        <input type="password" id="password" name="password" class="form-input" required autocomplete="new-password">
                        <button type="button" class="auth-password-toggle" aria-label="Toggle password visibility">👁️</button>
                    </div>
                    <div class="password-strength">
                        <div class="password-strength__bar">
                            <div class="password-strength__fill" id="pw-strength-fill"></div>
                        </div>
                        <div class="password-strength__text" id="pw-strength-text">Password must be at least 8 characters</div>
                    </div>
                </div>

                <div class="auth-form__group">
                    <label for="confirm_password" class="form-label">Confirm New Password</label>
                    <div class="auth-input-wrap">
                        <span class="auth-input-icon">🔒</span>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-input" required autocomplete="new-password">
                        <button type="button" class="auth-password-toggle" aria-label="Toggle password visibility">👁️</button>
                    </div>
                </div>

                <button type="submit" class="btn btn--primary btn--full auth-form__submit">
                    Reset Password
                </button>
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

// Password strength meter
const pwInput = document.getElementById('password');
const pwFill = document.getElementById('pw-strength-fill');
const pwText = document.getElementById('pw-strength-text');

if (pwInput && pwFill && pwText) {
    pwInput.addEventListener('input', function() {
        const val = this.value;
        let strength = 0;
        
        if (val.length >= 8) strength++;
        if (/[A-Z]/.test(val)) strength++;
        if (/\d/.test(val) || /[^A-Za-z0-9]/.test(val)) strength++;
        
        pwFill.className = 'password-strength__fill';
        
        if (val.length === 0) {
            pwFill.style.width = '0%';
            pwText.textContent = 'Password must be at least 8 characters';
        } else if (strength === 1) {
            pwFill.classList.add('password-strength__fill--weak');
            pwText.textContent = 'Weak password';
        } else if (strength === 2) {
            pwFill.classList.add('password-strength__fill--fair');
            pwText.textContent = 'Good password';
        } else if (strength >= 3) {
            pwFill.classList.add('password-strength__fill--strong');
            pwText.textContent = 'Strong password';
        }
    });
}
JS;

require VIEWS_PATH . '/customer/layouts/auth_footer.php';
?>
