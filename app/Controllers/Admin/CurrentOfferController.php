<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Admin;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * Admin CurrentOfferController
 * Manages the 4-box "Current Offers" section on the homepage.
 */
class CurrentOfferController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::requireAdmin();
    }

    public function index(): void
    {
        $offers = $this->db->fetchAll(
            "SELECT o.*, c.name AS category_name, p.name AS product_name
             FROM current_offers o
             LEFT JOIN categories c ON c.id = o.category_id
             LEFT JOIN products p ON p.id = o.product_id
             ORDER BY o.sort_order ASC, o.created_at DESC"
        );

        $pageTitle = 'Current Offers';
        $flash = $this->getFlash();
        $this->render('admin/current-offers/index', compact('pageTitle', 'offers', 'flash'));
    }

    public function create(): void
    {
        $categories = $this->db->fetchAll("SELECT id, name FROM categories ORDER BY name");
        $products   = $this->db->fetchAll(
            "SELECT p.id, p.name, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published'
             ORDER BY c.name, p.name"
        );

        $assignedIds = [];
        $pageTitle = 'Add Current Offer';
        $flash = $this->getFlash();
        $this->render('admin/current-offers/create', compact('pageTitle', 'categories', 'products', 'flash'));
    }

    public function store(): void
    {
        $this->validateCsrf();

        $title        = trim($_POST['title'] ?? '');
        $categoryId   = ($_POST['category_id'] ?? '') ?: null;
        $productId    = ($_POST['product_id'] ?? '') ?: null;
        $discountText = trim($_POST['discount_text'] ?? 'Up to 40% OFF');
        $link         = trim($_POST['link'] ?? '');
        $sortOrder    = (int)($_POST['sort_order'] ?? 0);
        $isActive     = isset($_POST['is_active']) ? 1 : 0;
        $productIds   = array_map('intval', $_POST['product_ids'] ?? []);

        if (!$title) {
            $this->flash('error', 'Title is required.');
            $this->redirect('/admin/current-offers/create');
        }

        // Handle image upload
        $imagePath = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = PUBLIC_PATH . '/assets/img/offers/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $fileName = time() . '_' . basename($_FILES['image']['name']);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName)) {
                $imagePath = '/assets/img/offers/' . $fileName;
            }
        }

        $this->db->insert(
            "INSERT INTO current_offers (title, category_id, product_id, discount_text, image, link, sort_order, is_active)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            [$title, $categoryId, $productId, $discountText, $imagePath, $link, $sortOrder, $isActive]
        );
        $offerId = (int)$this->db->getPdo()->lastInsertId();

        foreach ($productIds as $pid) {
            if ($pid > 0) {
                $this->db->insert(
                    "INSERT IGNORE INTO current_offer_products (offer_id, product_id) VALUES (?, ?)",
                    [$offerId, $pid]
                );
            }
        }

        $this->flash('success', 'Offer created successfully.');
        $this->redirect('/admin/current-offers');
    }

    public function edit(int $id): void
    {
        $offer = $this->db->fetchOne("SELECT * FROM current_offers WHERE id = ?", [$id]);
        if (!$offer) {
            $this->flash('error', 'Offer not found.');
            $this->redirect('/admin/current-offers');
        }

        $categories = $this->db->fetchAll("SELECT id, name FROM categories ORDER BY name");
        $products   = $this->db->fetchAll(
            "SELECT p.id, p.name, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published'
             ORDER BY c.name, p.name"
        );

        $assigned = $this->db->fetchAll("SELECT product_id FROM current_offer_products WHERE offer_id = ?", [$id]);
        $assignedIds = array_column($assigned, 'product_id');

        $pageTitle = 'Edit Offer';
        $flash = $this->getFlash();
        $this->render('admin/current-offers/edit', compact('pageTitle', 'offer', 'categories', 'products', 'assignedIds', 'flash'));
    }

    public function update(int $id): void
    {
        $this->validateCsrf();

        $offer = $this->db->fetchOne("SELECT * FROM current_offers WHERE id = ?", [$id]);
        if (!$offer) {
            $this->flash('error', 'Offer not found.');
            $this->redirect('/admin/current-offers');
        }

        $title        = trim($_POST['title'] ?? '');
        $categoryId   = ($_POST['category_id'] ?? '') ?: null;
        $productId    = ($_POST['product_id'] ?? '') ?: null;
        $discountText = trim($_POST['discount_text'] ?? '');
        $link         = trim($_POST['link'] ?? '');
        $sortOrder    = (int)($_POST['sort_order'] ?? 0);
        $isActive     = isset($_POST['is_active']) ? 1 : 0;
        $productIds   = array_map('intval', $_POST['product_ids'] ?? []);

        $imagePath = $offer['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = PUBLIC_PATH . '/assets/img/offers/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $fileName = time() . '_' . basename($_FILES['image']['name']);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName)) {
                $imagePath = '/assets/img/offers/' . $fileName;
            }
        }

        $this->db->execute(
            "UPDATE current_offers SET title=?, category_id=?, product_id=?, discount_text=?, image=?, link=?, sort_order=?, is_active=?, updated_at=NOW() WHERE id=?",
            [$title, $categoryId, $productId, $discountText, $imagePath, $link, $sortOrder, $isActive, $id]
        );

        $this->db->execute("DELETE FROM current_offer_products WHERE offer_id = ?", [$id]);
        foreach ($productIds as $pid) {
            if ($pid > 0) {
                $this->db->insert(
                    "INSERT IGNORE INTO current_offer_products (offer_id, product_id) VALUES (?, ?)",
                    [$id, $pid]
                );
            }
        }

        $this->flash('success', 'Offer updated successfully.');
        $this->redirect('/admin/current-offers');
    }

    public function delete(int $id): void
    {
        $this->validateCsrf();
        $this->db->query("DELETE FROM current_offers WHERE id = ?", [$id]);
        $this->flash('success', 'Offer deleted.');
        $this->redirect('/admin/current-offers');
    }
}
