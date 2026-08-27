<?php
declare(strict_types=1);

namespace AadeoVibes\App\Services;

use AadeoVibes\App\Repositories\UserRepository;
use AadeoVibes\App\Core\Database;

/**
 * AuthService
 * Business logic for authentication, registration, password management.
 */
class AuthService
{
    private UserRepository $users;

    public function __construct()
    {
        $this->users = new UserRepository();
    }

    // ──────────────────────────────────────────
    // Login
    // ──────────────────────────────────────────

    /**
     * Attempt to log a user in.
     *
     * @param string $email
     * @param string $password
     * @return array{success: bool, user?: array, error?: string}
     */
    public function login(string $email, string $password): array
    {
        $email = strtolower(trim($email));

        if (!$this->checkRateLimit($email)) {
            return [
                'success' => false,
                'error'   => 'Too many failed attempts. Please wait 15 minutes before trying again.',
            ];
        }

        $user = $this->users->findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $this->recordFailedAttempt($email);
            return [
                'success' => false,
                'error'   => 'Incorrect email or password.',
            ];
        }

        if ($user['status'] === 'banned') {
            return [
                'success' => false,
                'error'   => 'Your account has been suspended. Please contact support.',
            ];
        }

        if ($user['status'] !== 'active') {
            return [
                'success' => false,
                'error'   => 'Your account is not active.',
            ];
        }

        $this->clearFailedAttempts($email);

        // Regenerate session ID on login (prevent session fixation)
        session_regenerate_id(true);

        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_name'] = $user['first_name'];
        $_SESSION['logged_in_at'] = time();

        // Rehash if needed
        if (password_needs_rehash($user['password_hash'], PASSWORD_BCRYPT, ['cost' => 12])) {
            $this->users->updatePassword($user['id'], $this->hashPassword($password));
        }

        return ['success' => true, 'user' => $user];
    }

    // ──────────────────────────────────────────
    // Register
    // ──────────────────────────────────────────

    /**
     * Register a new customer.
     *
     * @param array $data [email, password, first_name, last_name, phone?]
     * @return array{success: bool, user_id?: int, errors?: array}
     */
    public function register(array $data): array
    {
        $errors = $this->validateRegistration($data);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        // Check for duplicate
        if ($this->users->findByEmail($data['email'])) {
            return [
                'success' => false,
                'errors'  => ['email' => 'An account with this email already exists.'],
            ];
        }

        $userId = $this->users->create([
            'email'         => $data['email'],
            'password_hash' => $this->hashPassword($data['password']),
            'first_name'    => $data['first_name'],
            'last_name'     => $data['last_name'],
            'phone'         => $data['phone'] ?? null,
            'role'          => 'customer',
            'status'        => 'active',
        ]);

        if (!$userId) {
            return ['success' => false, 'errors' => ['general' => 'Could not create account. Please try again.']];
        }

        // Auto-login
        session_regenerate_id(true);
        $_SESSION['user_id']   = $userId;
        $_SESSION['user_role'] = 'customer';
        $_SESSION['user_name'] = $data['first_name'];
        $_SESSION['logged_in_at'] = time();

        // Create wishlist for new user
        Database::getInstance()->execute(
            'INSERT INTO wishlists (user_id, created_at) VALUES (?, NOW())',
            [$userId]
        );

        return ['success' => true, 'user_id' => $userId];
    }

    // ──────────────────────────────────────────
    // Logout
    // ──────────────────────────────────────────

    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }

    // ──────────────────────────────────────────
    // Password Reset
    // ──────────────────────────────────────────

    /**
     * Create a password reset token and "send" the reset link.
     * Returns the token (caller is responsible for sending the email).
     */
    public function createPasswordResetToken(string $email): ?string
    {
        $user = $this->users->findByEmail($email);
        if (!$user) {
            // Return null without revealing whether email exists
            return null;
        }

        $token = bin2hex(random_bytes(32));
        $this->users->createPasswordResetToken($email, $token);

        return $token;
    }

    /**
     * Validate a password reset token.
     */
    public function validateResetToken(string $token): ?array
    {
        return $this->users->findPasswordReset($token);
    }

    /**
     * Complete a password reset.
     *
     * @return array{success: bool, error?: string}
     */
    public function resetPassword(string $token, string $newPassword, string $confirmPassword): array
    {
        if ($newPassword !== $confirmPassword) {
            return ['success' => false, 'error' => 'Passwords do not match.'];
        }

        $errors = $this->validatePassword($newPassword);
        if (!empty($errors)) {
            return ['success' => false, 'error' => implode(' ', $errors)];
        }

        $reset = $this->users->findPasswordReset($token);
        if (!$reset) {
            return ['success' => false, 'error' => 'This reset link is invalid or has expired.'];
        }

        $user = $this->users->findByEmail($reset['email']);
        if (!$user) {
            return ['success' => false, 'error' => 'Account not found.'];
        }

        $this->users->updatePassword($user['id'], $this->hashPassword($newPassword));
        $this->users->deletePasswordReset($token);

        return ['success' => true];
    }

    // ──────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────

    public function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    private function validateRegistration(array $data): array
    {
        $errors = [];

        if (empty($data['first_name']) || strlen(trim($data['first_name'])) < 2) {
            $errors['first_name'] = 'First name must be at least 2 characters.';
        }
        if (empty($data['last_name']) || strlen(trim($data['last_name'])) < 2) {
            $errors['last_name'] = 'Last name must be at least 2 characters.';
        }
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }
        if (!empty($data['phone']) && !preg_match('/^[+\d\s\-()]{7,15}$/', $data['phone'])) {
            $errors['phone'] = 'Please enter a valid phone number.';
        }

        $pwErrors = $this->validatePassword($data['password'] ?? '');
        if (!empty($pwErrors)) {
            $errors['password'] = implode(' ', $pwErrors);
        }

        if (($data['password'] ?? '') !== ($data['confirm_password'] ?? '')) {
            $errors['confirm_password'] = 'Passwords do not match.';
        }

        return $errors;
    }

    private function validatePassword(string $password): array
    {
        $errors = [];
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Must contain at least one uppercase letter.';
        }
        if (!preg_match('/\d/', $password)) {
            $errors[] = 'Must contain at least one number.';
        }
        return $errors;
    }

    // ──────────────────────────────────────────
    // Rate Limiting (session-based)
    // ──────────────────────────────────────────

    private function checkRateLimit(string $email): bool
    {
        $key     = 'login_attempts_' . md5($email);
        $window  = (int)(getenv('RATE_LIMIT_LOGIN_WINDOW')   ?: 900);  // 15 min
        $maxAttempts = (int)(getenv('RATE_LIMIT_LOGIN_ATTEMPTS') ?: 5);

        $attempts = $_SESSION[$key] ?? ['count' => 0, 'first_at' => time()];

        // Reset if window expired
        if ((time() - $attempts['first_at']) > $window) {
            $_SESSION[$key] = ['count' => 0, 'first_at' => time()];
            return true;
        }

        return $attempts['count'] < $maxAttempts;
    }

    private function recordFailedAttempt(string $email): void
    {
        $key = 'login_attempts_' . md5($email);
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = ['count' => 0, 'first_at' => time()];
        }
        $_SESSION[$key]['count']++;
    }

    private function clearFailedAttempts(string $email): void
    {
        $key = 'login_attempts_' . md5($email);
        unset($_SESSION[$key]);
    }
}
