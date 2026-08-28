<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Admin;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * Admin StaffController
 */
class StaffController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::requireAdmin();
    }

    public function index(): void
    {
        $staff = $this->db->fetchAll("
            SELECT id, first_name, last_name, email, role, created_at 
            FROM users 
            WHERE role IN ('admin', 'manager') 
            ORDER BY created_at DESC
        ");

        $pageTitle = 'Staff & Roles';
        $flash = $this->getFlash();

        $this->render('admin/staff/index', compact('pageTitle', 'staff', 'flash'));
    }

    public function create(): void
    {
        $pageTitle = 'Add Staff Member';
        $this->render('admin/staff/form', compact('pageTitle'));
    }

    public function store(): void
    {
        $this->validateCsrf();

        $firstName = trim($_POST['first_name'] ?? '');
        $lastName = trim($_POST['last_name'] ?? '');
        $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'manager';

        if (!$email || empty($firstName) || empty($password)) {
            $this->flash('error', 'Please fill all required fields correctly.');
            $this->redirect('/admin/staff/create');
        }

        $exists = $this->db->fetchOne("SELECT id FROM users WHERE email = ?", [$email]);
        if ($exists) {
            $this->flash('error', 'Email is already in use.');
            $this->redirect('/admin/staff/create');
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $this->db->insert(
            "INSERT INTO users (first_name, last_name, email, password, role) VALUES (?, ?, ?, ?, ?)",
            [$firstName, $lastName, $email, $hashedPassword, $role]
        );

        $this->flash('success', 'Staff member added successfully.');
        $this->redirect('/admin/staff');
    }

    public function delete(string $id): void
    {
        $this->validateCsrf();
        
        // Prevent deleting oneself
        if ((int)$id === (int)($_SESSION['user_id'] ?? 0)) {
            $this->flash('error', 'You cannot delete your own account.');
        } else {
            $this->db->execute("DELETE FROM users WHERE id = ? AND role IN ('admin', 'manager')", [$id]);
            $this->flash('success', 'Staff member deleted.');
        }
        
        $this->redirect('/admin/staff');
    }
}
