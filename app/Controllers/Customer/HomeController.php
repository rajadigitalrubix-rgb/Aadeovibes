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

        // Fetch categories for "Shop by Collection" section (keep this as categories with show_in_collections)
        $collectionCategories = $this->db->fetchAll(
            'SELECT c.id, c.name, c.slug, c.image, c.description,
                    (SELECT COUNT(*) FROM category_product cp JOIN products p ON p.id = cp.product_id WHERE cp.category_id = c.id AND p.status = "published") as product_count
             FROM categories c
             WHERE c.show_in_collections = 1 AND c.is_active = 1 AND (c.parent_id IS NULL OR c.parent_id = 0)
             HAVING product_count > 0
             ORDER BY c.sort_order'
        );

        // Fetch Current Offers
        $currentOffers = [];
        try {
            $currentOffers = $this->db->fetchAll(
                'SELECT id, title, discount_text, link, image, null AS category_name, null AS category_slug
                 FROM current_offers
                 WHERE is_active = 1
                 ORDER BY sort_order ASC'
            );
            foreach ($currentOffers as &$offer) {
                // Fetch products for this offer
                $offer['products_list'] = $this->db->fetchAll(
                    "SELECT p.id, p.name, p.slug, p.base_price, p.sale_price, p.badge,
                            p.average_rating, p.review_count, p.is_new_arrival, p.is_best_seller,
                            b.name AS brand_name,
                            (SELECT url FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) AS image
                     FROM products p
                     LEFT JOIN brands b ON b.id = p.brand_id
                     JOIN current_offer_products cop ON cop.product_id = p.id
                     WHERE cop.offer_id = ? AND p.status = 'published'
                     ORDER BY p.created_at DESC
                     LIMIT 8",
                    [$offer['id']]
                );
            }
            unset($offer);

            $currentOffers = array_filter($currentOffers, function($o) {
                return !empty($o['products_list']);
            });
        } catch (\Exception $e) {}
        
        $offerCategories = []; // Not used anymore if currentOffers works

        // Fetch Best Collections
        $bestCollections = [];
        try {
            $bestCollections = $this->db->fetchAll(
                'SELECT c.*
                 FROM collections c
                 WHERE c.is_active = 1
                 ORDER BY c.sort_order ASC, c.created_at DESC'
            );
            foreach ($bestCollections as &$col) {
                // Fetch products for this collection
                $col['products_list'] = $this->db->fetchAll(
                    "SELECT p.id, p.name, p.slug, p.base_price, p.sale_price, p.badge,
                            p.average_rating, p.review_count, p.is_new_arrival, p.is_best_seller,
                            b.name AS brand_name,
                            (SELECT url FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) AS image
                     FROM products p
                     LEFT JOIN brands b ON b.id = p.brand_id
                     JOIN collection_products cp ON cp.product_id = p.id
                     WHERE cp.collection_id = ? AND p.status = 'published'
                     ORDER BY p.created_at DESC
                     LIMIT 8",
                    [$col['id']]
                );
            }
            unset($col);

            $bestCollections = array_filter($bestCollections, function($c) {
                return !empty($c['products_list']);
            });
        } catch (\Exception $e) {}

        $pageTitle       = 'Aadeo Vibes — Premium Fashion Store India';
        $pageDescription = 'Shop premium clothing, ethnic wear, western fashion and accessories at Aadeo Vibes. Free shipping above ₹999.';

        // Fetch sliders (try hero_sliders table first, fallback to sliders)
        $sliders = [];
        try {
            $sliders = $this->db->fetchAll('SELECT *, image_path AS image FROM hero_sliders WHERE is_active = 1 ORDER BY sort_order ASC');
        } catch (\Exception $e) {
            try {
                $sliders = $this->db->fetchAll('SELECT * FROM sliders WHERE is_active = 1 ORDER BY sort_order ASC');
            } catch (\Exception $e2) {
                // No sliders table
            }
        }

        // Fetch testimonials
        $testimonials = [];
        try {
            $testimonials = $this->db->fetchAll('SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC, created_at DESC');
        } catch (\Exception $e) {
            // Table might not exist yet
        }

        // Fetch all homepage settings
        $settingsRaw = $this->db->fetchAll("SELECT `key`, `value` FROM settings");
        $homeSettings   = [];
        $siteSettings   = [];
        foreach ($settingsRaw as $row) {
            $homeSettings[$row['key']] = $row['value'];
            $siteSettings[$row['key']] = $row['value'];
        }

        $this->render('customer/home/index', compact(
            'featured', 'newArrivals', 'bestSellers', 'collectionCategories',
            'currentOffers', 'offerCategories', 'bestCollections',
            'sliders', 'testimonials', 'homeSettings', 'siteSettings', 'pageTitle', 'pageDescription'
        ));
    }
}
