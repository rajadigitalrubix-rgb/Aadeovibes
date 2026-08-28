<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Admin;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * TestimonialController
 * Handles the admin interface for customer testimonials.
 */
class TestimonialController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::requireAdmin();
    }

    public function index(): void
    {
        $testimonials = $this->db->fetchAll('SELECT * FROM testimonials ORDER BY sort_order ASC, created_at DESC');
        $pageTitle = 'Manage Testimonials';
        $flash = $this->getFlash();

        $this->render('admin/testimonials/index', compact('pageTitle', 'testimonials', 'flash'));
    }

    public function create(): void
    {
        $pageTitle = 'Add New Testimonial';
        $flash = $this->getFlash();

        $this->render('admin/testimonials/form', compact('pageTitle', 'flash'));
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $name = trim($_POST['name'] ?? '');
            $rating = (float)($_POST['rating'] ?? 5.0);
            $review_text = trim($_POST['review_text'] ?? '');
            $sort_order = (int)($_POST['sort_order'] ?? 0);
            $is_active = isset($_POST['is_active']) ? 1 : 0;

            if (empty($name) || empty($review_text)) {
                $this->setFlash('error', 'Name and review text are required.');
                $this->redirect('/admin/testimonials/create');
                return;
            }

            $imagePath = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = PUBLIC_PATH . '/assets/img/testimonials/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $targetFile = $uploadDir . $fileName;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    $imagePath = '/assets/img/testimonials/' . $fileName;
                }
            }

            $this->db->execute(
                'INSERT INTO testimonials (name, image_url, rating, review_text, is_active, sort_order) VALUES (?, ?, ?, ?, ?, ?)',
                [$name, $imagePath, $rating, $review_text, $is_active, $sort_order]
            );

            $this->setFlash('success', 'Testimonial created successfully.');
            $this->redirect('/admin/testimonials');
        }
    }

    public function edit(int $id): void
    {
        $testimonial = $this->db->fetchOne('SELECT * FROM testimonials WHERE id = ?', [$id]);
        
        if (!$testimonial) {
            $this->setFlash('error', 'Testimonial not found.');
            $this->redirect('/admin/testimonials');
        }

        $pageTitle = 'Edit Testimonial';
        $flash = $this->getFlash();

        $this->render('admin/testimonials/form', compact('pageTitle', 'testimonial', 'flash'));
    }

    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $testimonial = $this->db->fetchOne('SELECT * FROM testimonials WHERE id = ?', [$id]);
            if (!$testimonial) {
                $this->setFlash('error', 'Testimonial not found.');
                $this->redirect('/admin/testimonials');
            }

            $name = trim($_POST['name'] ?? '');
            $rating = (float)($_POST['rating'] ?? 5.0);
            $review_text = trim($_POST['review_text'] ?? '');
            $sort_order = (int)($_POST['sort_order'] ?? 0);
            $is_active = isset($_POST['is_active']) ? 1 : 0;

            if (empty($name) || empty($review_text)) {
                $this->setFlash('error', 'Name and review text are required.');
                $this->redirect("/admin/testimonials/edit/$id");
                return;
            }

            $imagePath = $testimonial['image_url'];
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = PUBLIC_PATH . '/assets/img/testimonials/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $targetFile = $uploadDir . $fileName;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    $imagePath = '/assets/img/testimonials/' . $fileName;
                }
            }

            $this->db->execute(
                'UPDATE testimonials SET name = ?, image_url = ?, rating = ?, review_text = ?, is_active = ?, sort_order = ? WHERE id = ?',
                [$name, $imagePath, $rating, $review_text, $is_active, $sort_order, $id]
            );

            $this->setFlash('success', 'Testimonial updated successfully.');
            $this->redirect('/admin/testimonials');
        }
    }

    public function delete(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $this->db->execute('DELETE FROM testimonials WHERE id = ?', [$id]);
            
            $this->setFlash('success', 'Testimonial deleted successfully.');
            $this->redirect('/admin/testimonials');
        }
    }
}
