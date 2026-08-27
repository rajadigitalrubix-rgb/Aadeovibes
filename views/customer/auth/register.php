<?php
/**
 * Customer Register View
 */
$extraCss = ['/assets/css/auth.css'];
require VIEWS_PATH . '/customer/layouts/auth_header.php';

$errors = $_SESSION['form_errors'] ?? [];
$input  = $_SESSION['form_input']  ?? [];
unset($_SESSION['form_errors'], $_SESSION['form_input']);
?>

<div class="auth-page">
    <!-- Left Decorative Panel -->
    <div class="auth-panel" style="background: linear-gradient(145deg, var(--color-midnight) 0%, var(--color-deep-plum) 100%);">
        <a href="/" class="auth-panel__logo" aria-label="Aadeo Vibes home">
            Aadeo <span>Vibes</span>
        </a>
        <div class="auth-panel__content">
            <p class="auth-panel__eyebrow">Join the Club</p>
            <h1 class="auth-panel__heading">
                Unlock exclusive<br>
                <em>benefits</em>.
            </h1>
            
            <ul class="auth-perks">
                <li class="auth-perks__item">
                    <span class="auth-perks__icon">✨</span>
                    Early access to new collections and sales
                </li>
                <li class="auth-perks__item">
                    <span class="auth-perks__icon">🚚</span>
                    Free shipping on orders over ₹999
                </li>
                <li class="auth-perks__item">
                    <span class="auth-perks__icon">🎁</span>
                    Birthday surprises and exclusive rewards
                </li>
                <li class="auth-perks__item">
                    <span class="auth-perks__icon">📦</span>
                    Faster checkout and order tracking
                </li>
            </ul>
        </div>
    </div>

    <!-- Right Form Panel -->
    <div class="auth-form-panel">
        <div class="auth-form" style="max-width: 480px;">
            <div class="auth-form-header">
                <h2 class="auth-form-header__title">Create Account</h2>
                <p class="auth-form-header__subtitle">Join Aadeo Vibes to start earning rewards and checking out faster.</p>
            </div>

            <?php if (!empty($flash['error'])): ?>
                <div class="alert alert--error" style="margin-bottom: var(--space-6);">
                    <?= htmlspecialchars($flash['error']) ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($errors['general'])): ?>
                <div class="alert alert--error" style="margin-bottom: var(--space-6);">
                    <?= htmlspecialchars($errors['general']) ?>
                </div>
            <?php endif; ?>

            <form action="/register" method="POST" id="register-form" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

                <div class="auth-form__row">
                    <div class="auth-form__group">
                        <label for="first_name" class="form-label">First Name</label>
                        <input type="text" id="first_name" name="first_name" class="form-input" 
                               value="<?= htmlspecialchars($input['first_name'] ?? '') ?>" 
                               required autocomplete="given-name">
                        <?php if (isset($errors['first_name'])): ?>
                            <div class="form-error"><?= htmlspecialchars($errors['first_name']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="auth-form__group">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input type="text" id="last_name" name="last_name" class="form-input" 
                               value="<?= htmlspecialchars($input['last_name'] ?? '') ?>" 
                               required autocomplete="family-name">
                        <?php if (isset($errors['last_name'])): ?>
                            <div class="form-error"><?= htmlspecialchars($errors['last_name']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="auth-form__group">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="auth-input-wrap">
                        <span class="auth-input-icon">✉️</span>
                        <input type="email" id="email" name="email" class="form-input" 
                               value="<?= htmlspecialchars($input['email'] ?? '') ?>" 
                               required autocomplete="email">
                    </div>
                    <?php if (isset($errors['email'])): ?>
                        <div class="form-error"><?= htmlspecialchars($errors['email']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="auth-form__group">
                    <label for="phone" class="form-label">Phone Number <span class="form-optional">(Optional)</span></label>
                    <div class="auth-input-wrap">
                        <span class="auth-input-icon">📱</span>
                        <input type="tel" id="phone" name="phone" class="form-input" 
                               value="<?= htmlspecialchars($input['phone'] ?? '') ?>" 
                               autocomplete="tel">
                    </div>
                    <?php if (isset($errors['phone'])): ?>
                        <div class="form-error"><?= htmlspecialchars($errors['phone']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="auth-form__group">
                    <label for="password" class="form-label">Password</label>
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
                    <?php if (isset($errors['password'])): ?>
                        <div class="form-error"><?= htmlspecialchars($errors['password']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="auth-form__group">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <div class="auth-input-wrap">
                        <span class="auth-input-icon">🔒</span>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-input" required autocomplete="new-password">
                        <button type="button" class="auth-password-toggle" aria-label="Toggle password visibility">👁️</button>
                    </div>
                    <?php if (isset($errors['confirm_password'])): ?>
                        <div class="form-error"><?= htmlspecialchars($errors['confirm_password']) ?></div>
                    <?php endif; ?>
                </div>

                <p class="form-hint" style="margin-top: var(--space-4);">
                    By creating an account, you agree to our <a href="/terms" style="color:var(--color-cta)">Terms of Service</a> and <a href="/privacy-policy" style="color:var(--color-cta)">Privacy Policy</a>.
                </p>

                <button type="submit" class="btn btn--primary btn--full auth-form__submit">
                    Create Account
                </button>

                <div class="auth-bottom-link">
                    Already have an account? <a href="/login">Sign in</a>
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

