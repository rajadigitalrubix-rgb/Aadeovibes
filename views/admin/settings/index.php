<?php
/**
 * Admin Settings View
 */
require VIEWS_PATH . '/admin/layouts/header.php';
?>


        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-6);">
            <h1 style="font-size: var(--text-2xl); font-family: var(--font-heading);">Site Settings</h1>
        </div>

        <?php if (!empty($flash['success'])): ?>
            <div class="alert alert--success" style="margin-bottom: var(--space-6);">
                <?= htmlspecialchars($flash['success']) ?>
            </div>
        <?php endif; ?>

        <div class="admin-table-card" style="padding: var(--space-6); max-width: 800px;">
            <form action="/admin/settings" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                
                <h3 style="font-size: var(--text-lg); margin-bottom: var(--space-4); padding-bottom: var(--space-2); border-bottom: 1px solid var(--color-gray-200);">General Information</h3>
                
                <div class="form-group" style="margin-bottom: var(--space-4);">
                    <label for="site_name" class="form-label">Site Name</label>
                    <input type="text" id="site_name" name="site_name" class="form-input" value="<?= htmlspecialchars($config['site_name'] ?? 'Aadeo Vibes') ?>">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4); margin-bottom: var(--space-6);">
                    <div class="form-group">
                        <label for="contact_email" class="form-label">Contact Email</label>
                        <input type="email" id="contact_email" name="contact_email" class="form-input" value="<?= htmlspecialchars($config['contact_email'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="contact_phone" class="form-label">Contact Phone</label>
                        <input type="tel" id="contact_phone" name="contact_phone" class="form-input" value="<?= htmlspecialchars($config['contact_phone'] ?? '') ?>">
                    </div>
                </div>

                <h3 style="font-size: var(--text-lg); margin-bottom: var(--space-4); padding-bottom: var(--space-2); border-bottom: 1px solid var(--color-gray-200);">E-Commerce Settings</h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4); margin-bottom: var(--space-6);">
                    <div class="form-group">
                        <label for="currency" class="form-label">Currency Code</label>
                        <input type="text" id="currency" name="currency" class="form-input" value="<?= htmlspecialchars($config['currency'] ?? 'INR') ?>" placeholder="e.g. INR, USD">
                    </div>
                    <div class="form-group">
                        <label for="shipping_flat_rate" class="form-label">Flat Shipping Rate (₹)</label>
                        <input type="number" step="0.01" id="shipping_flat_rate" name="shipping_flat_rate" class="form-input" value="<?= htmlspecialchars($config['shipping_flat_rate'] ?? '50.00') ?>">
                    </div>
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label for="free_shipping_threshold" class="form-label">Free Shipping Threshold (₹)</label>
                        <input type="number" step="0.01" id="free_shipping_threshold" name="free_shipping_threshold" class="form-input" value="<?= htmlspecialchars($config['free_shipping_threshold'] ?? '1000.00') ?>">
                    </div>
                </div>

                <h3 style="font-size: var(--text-lg); margin-bottom: var(--space-4); padding-bottom: var(--space-2); border-bottom: 1px solid var(--color-gray-200);">Social Media Links</h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4); margin-bottom: var(--space-6);">
                    <div class="form-group">
                        <label class="form-label">Instagram URL</label>
                        <input type="url" name="social_instagram" class="form-input" value="<?= htmlspecialchars($config['social_instagram'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Facebook URL</label>
                        <input type="url" name="social_facebook" class="form-input" value="<?= htmlspecialchars($config['social_facebook'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pinterest URL</label>
                        <input type="url" name="social_pinterest" class="form-input" value="<?= htmlspecialchars($config['social_pinterest'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">YouTube URL</label>
                        <input type="url" name="social_youtube" class="form-input" value="<?= htmlspecialchars($config['social_youtube'] ?? '') ?>">
                    </div>
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label class="form-label">WhatsApp Number (Including Country Code)</label>
                        <input type="text" name="social_whatsapp" class="form-input" value="<?= htmlspecialchars($config['social_whatsapp'] ?? '') ?>" placeholder="e.g. +919876543210">
                        <p class="form-hint" style="margin-top:0.25rem;">If empty, contact phone will be used.</p>
                    </div>
                </div>

                <h3 style="font-size: var(--text-lg); margin-bottom: var(--space-4); padding-bottom: var(--space-2); border-bottom: 1px solid var(--color-gray-200);">Footer Settings</h3>

                <div class="form-group" style="margin-bottom: var(--space-6);">
                    <label class="form-label">Payment Methods Image</label>
                    <?php if (!empty($config['footer_payment_icons'])): ?>
                        <div style="margin-bottom:0.75rem;">
                            <img src="<?= htmlspecialchars($config['footer_payment_icons']) ?>" style="max-height: 40px; background: #eee; padding: 5px; border-radius: 4px;" alt="Current Payment Icons">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="footer_payment_icons" class="form-input" accept="image/*">
                    <p class="form-hint" style="margin-top:0.25rem;">Upload an image containing the payment methods (Visa, Mastercard, etc.) you accept.</p>
                </div>

                <button type="submit" class="btn btn--primary">Save Settings</button>
            </form>
        </div>
    <?php require VIEWS_PATH . '/admin/layouts/footer.php'; ?>
