<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Admin;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * Admin SettingsController
 */
class SettingsController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::requireAdmin();
    }

    public function index(): void
    {
        $settings = $this->db->fetchAll("SELECT `key`, `value` FROM settings");
        
        $config = [];
        foreach ($settings as $setting) {
            $config[$setting['key']] = $setting['value'];
        }

        $pageTitle = 'Site Settings';
        $flash = $this->getFlash();

        $this->render('admin/settings/index', compact('pageTitle', 'config', 'flash'));
    }

    public function update(): void
    {
        $this->validateCsrf();

        $allowedKeys = [
            'site_name',
            'contact_email',
            'contact_phone',
            'currency',
            'shipping_flat_rate',
            'free_shipping_threshold'
        ];

        foreach ($_POST as $key => $value) {
            if (in_array($key, $allowedKeys)) {
                // Insert or update setting
                $exists = $this->db->fetchOne("SELECT id FROM settings WHERE `key` = ?", [$key]);
                
                if ($exists) {
                    $this->db->update(
                        "UPDATE settings SET `value` = ?, updated_at = NOW() WHERE `key` = ?",
                        [$value, $key]
                    );
                } else {
                    $this->db->insert(
                        "INSERT INTO settings (`key`, `value`, `type`, `group`) VALUES (?, ?, 'string', 'general')",
                        [$key, $value]
                    );
                }
            }
        }

        $this->flash('success', 'Settings updated successfully.');
        $this->redirect('/admin/settings');
    }
}
