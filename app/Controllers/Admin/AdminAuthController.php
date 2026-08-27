<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Admin;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Services\AuthService;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * AdminAuthController
 * Dedicated login flow for staff/admin.
 */
class AdminAuthController extends BaseController
{
    private AuthService $auth;

    public function __construct()
    {
        parent::__construct();
        $this->auth = new AuthService();
    }

    public function showLogin(): void
    {
        // If already logged in and admin, go to dashboard
        if (!empty($_SESSION['user_id'])) {
            if (in_array($_SESSION['user_role'] ?? '', ['admin', 'staff'])) {
                $this->redirect('/admin');
            } else {
                $this->flash('error', 'You do not have permission to access the admin panel.');
                $this->redirect('/account');
            }
        }

        $pageTitle = 'Admin Login';
        $flash = $this->getFlash();

        $this->render('admin/auth/login', compact('pageTitle', 'flash'));
    }

    public function login(): void
    {
        $this->validateCsrf();

        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (!$email || !$password) {
            $this->flash('error', 'Please enter your email and password.');
            $this->redirect('/admin/login');
        }

        $result = $this->auth->login($email, $password);

        if (!$result['success']) {
            $this->flash('error', $result['error']);
            $this->redirect('/admin/login');
        }

        $user = $result['user'];
        if (!in_array($user['role'], ['admin', 'staff'])) {
            $this->auth->logout(); // Force logout if a regular customer tries to use the admin form
            $this->flash('error', 'You do not have permission to access the admin panel.');
            $this->redirect('/admin/login');
        }

        $this->redirect('/admin');
    }
}
