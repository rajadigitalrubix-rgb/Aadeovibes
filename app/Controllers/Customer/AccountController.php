<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Customer;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * AccountController
 * Handles the customer dashboard and profile management.
 */
class AccountController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::requireLogin();
    }

    public function index(): void
    {
        $userId = $_SESSION['user_id'];
        
        $user = $this->db->fetchOne("SELECT first_name, last_name, email, phone FROM users WHERE id = ?", [$userId]);
        
        // Fetch recent orders
        $orders = $this->db->fetchAll(
            "SELECT id, order_number, total_amount, status, created_at 
             FROM orders 
             WHERE user_id = ? 
             ORDER BY created_at DESC 
             LIMIT 5",
            [$userId]
        );

        $pageTitle = 'My Account';
        $flash = $this->getFlash();

        $this->render('customer/account/index', compact('pageTitle', 'user', 'orders', 'flash'));
    }

    public function profile(): void
    {
        $userId = $_SESSION['user_id'];
        $user = $this->db->fetchOne("SELECT first_name, last_name, email, phone FROM users WHERE id = ?", [$userId]);
        
        $pageTitle = 'Edit Profile';
        $flash = $this->getFlash();

        $this->render('customer/account/profile', compact('pageTitle', 'user', 'flash'));
    }

    public function updateProfile(): void
    {
        $this->validateCsrf();
        $userId = $_SESSION['user_id'];

        $firstName = trim($_POST['first_name'] ?? '');
        $lastName = trim($_POST['last_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

        if (empty($firstName) || empty($lastName)) {
            $this->flash('error', 'First name and last name are required.');
            $this->redirect('/account/profile');
        }

        try {
            $this->db->execute(
                "UPDATE users SET first_name = ?, last_name = ?, phone = ?, updated_at = NOW() WHERE id = ?",
                [$firstName, $lastName, $phone, $userId]
            );
            
            // Update session data
            $_SESSION['user_name'] = $firstName . ' ' . $lastName;
            
            $this->flash('success', 'Profile updated successfully.');
            $this->redirect('/account');
        } catch (\Exception $e) {
            $this->flash('error', 'Error updating profile.');
            $this->redirect('/account/profile');
        }
    }
}
