<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Admin;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * Admin CouponController
 */
class CouponController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::requireAdmin();
    }

    public function index(): void
    {
        $coupons = $this->db->fetchAll("SELECT * FROM coupons ORDER BY created_at DESC");

        $pageTitle = 'Manage Coupons';
        $flash = $this->getFlash();

        $this->render('admin/coupons/index', compact('pageTitle', 'coupons', 'flash'));
    }

    public function create(): void
    {
        $pageTitle = 'Create Coupon';
        $this->render('admin/coupons/form', compact('pageTitle'));
    }

    public function store(): void
    {
        $this->validateCsrf();
        
        $code = strtoupper(trim($_POST['code'] ?? ''));
        $type = $_POST['type'] ?? 'fixed';
        $value = (float)($_POST['value'] ?? 0);
        $min_amount = (float)($_POST['min_amount'] ?? 0);
        $starts_at = $_POST['starts_at'] ?? null;
        $expires_at = $_POST['expires_at'] ?? null;
        $usage_limit = (int)($_POST['usage_limit'] ?? 0);
        
        if (empty($code) || $value <= 0) {
            $this->flash('error', 'Code and value are required.');
            $this->redirect('/admin/coupons/create');
        }

        try {
            $this->db->insert(
                "INSERT INTO coupons (code, type, value, min_amount, starts_at, expires_at, usage_limit, is_active) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, 1)",
                [$code, $type, $value, $min_amount, $starts_at ?: null, $expires_at ?: null, $usage_limit]
            );

            $this->flash('success', 'Coupon created successfully.');
            $this->redirect('/admin/coupons');
        } catch (\Exception $e) {
            $this->flash('error', 'Error creating coupon. Code might already exist.');
            $this->redirect('/admin/coupons/create');
        }
    }

    public function delete(string $id): void
    {
        $this->validateCsrf();
        
        $this->db->execute("DELETE FROM coupons WHERE id = ?", [$id]);
        
        $this->flash('success', 'Coupon deleted successfully.');
        $this->redirect('/admin/coupons');
    }
}
