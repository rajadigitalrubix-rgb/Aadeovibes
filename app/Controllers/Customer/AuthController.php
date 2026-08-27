<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Customer;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Services\AuthService;

/**
 * AuthController
 * Handles: login, register, logout, forgot password, reset password
 */
class AuthController extends BaseController
{
    private AuthService $auth;

    public function __construct()
    {
        parent::__construct();
        $this->auth = new AuthService();
    }

    // ──────────────────────────────────────────
    // Login
    // ──────────────────────────────────────────

    public function showLogin(): void
    {
        if ($this->isLoggedIn()) {
            $this->redirect('/account');
        }

        $pageTitle       = 'Sign In — Aadeo Vibes';
        $pageDescription = 'Sign in to your Aadeo Vibes account to manage orders, wishlist, and more.';
        $redirect        = $_GET['redirect'] ?? '/account';
        $flash           = $this->getFlash();

        $this->render('customer/auth/login', compact('pageTitle', 'pageDescription', 'redirect', 'flash'));
    }

    public function login(): void
    {
        $this->validateCsrf();

        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');
        $redirect = $_POST['redirect']      ?? '/account';

        // Basic validation
        if (!$email || !$password) {
            $this->flash('error', 'Please enter your email and password.');
            $this->redirect('/login?redirect=' . urlencode($redirect));
        }

        $result = $this->auth->login($email, $password);

        if (!$result['success']) {
            $this->flash('error', $result['error']);
            $this->redirect('/login?redirect=' . urlencode($redirect));
        }

        // Redirect admins to admin panel
        $user = $result['user'];
        if (in_array($user['role'], ['admin', 'staff'])) {
            $this->redirect('/admin');
        }

        // Safe redirect — only allow same-site redirects
        $redirect = $this->sanitizeRedirect($redirect);
        $this->redirect($redirect);
    }

    // ──────────────────────────────────────────
    // Register
    // ──────────────────────────────────────────

    public function showRegister(): void
    {
        if ($this->isLoggedIn()) {
            $this->redirect('/account');
        }

        $pageTitle       = 'Create Account — Aadeo Vibes';
        $pageDescription = 'Join Aadeo Vibes and enjoy exclusive member benefits, early access to new arrivals, and special offers.';
        $flash           = $this->getFlash();

        $this->render('customer/auth/register', compact('pageTitle', 'pageDescription', 'flash'));
    }

    public function register(): void
    {
        $this->validateCsrf();

        $data = [
            'first_name'      => $_POST['first_name']       ?? '',
            'last_name'       => $_POST['last_name']        ?? '',
            'email'           => $_POST['email']            ?? '',
            'phone'           => $_POST['phone']            ?? '',
            'password'        => $_POST['password']         ?? '',
            'confirm_password'=> $_POST['confirm_password'] ?? '',
        ];

        $result = $this->auth->register($data);

        if (!$result['success']) {
            // Store errors and old input in session
            $_SESSION['form_errors'] = $result['errors'];
            $_SESSION['form_input']  = array_diff_key($data, ['password' => '', 'confirm_password' => '']);
            $this->redirect('/register');
        }

        $this->flash('success', 'Welcome to Aadeo Vibes! Your account has been created.');
        $this->redirect('/account');
    }

    // ──────────────────────────────────────────
    // Logout
    // ──────────────────────────────────────────

    public function logout(): void
    {
        $this->validateCsrf();
        $this->auth->logout();
        $this->redirect('/login');
    }

    // ──────────────────────────────────────────
    // Forgot Password
    // ──────────────────────────────────────────

    public function showForgotPassword(): void
    {
        $pageTitle = 'Forgot Password — Aadeo Vibes';
        $flash     = $this->getFlash();
        $this->render('customer/auth/forgot-password', compact('pageTitle', 'flash'));
    }

    public function sendResetLink(): void
    {
        $this->validateCsrf();

        $email = trim($_POST['email'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->flash('error', 'Please enter a valid email address.');
            $this->redirect('/forgot-password');
        }

        // Always show success (don't reveal if email exists)
        $token = $this->auth->createPasswordResetToken($email);

        if ($token) {
            $resetUrl = (getenv('APP_URL') ?: 'https://aadeo.digitalrubix.site') . '/reset-password/' . $token;
            $this->sendResetEmail($email, $resetUrl);
        }

        $this->flash('success', 'If an account exists with that email, you will receive a reset link shortly.');
        $this->redirect('/forgot-password');
    }

    // ──────────────────────────────────────────
    // Reset Password
    // ──────────────────────────────────────────

    public function showResetPassword(string $token): void
    {
        $reset = $this->auth->validateResetToken($token);

        if (!$reset) {
            $this->flash('error', 'This reset link is invalid or has expired. Please request a new one.');
            $this->redirect('/forgot-password');
        }

        $pageTitle = 'Reset Password — Aadeo Vibes';
        $flash     = $this->getFlash();
        $this->render('customer/auth/reset-password', compact('pageTitle', 'token', 'flash'));
    }

    public function resetPassword(string $token): void
    {
        $this->validateCsrf();

        $result = $this->auth->resetPassword(
            $token,
            $_POST['password']         ?? '',
            $_POST['confirm_password'] ?? ''
        );

        if (!$result['success']) {
            $this->flash('error', $result['error']);
            $this->redirect('/reset-password/' . $token);
        }

        $this->flash('success', 'Your password has been reset. Please sign in with your new password.');
        $this->redirect('/login');
    }

    // ──────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────

    private function sanitizeRedirect(string $redirect): string
    {
        // Only allow relative paths (same domain)
        if (str_starts_with($redirect, '/') && !str_starts_with($redirect, '//')) {
            return $redirect;
        }
        return '/account';
    }

    private function sendResetEmail(string $email, string $resetUrl): void
    {
        // TODO: Integrate proper mailer (PHPMailer/SMTP) in Phase 9
        // For now, log to file as a fallback
        $logLine = date('[Y-m-d H:i:s]') . " Password reset for $email: $resetUrl\n";
        @file_put_contents(STORAGE_PATH . '/logs/password_resets.log', $logLine, FILE_APPEND);

        // Basic PHP mail() as temporary fallback
        $subject = 'Reset your Aadeo Vibes password';
        $body    = "Hello,\n\nClick the link below to reset your password. This link expires in 1 hour.\n\n$resetUrl\n\nIf you did not request this, ignore this email.\n\nAadeo Vibes Team";
        $headers = "From: noreply@aadeo.digitalrubix.site\r\nX-Mailer: PHP/" . PHP_VERSION;

        @mail($email, $subject, $body, $headers);
    }
}
