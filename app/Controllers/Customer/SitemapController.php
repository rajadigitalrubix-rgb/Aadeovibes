<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Customer;

use AadeoVibes\App\Core\BaseController;

/**
 * Sitemap Controller for SEO
 */
class SitemapController extends BaseController
{
    public function index(): void
    {
        $domain = rtrim(URL_ROOT, '/');
        
        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        
        // Static routes
        $staticRoutes = [
            '/',
            '/shop',
            '/login',
            '/register'
        ];
        
        foreach ($staticRoutes as $route) {
            $xml .= '<url>';
            $xml .= '<loc>' . htmlspecialchars($domain . $route) . '</loc>';
            $xml .= '<changefreq>weekly</changefreq>';
            $xml .= '<priority>0.8</priority>';
            $xml .= '</url>';
        }
        
        // Dynamic Products
        $products = $this->db->fetchAll("SELECT slug, updated_at FROM products WHERE status = 'active'");
        foreach ($products as $product) {
            $xml .= '<url>';
            $xml .= '<loc>' . htmlspecialchars($domain . '/product/' . $product['slug']) . '</loc>';
            $xml .= '<lastmod>' . date('Y-m-d', strtotime($product['updated_at'])) . '</lastmod>';
            $xml .= '<changefreq>daily</changefreq>';
            $xml .= '<priority>0.9</priority>';
            $xml .= '</url>';
        }
        
        $xml .= '</urlset>';
        
        header('Content-Type: application/xml; charset=utf-8');
        echo $xml;
        exit;
    }
}
