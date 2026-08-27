<?php
/**
 * Admin Homepage Settings View
 */
require VIEWS_PATH . '/admin/layouts/header.php';
require VIEWS_PATH . '/admin/layouts/sidebar.php';
?>

<main class="admin-main">
    <header class="admin-topbar">
        <div class="admin-topbar__search"></div>
        <div class="admin-topbar__actions">
            <span>Admin</span>
        </div>
    </header>

    <div class="admin-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-6);">
            <h1 style="font-size: var(--text-2xl); font-family: var(--font-heading);">Homepage Settings</h1>
        </div>

        <?php if (!empty($flash['success'])): ?>
            <div class="alert alert--success" style="margin-bottom: var(--space-6);">
                <?= htmlspecialchars($flash['success']) ?>
            </div>
        <?php endif; ?>

        <form action="/admin/homepage-settings" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
            
            <!-- FEATURED COLLECTION -->
            <div class="admin-table-card" style="padding: var(--space-6); max-width: 800px; margin-bottom: var(--space-6);">
                <h3 style="font-size: var(--text-lg); margin-bottom: var(--space-4); padding-bottom: var(--space-2); border-bottom: 1px solid var(--color-gray-200);">Featured Collection</h3>
                
                <div class="form-group" style="margin-bottom: var(--space-4);">
                    <label for="home_featured_collection_title" class="form-label">Title</label>
                    <input type="text" id="home_featured_collection_title" name="home_featured_collection_title" class="form-input" value="<?= htmlspecialchars($config['home_featured_collection_title'] ?? 'Featured Collection') ?>">
                </div>
                
                <div class="form-group" style="margin-bottom: var(--space-4);">
                    <label for="home_featured_collection_subtitle" class="form-label">Subtitle</label>
                    <input type="text" id="home_featured_collection_subtitle" name="home_featured_collection_subtitle" class="form-input" value="<?= htmlspecialchars($config['home_featured_collection_subtitle'] ?? 'Discover our handpicked favorites.') ?>">
                </div>

                <div class="form-group" style="margin-bottom: var(--space-4);">
                    <label for="home_featured_collection_image_file" class="form-label">Banner Image</label>
                    <?php if(!empty($config['home_featured_collection_image'])): ?>
                        <div style="margin-bottom: var(--space-2);">
                            <img src="<?= htmlspecialchars($config['home_featured_collection_image']) ?>" alt="Current Image" style="max-height: 100px; border-radius: 4px;">
                        </div>
                    <?php endif; ?>
                    <input type="file" id="home_featured_collection_image_file" name="home_featured_collection_image_file" class="form-input" accept="image/*">
                    <small>Upload a new image to replace the current one.</small>
                </div>
                
                <div class="form-group" style="margin-bottom: var(--space-4);">
                    <label for="home_featured_collection_link" class="form-label">Link (URL)</label>
                    <input type="text" id="home_featured_collection_link" name="home_featured_collection_link" class="form-input" value="<?= htmlspecialchars($config['home_featured_collection_link'] ?? '/products') ?>">
                </div>
            </div>

            <!-- CURRENT OFFERS -->
            <div class="admin-table-card" style="padding: var(--space-6); max-width: 800px; margin-bottom: var(--space-6);">
                <h3 style="font-size: var(--text-lg); margin-bottom: var(--space-4); padding-bottom: var(--space-2); border-bottom: 1px solid var(--color-gray-200);">Current Offers</h3>
                
                <div class="form-group" style="margin-bottom: var(--space-4);">
                    <label for="home_current_offers_title" class="form-label">Title</label>
                    <input type="text" id="home_current_offers_title" name="home_current_offers_title" class="form-input" value="<?= htmlspecialchars($config['home_current_offers_title'] ?? 'Special Offer') ?>">
                </div>
                
                <div class="form-group" style="margin-bottom: var(--space-4);">
                    <label for="home_current_offers_desc" class="form-label">Description</label>
                    <textarea id="home_current_offers_desc" name="home_current_offers_desc" class="form-input" rows="3"><?= htmlspecialchars($config['home_current_offers_desc'] ?? 'Get 20% off on your first order.') ?></textarea>
                </div>

                <div class="form-group" style="margin-bottom: var(--space-4);">
                    <label for="home_current_offers_image_file" class="form-label">Offer Background Image</label>
                    <?php if(!empty($config['home_current_offers_image'])): ?>
                        <div style="margin-bottom: var(--space-2);">
                            <img src="<?= htmlspecialchars($config['home_current_offers_image']) ?>" alt="Current Image" style="max-height: 100px; border-radius: 4px;">
                        </div>
                    <?php endif; ?>
                    <input type="file" id="home_current_offers_image_file" name="home_current_offers_image_file" class="form-input" accept="image/*">
                </div>
                
                <div class="form-group" style="margin-bottom: var(--space-4);">
                    <label for="home_current_offers_btn_text" class="form-label">Button Text</label>
                    <input type="text" id="home_current_offers_btn_text" name="home_current_offers_btn_text" class="form-input" value="<?= htmlspecialchars($config['home_current_offers_btn_text'] ?? 'Shop Now') ?>">
                </div>
                <div class="form-group" style="margin-bottom: var(--space-4);">
                    <label for="home_current_offers_btn_link" class="form-label">Button Link</label>
                    <input type="text" id="home_current_offers_btn_link" name="home_current_offers_btn_link" class="form-input" value="<?= htmlspecialchars($config['home_current_offers_btn_link'] ?? '/products') ?>">
                </div>
            </div>

            <!-- WHY CHOOSE US -->
            <div class="admin-table-card" style="padding: var(--space-6); max-width: 800px; margin-bottom: var(--space-6);">
                <h3 style="font-size: var(--text-lg); margin-bottom: var(--space-4); padding-bottom: var(--space-2); border-bottom: 1px solid var(--color-gray-200);">Why Choose Us</h3>
                
                <?php 
                $features = json_decode($config['home_why_choose_us'] ?? '[]', true);
                if (empty($features)) {
                    $features = [
                        ['icon' => '🚚', 'title' => 'Free Shipping', 'desc' => 'On orders over ₹1000'],
                        ['icon' => '🛡️', 'title' => 'Secure Payments', 'desc' => '100% secure checkout'],
                        ['icon' => '↩️', 'title' => 'Easy Returns', 'desc' => '30 day return policy']
                    ];
                }
                ?>
                <div id="features-container">
                    <?php foreach($features as $index => $feature): ?>
                    <div class="feature-item" style="display: grid; grid-template-columns: 80px 1fr 1fr; gap: var(--space-2); margin-bottom: var(--space-2);">
                        <input type="text" name="home_why_choose_us[<?= $index ?>][icon]" class="form-input" placeholder="Emoji/Icon" value="<?= htmlspecialchars($feature['icon'] ?? '') ?>">
                        <input type="text" name="home_why_choose_us[<?= $index ?>][title]" class="form-input" placeholder="Title" value="<?= htmlspecialchars($feature['title'] ?? '') ?>">
                        <input type="text" name="home_why_choose_us[<?= $index ?>][desc]" class="form-input" placeholder="Description" value="<?= htmlspecialchars($feature['desc'] ?? '') ?>">
                    </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="btn btn--outline" onclick="addFeature()">+ Add Feature</button>
            </div>

            <!-- MISSION AND VISION -->
            <div class="admin-table-card" style="padding: var(--space-6); max-width: 800px; margin-bottom: var(--space-6);">
                <h3 style="font-size: var(--text-lg); margin-bottom: var(--space-4); padding-bottom: var(--space-2); border-bottom: 1px solid var(--color-gray-200);">Our Mission & Vision</h3>
                
                <div class="form-group" style="margin-bottom: var(--space-4);">
                    <label for="home_mission_text" class="form-label">Mission Text</label>
                    <textarea id="home_mission_text" name="home_mission_text" class="form-input" rows="4"><?= htmlspecialchars($config['home_mission_text'] ?? 'To provide high-quality fashion that empowers individuals to express their unique vibes.') ?></textarea>
                </div>
                
                <div class="form-group" style="margin-bottom: var(--space-4);">
                    <label for="home_vision_text" class="form-label">Vision Text</label>
                    <textarea id="home_vision_text" name="home_vision_text" class="form-input" rows="4"><?= htmlspecialchars($config['home_vision_text'] ?? 'To become a global leader in sustainable and stylish apparel.') ?></textarea>
                </div>

                <div class="form-group" style="margin-bottom: var(--space-4);">
                    <label for="home_mission_image_file" class="form-label">Section Image</label>
                    <?php if(!empty($config['home_mission_image'])): ?>
                        <div style="margin-bottom: var(--space-2);">
                            <img src="<?= htmlspecialchars($config['home_mission_image']) ?>" alt="Current Image" style="max-height: 100px; border-radius: 4px;">
                        </div>
                    <?php endif; ?>
                    <input type="file" id="home_mission_image_file" name="home_mission_image_file" class="form-input" accept="image/*">
                </div>
            </div>

            <div style="max-width: 800px; margin-bottom: var(--space-8);">
                <button type="submit" class="btn btn--primary" style="width: 100%;">Save Homepage Settings</button>
            </div>
        </form>
    </div>
</main>

<script>
let featureIndex = <?= count($features) ?>;
function addFeature() {
    const container = document.getElementById('features-container');
    const div = document.createElement('div');
    div.className = 'feature-item';
    div.style.cssText = 'display: grid; grid-template-columns: 80px 1fr 1fr; gap: var(--space-2); margin-bottom: var(--space-2);';
    div.innerHTML = `
        <input type="text" name="home_why_choose_us[${featureIndex}][icon]" class="form-input" placeholder="Emoji/Icon">
        <input type="text" name="home_why_choose_us[${featureIndex}][title]" class="form-input" placeholder="Title">
        <input type="text" name="home_why_choose_us[${featureIndex}][desc]" class="form-input" placeholder="Description">
    `;
    container.appendChild(div);
    featureIndex++;
}
</script>

<?php require VIEWS_PATH . '/admin/layouts/footer.php'; ?>
