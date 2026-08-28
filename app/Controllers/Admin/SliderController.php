<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Admin;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * SliderController
 * Handles the admin interface for hero sliders.
 */
class SliderController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::requireAdmin();
    }

    public function index(): void
    {
        $sliders = $this->db->fetchAll('SELECT * FROM hero_sliders ORDER BY sort_order ASC');
        $pageTitle = 'Manage Hero Sliders';
        $flash = $this->getFlash();

        $this->render('admin/sliders/index', compact('pageTitle', 'sliders', 'flash'));
    }

    public function create(): void
    {
        $pageTitle = 'Add New Slider';
        $flash = $this->getFlash();

        $this->render('admin/sliders/create', compact('pageTitle', 'flash'));
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $title = trim($_POST['title'] ?? '');
            $subtitle = trim($_POST['subtitle'] ?? '');
            $button_text = trim($_POST['button_text'] ?? '');
            $button_link = trim($_POST['button_link'] ?? '');
            $sort_order = (int)($_POST['sort_order'] ?? 0);
            $is_active = isset($_POST['is_active']) ? 1 : 0;

            $imagePath = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
                if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                    $this->setFlash('error', 'Image upload failed (Error code: ' . $_FILES['image']['error'] . '). File might be too large.');
                    $this->redirect('/admin/sliders/create');
                    return;
                }

                $uploadDir = PUBLIC_PATH . '/assets/img/sliders/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $targetFile = $uploadDir . $fileName;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    $imagePath = '/assets/img/sliders/' . $fileName;
                } else {
                    $this->setFlash('error', 'Failed to save uploaded image. Check directory permissions.');
                    $this->redirect('/admin/sliders/create');
                    return;
                }
            }

            if (!$imagePath) {
                $this->setFlash('error', 'Image is required.');
                $this->redirect('/admin/sliders/create');
            }

            $this->db->query(
                'INSERT INTO hero_sliders (image_path, title, subtitle, button_text, button_link, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)',
                [$imagePath, $title, $subtitle, $button_text, $button_link, $sort_order, $is_active]
            );

            $this->setFlash('success', 'Slider created successfully.');
            $this->redirect('/admin/sliders');
        }
    }

    public function edit(int $id): void
    {
        $slider = $this->db->fetchOne('SELECT * FROM hero_sliders WHERE id = ?', [$id]);
        
        if (!$slider) {
            $this->setFlash('error', 'Slider not found.');
            $this->redirect('/admin/sliders');
        }

        $pageTitle = 'Edit Slider';
        $flash = $this->getFlash();

        $this->render('admin/sliders/edit', compact('pageTitle', 'slider', 'flash'));
    }

    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $slider = $this->db->fetchOne('SELECT * FROM hero_sliders WHERE id = ?', [$id]);
            if (!$slider) {
                $this->setFlash('error', 'Slider not found.');
                $this->redirect('/admin/sliders');
            }

            $title = trim($_POST['title'] ?? '');
            $subtitle = trim($_POST['subtitle'] ?? '');
            $button_text = trim($_POST['button_text'] ?? '');
            $button_link = trim($_POST['button_link'] ?? '');
            $sort_order = (int)($_POST['sort_order'] ?? 0);
            $is_active = isset($_POST['is_active']) ? 1 : 0;

            $imagePath = $slider['image_path'];
            if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
                if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                    $this->setFlash('error', 'Image upload failed (Error code: ' . $_FILES['image']['error'] . '). File might be too large.');
                    $this->redirect('/admin/sliders/edit/' . $id);
                    return;
                }

                $uploadDir = PUBLIC_PATH . '/assets/img/sliders/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $targetFile = $uploadDir . $fileName;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    $imagePath = '/assets/img/sliders/' . $fileName;
                } else {
                    $this->setFlash('error', 'Failed to save uploaded image. Check directory permissions.');
                    $this->redirect('/admin/sliders/edit/' . $id);
                    return;
                }
            }

            $this->db->query(
                'UPDATE hero_sliders SET image_path = ?, title = ?, subtitle = ?, button_text = ?, button_link = ?, sort_order = ?, is_active = ? WHERE id = ?',
                [$imagePath, $title, $subtitle, $button_text, $button_link, $sort_order, $is_active, $id]
            );

            $this->setFlash('success', 'Slider updated successfully.');
            $this->redirect('/admin/sliders');
        }
    }

    public function delete(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $this->db->query('DELETE FROM hero_sliders WHERE id = ?', [$id]);
            
            $this->setFlash('success', 'Slider deleted successfully.');
            $this->redirect('/admin/sliders');
        }
    }
}
