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
            'free_shipping_threshold',
            'social_instagram',
            'social_facebook',
            'social_pinterest',
            'social_youtube',
            'social_whatsapp' // Just mapping it in case we need
        ];

        foreach ($_POST as $key => $value) {
            if (in_array($key, $allowedKeys)) {
                $exists = $this->db->fetchOne("SELECT id FROM settings WHERE `key` = ?", [$key]);
                if ($exists) {
                    $this->db->execute(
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

        // Handle file upload for footer_payment_icons
        if (isset($_FILES['footer_payment_icons']) && $_FILES['footer_payment_icons']['error'] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['footer_payment_icons']['tmp_name'];
            $name = basename($_FILES['footer_payment_icons']['name']);
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'])) {
                $uploadDir = PUBLIC_PATH . '/assets/uploads/settings/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $filename = uniqid('pay_') . '.' . $ext;
                if (move_uploaded_file($tmpName, $uploadDir . $filename)) {
                    $url = '/assets/uploads/settings/' . $filename;
                    
                    $exists = $this->db->fetchOne("SELECT id FROM settings WHERE `key` = ?", ['footer_payment_icons']);
                    if ($exists) {
                        $this->db->execute("UPDATE settings SET `value` = ?, updated_at = NOW() WHERE `key` = ?", [$url, 'footer_payment_icons']);
                    } else {
                        $this->db->insert("INSERT INTO settings (`key`, `value`, `type`, `group`) VALUES (?, ?, 'string', 'general')", ['footer_payment_icons', $url]);
                    }
                }
            }
        }

        $this->flash('success', 'Settings updated successfully.');
        $this->redirect('/admin/settings');
    }
}
