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
            'contact_address',
            'contact_city',
            'contact_state',
            'currency',
            'shipping_flat_rate',
            'free_shipping_threshold',
            'social_instagram',
            'social_facebook',
            'social_pinterest',
            'social_youtube',
            'social_twitter',
            'social_whatsapp',
            'social_linkedin',
            'announcement_text',
            'home_current_offers_title',
            'home_current_offers_desc',
            'footer_tagline',
            'business_hours',
            'seo_meta_title',
            'seo_meta_description',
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

        // Allowed image extensions
        $allowedImageExts = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp', 'avif', 'ico', 'bmp'];

        // Helper: handle image upload
        $handleUpload = function(string $fileKey, string $settingKey, string $prefix) use ($allowedImageExts): void {
            if (isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] === UPLOAD_ERR_OK) {
                $tmpName = $_FILES[$fileKey]['tmp_name'];
                $name    = basename($_FILES[$fileKey]['name']);
                $ext     = strtolower(pathinfo($name, PATHINFO_EXTENSION));

                if (in_array($ext, $allowedImageExts)) {
                    $uploadDir = PUBLIC_PATH . '/assets/uploads/settings/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }
                    $filename = uniqid($prefix . '_') . '.' . $ext;
                    if (move_uploaded_file($tmpName, $uploadDir . $filename)) {
                        $url    = '/assets/uploads/settings/' . $filename;
                        $exists = $this->db->fetchOne("SELECT id FROM settings WHERE `key` = ?", [$settingKey]);
                        if ($exists) {
                            $this->db->execute("UPDATE settings SET `value` = ?, updated_at = NOW() WHERE `key` = ?", [$url, $settingKey]);
                        } else {
                            $this->db->insert("INSERT INTO settings (`key`, `value`, `type`, `group`) VALUES (?, ?, 'string', 'general')", [$settingKey, $url]);
                        }
                    }
                }
            }
        };

        $handleUpload('site_logo',            'site_logo',            'logo');
        $handleUpload('site_favicon',         'site_favicon',         'favicon');
        $handleUpload('footer_payment_icons', 'footer_payment_icons', 'pay');

        $this->flash('success', 'Settings updated successfully.');
        $this->redirect('/admin/settings');
    }
}
