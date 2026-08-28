<?php
$pageTitle = $pageTitle ?? 'Page';
require __DIR__ . '/../layouts/header.php';
$sidebarLinks = [
    '/track-order' => 'Track Your Order',
    '/returns' => 'Returns & Exchanges',
    '/shipping' => 'Shipping Policy',
    '/size-guide' => 'Size Guide',
    '/faq' => 'FAQ',
    '/contact' => 'Contact Us',
    '/privacy-policy' => 'Privacy Policy',
    '/terms' => 'Terms of Service'
];
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
?>
<style>
.static-page-hero {
    background-color: #1B4D4D;
    color: #F8F6F3;
    padding: 4rem 0;
    text-align: center;
    margin-bottom: 2rem;
    position: relative;
    overflow: hidden;
}
.static-page-hero::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: radial-gradient(circle at center, rgba(240, 208, 128, 0.1) 0%, transparent 70%);
}
.static-page-hero h1 {
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 800;
    margin: 0;
    position: relative;
    z-index: 1;
    letter-spacing: -0.02em;
}
.static-page-container {
    display: flex;
    flex-wrap: wrap;
    gap: 3rem;
    align-items: flex-start;
}
.static-page-sidebar {
    flex: 1 1 250px;
    max-width: 300px;
    background: #fff;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    position: sticky;
    top: 100px;
}
.static-page-nav {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}
.static-nav-link {
    display: block;
    padding: 0.75rem 1rem;
    color: #333;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
}
.static-nav-link:hover {
    background: #f9f9f9;
    color: #1B4D4D;
    border-left-color: rgba(27, 77, 77, 0.3);
}
.static-nav-link.active {
    background: #1B4D4D;
    color: #F8F6F3;
    border-left-color: #f0d080;
}
.static-page-content {
    flex: 3 1 500px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    padding: 3rem;
}
.static-page-content h1, .static-page-content h2, .static-page-content h3 {
    color: #1B4D4D;
    margin-top: 2rem;
    margin-bottom: 1rem;
}
.static-page-content h3 {
    font-size: 1.25rem;
    font-weight: 600;
}
.static-page-content p, .static-page-content li {
    color: #555;
    line-height: 1.7;
    margin-bottom: 1rem;
}
@media (max-width: 768px) {
    .static-page-sidebar {
        position: static;
        width: 100%;
        max-width: 100%;
    }
    .static-page-content {
        padding: 1.5rem;
    }
}
</style>
<div class="static-page-hero">
    <div class="container">
        <h1><?= htmlspecialchars($pageTitle) ?></h1>
    </div>
</div>
<div class="container py-5 static-page-container">
    <aside class="static-page-sidebar">
        <nav class="static-page-nav">
            <?php foreach($sidebarLinks as $path => $label): ?>
                <a href="<?= $path ?>" class="static-nav-link <?= ($currentPath === $path) ? 'active' : '' ?>">
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </aside>
    <div class="static-page-content">
