<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Admin;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * Admin HomepageSettingsController
 */
class HomepageSettingsController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::requireAdmin();
    }

    public function index(): void
    {
        $settings = $this->db->fetchAll("SELECT `key`, `value` FROM settings WHERE `key` LIKE 'home_%'");
        
        $config = [];
        foreach ($settings as $setting) {
            $config[$setting['key']] = $setting['value'];
        }

        $pageTitle = 'Homepage Settings';
        $flash = $this->getFlash();

        $this->render('admin/settings/homepage', compact('pageTitle', 'config', 'flash'));
    }

    public function update(): void
    {
        $this->validateCsrf();

        // We will store everything related to homepage as JSON strings where appropriate or direct strings
        $allowedKeys = [
            'home_featured_collection_title',
            'home_featured_collection_subtitle',
            'home_featured_collection_image',
            'home_featured_collection_link',
            
            'home_current_offers_title',
            'home_current_offers_desc',
            'home_current_offers_image',
            'home_current_offers_btn_text',
            'home_current_offers_btn_link',
            
            'home_why_choose_us', // Will be JSON array of features
            
            'home_mission_text',
            'home_vision_text',
            'home_mission_image',
            
            'home_testimonials' // Will be JSON array of testimonials
        ];

        foreach ($_POST as $key => $value) {
            if (in_array($key, $allowedKeys)) {
                
                // If it's an array (like dynamic inputs for why choose us or testimonials), json encode it
                if (is_array($value)) {
                    // Filter out empty rows
                    $filtered = array_filter($value, function($item) {
                        return is_array($item) ? array_filter($item) : trim($item) !== '';
                    });
                    $value = json_encode(array_values($filtered));
                }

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

        // Handle file uploads if any
        $uploadDirs = [
            'home_featured_collection_image_file' => 'home_featured_collection_image',
            'home_current_offers_image_file' => 'home_current_offers_image',
            'home_mission_image_file' => 'home_mission_image'
        ];

        foreach ($uploadDirs as $fileInput => $settingKey) {
            if (isset($_FILES[$fileInput]) && $_FILES[$fileInput]['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../../../../public/uploads/settings/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                $fileName = time() . '_' . basename($_FILES[$fileInput]['name']);
                $targetPath = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES[$fileInput]['tmp_name'], $targetPath)) {
                    $value = '/uploads/settings/' . $fileName;
                    
                    $exists = $this->db->fetchOne("SELECT id FROM settings WHERE `key` = ?", [$settingKey]);
                    
                    if ($exists) {
                        $this->db->execute(
                            "UPDATE settings SET `value` = ?, updated_at = NOW() WHERE `key` = ?",
                            [$value, $settingKey]
                        );
                    } else {
                        $this->db->insert(
                            "INSERT INTO settings (`key`, `value`, `type`, `group`) VALUES (?, ?, 'string', 'general')",
                            [$settingKey, $value]
                        );
                    }
                }
            }
        }

        $this->flash('success', 'Homepage Settings updated successfully.');
        $this->redirect('/admin/homepage-settings');
    }
}
