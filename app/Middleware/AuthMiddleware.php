<?php
declare(strict_types=1);

namespace AadeoVibes\App\Middleware;

/**
 * AuthMiddleware
 * Middleware for authentication and role-based access control.
 */
class AuthMiddleware
{
    /**
     * Require a logged-in user.
     * Optionally redirect to a specific page if not logged in.
     */
    public static function requireLogin(string $redirectUrl = '/login'): void
    {
        if (empty($_SESSION['user_id'])) {
            $currentUrl = urlencode($_SERVER['REQUEST_URI'] ?? '/');
            header('Location: ' . $redirectUrl . '?redirect=' . $currentUrl);
            exit;
        }
    }

    /**
     * Require the user to have the 'admin' or 'staff' role.
     */
    public static function requireAdmin(): void
    {
        self::requireLogin('/admin/login');

        $role = $_SESSION['user_role'] ?? 'customer';
        
        if (!in_array($role, ['admin', 'staff'])) {
            header('HTTP/1.1 403 Forbidden');
            echo '<h1>403 Forbidden</h1><p>You do not have permission to access this area.</p>';
            exit;
        }
    }

    /**
     * Require a guest (NOT logged in).
     * Used for login/register pages.
     */
    public static function requireGuest(string $redirectUrl = '/account'): void
    {
        if (!empty($_SESSION['user_id'])) {
            header('Location: ' . $redirectUrl);
            exit;
        }
    }
}
