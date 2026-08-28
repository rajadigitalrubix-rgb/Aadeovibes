<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Customer;

use AadeoVibes\App\Core\BaseController;

/**
 * HomeController
 * Renders the homepage.
 */
class HomeController extends BaseController
{
    public function index(): void
    {
        // Fetch featured products
        $featured = $this->db->fetchAll(
            'SELECT p.id, p.name, p.slug, p.base_price, p.sale_price, p.badge,
                    p.average_rating, p.review_count, p.is_new_arrival, p.is_best_seller,
                    b.name AS brand_name,
                    (SELECT url FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) AS image
             FROM products p
             LEFT JOIN brands b ON b.id = p.brand_id
             WHERE p.status = ? AND p.is_featured = 1
             ORDER BY p.sort_order, p.created_at DESC
             LIMIT 8',
            ['published']
        );

        // Fetch new arrivals
        $newArrivals = $this->db->fetchAll(
            'SELECT p.id, p.name, p.slug, p.base_price, p.sale_price, p.badge,
                    p.average_rating, p.review_count,
                    b.name AS brand_name,
                    (SELECT url FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) AS image
             FROM products p
             LEFT JOIN brands b ON b.id = p.brand_id
             WHERE p.status = ? AND p.is_new_arrival = 1
             ORDER BY p.created_at DESC
             LIMIT 8',
            ['published']
        );

        // Fetch best sellers
        $bestSellers = $this->db->fetchAll(
            'SELECT p.id, p.name, p.slug, p.base_price, p.sale_price, p.badge,
                    p.average_rating, p.review_count,
                    b.name AS brand_name,
                    (SELECT url FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) AS image
             FROM products p
             LEFT JOIN brands b ON b.id = p.brand_id
             WHERE p.status = ? AND p.is_best_seller = 1
             ORDER BY p.total_sold DESC
             LIMIT 8',
            ['published']
        );

        // Fetch top-level categories
        $categories = $this->db->fetchAll(
            'SELECT id, name, slug, image, description
             FROM categories
             WHERE parent_id IS NULL AND is_active = 1
             ORDER BY sort_order
             LIMIT 6'
        );

        // Fetch categories marked as featured offer
        $offerCategories = $this->db->fetchAll(
            'SELECT id, name, slug, image, description
             FROM categories
             WHERE is_active = 1 AND is_featured = 1
             ORDER BY sort_order
             LIMIT 4'
        );

        $pageTitle       = 'Aadeo Vibes — Premium Fashion Store India';
        $pageDescription = 'Shop premium clothing, ethnic wear, western fashion and accessories at Aadeo Vibes. Free shipping above ₹999.';

        // Fetch sliders (table: sliders, columns: image, link, button_text, subtitle)
        $sliders = $this->db->fetchAll('SELECT * FROM sliders WHERE is_active = 1 ORDER BY sort_order ASC');

        // Fetch homepage settings
        $settingsRaw = $this->db->fetchAll("SELECT `key`, `value` FROM settings WHERE `key` LIKE 'home_%'");
        $homeSettings = [];
        foreach ($settingsRaw as $row) {
            $homeSettings[$row['key']] = $row['value'];
        }

        $this->render('customer/home/index', compact(
            'featured', 'newArrivals', 'bestSellers', 'categories', 'offerCategories',
            'sliders', 'homeSettings', 'pageTitle', 'pageDescription'
        ));
    }
}
