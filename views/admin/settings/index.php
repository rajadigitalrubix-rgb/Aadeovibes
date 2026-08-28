<?php
/**
 * Admin Settings View — Full Site Settings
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

        <div class="admin-table-card" style="padding: var(--space-6); max-width: 900px;">
            <form action="/admin/settings" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

                <!-- ── BRANDING ─────────────────────────────────── -->
                <h3 style="font-size:var(--text-lg);margin-bottom:var(--space-4);padding-bottom:var(--space-2);border-bottom:2px solid #1B4D4D;color:#1B4D4D;">🎨 Branding &amp; Logo</h3>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--space-4);margin-bottom:var(--space-6);">
                    <!-- Site Logo -->
                    <div class="form-group">
                        <label class="form-label">Site Logo</label>
                        <?php if (!empty($config['site_logo'])): ?>
                            <div style="margin-bottom:0.5rem;padding:0.5rem;background:#f3f4f6;border-radius:6px;display:inline-block;">
                                <img src="<?= htmlspecialchars($config['site_logo']) ?>" style="max-height:50px;max-width:200px;object-fit:contain;" alt="Current Logo">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="site_logo" class="form-input" accept="image/jpeg,image/png,image/webp,image/avif,image/svg+xml,image/gif">
                        <p class="form-hint">Supported: JPG, PNG, WebP, AVIF, SVG, GIF</p>
                    </div>
                    <!-- Favicon -->
                    <div class="form-group">
                        <label class="form-label">Site Favicon</label>
                        <?php if (!empty($config['site_favicon'])): ?>
                            <div style="margin-bottom:0.5rem;padding:0.5rem;background:#f3f4f6;border-radius:6px;display:inline-block;">
                                <img src="<?= htmlspecialchars($config['site_favicon']) ?>" style="max-height:32px;max-width:64px;object-fit:contain;" alt="Current Favicon">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="site_favicon" class="form-input" accept="image/x-icon,image/png,image/webp,image/avif,image/svg+xml,image/jpeg">
                        <p class="form-hint">Best size: 32×32 or 64×64. ICO, PNG, WebP, AVIF supported.</p>
                    </div>
                </div>

                <!-- ── GENERAL INFORMATION ──────────────────────── -->
                <h3 style="font-size:var(--text-lg);margin-bottom:var(--space-4);padding-bottom:var(--space-2);border-bottom:2px solid #1B4D4D;color:#1B4D4D;">🏪 General Information</h3>

                <div class="form-group" style="margin-bottom:var(--space-4);">
                    <label for="site_name" class="form-label">Site Name</label>
                    <input type="text" id="site_name" name="site_name" class="form-input" value="<?= htmlspecialchars($config['site_name'] ?? 'Aadeo Vibes') ?>">
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--space-4);margin-bottom:var(--space-4);">
                    <div class="form-group">
                        <label for="contact_email" class="form-label">Contact Email</label>
                        <input type="email" id="contact_email" name="contact_email" class="form-input" value="<?= htmlspecialchars($config['contact_email'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="contact_phone" class="form-label">Contact Phone</label>
                        <input type="tel" id="contact_phone" name="contact_phone" class="form-input" value="<?= htmlspecialchars($config['contact_phone'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="contact_address" class="form-label">Street Address</label>
                        <input type="text" id="contact_address" name="contact_address" class="form-input" value="<?= htmlspecialchars($config['contact_address'] ?? '') ?>" placeholder="e.g. 4K-9A 3rd Floor, DLF Mall">
                    </div>
                    <div class="form-group">
                        <label for="contact_city" class="form-label">City / State / PIN</label>
                        <input type="text" id="contact_city" name="contact_city" class="form-input" value="<?= htmlspecialchars($config['contact_city'] ?? '') ?>" placeholder="e.g. New Delhi - 110001">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom:var(--space-6);">
                    <label for="announcement_text" class="form-label">Announcement Bar Text</label>
                    <input type="text" id="announcement_text" name="announcement_text" class="form-input" value="<?= htmlspecialchars($config['announcement_text'] ?? '') ?>" placeholder="Free shipping on orders above ₹999 | Use code WELCOME10">
                    <p class="form-hint">Shown in the top banner on the website.</p>
                </div>

                <!-- ── SEO ───────────────────────────────────────── -->
                <h3 style="font-size:var(--text-lg);margin-bottom:var(--space-4);padding-bottom:var(--space-2);border-bottom:2px solid #1B4D4D;color:#1B4D4D;">🔍 SEO Settings</h3>

                <div style="margin-bottom:var(--space-6);">
                    <div class="form-group" style="margin-bottom:var(--space-4);">
                        <label for="seo_meta_title" class="form-label">Homepage Meta Title</label>
                        <input type="text" id="seo_meta_title" name="seo_meta_title" class="form-input" value="<?= htmlspecialchars($config['seo_meta_title'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="seo_meta_description" class="form-label">Homepage Meta Description</label>
                        <textarea id="seo_meta_description" name="seo_meta_description" class="form-input" rows="2"><?= htmlspecialchars($config['seo_meta_description'] ?? '') ?></textarea>
                    </div>
                </div>

                <!-- ── E-COMMERCE ────────────────────────────────── -->
                <h3 style="font-size:var(--text-lg);margin-bottom:var(--space-4);padding-bottom:var(--space-2);border-bottom:2px solid #1B4D4D;color:#1B4D4D;">🛒 E-Commerce Settings</h3>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--space-4);margin-bottom:var(--space-6);">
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

                <!-- ── SOCIAL MEDIA ──────────────────────────────── -->
                <h3 style="font-size:var(--text-lg);margin-bottom:var(--space-4);padding-bottom:var(--space-2);border-bottom:2px solid #1B4D4D;color:#1B4D4D;">📱 Social Media Links</h3>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--space-4);margin-bottom:var(--space-6);">
                    <div class="form-group">
                        <label class="form-label">📸 Instagram URL</label>
                        <input type="url" name="social_instagram" class="form-input" value="<?= htmlspecialchars($config['social_instagram'] ?? '') ?>" placeholder="https://www.instagram.com/yourpage">
                    </div>
                    <div class="form-group">
                        <label class="form-label">👍 Facebook URL</label>
                        <input type="url" name="social_facebook" class="form-input" value="<?= htmlspecialchars($config['social_facebook'] ?? '') ?>" placeholder="https://www.facebook.com/yourpage">
                    </div>
                    <div class="form-group">
                        <label class="form-label">🐦 Twitter / X URL</label>
                        <input type="url" name="social_twitter" class="form-input" value="<?= htmlspecialchars($config['social_twitter'] ?? '') ?>" placeholder="https://twitter.com/yourhandle">
                    </div>
                    <div class="form-group">
                        <label class="form-label">▶️ YouTube URL</label>
                        <input type="url" name="social_youtube" class="form-input" value="<?= htmlspecialchars($config['social_youtube'] ?? '') ?>" placeholder="https://www.youtube.com/@yourchannel">
                    </div>
                    <div class="form-group">
                        <label class="form-label">📌 Pinterest URL</label>
                        <input type="url" name="social_pinterest" class="form-input" value="<?= htmlspecialchars($config['social_pinterest'] ?? '') ?>" placeholder="https://www.pinterest.com/yourpage">
                    </div>
                    <div class="form-group">
                        <label class="form-label">💼 LinkedIn URL</label>
                        <input type="url" name="social_linkedin" class="form-input" value="<?= htmlspecialchars($config['social_linkedin'] ?? '') ?>" placeholder="https://www.linkedin.com/company/yourpage">
                    </div>
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label class="form-label">💬 WhatsApp Number (with Country Code)</label>
                        <input type="text" name="social_whatsapp" class="form-input" value="<?= htmlspecialchars($config['social_whatsapp'] ?? '') ?>" placeholder="e.g. +919876543210">
                        <p class="form-hint">If empty, Contact Phone will be used.</p>
                    </div>
                </div>

                <!-- ── FOOTER ────────────────────────────────────── -->
                <h3 style="font-size:var(--text-lg);margin-bottom:var(--space-4);padding-bottom:var(--space-2);border-bottom:2px solid #1B4D4D;color:#1B4D4D;">🦶 Footer Settings</h3>

                <div style="margin-bottom:var(--space-4);">
                    <div class="form-group" style="margin-bottom:var(--space-4);">
                        <label for="footer_tagline" class="form-label">Footer Tagline</label>
                        <input type="text" id="footer_tagline" name="footer_tagline" class="form-input" value="<?= htmlspecialchars($config['footer_tagline'] ?? 'Premium fashion for every occasion.') ?>">
                    </div>
                    <div class="form-group" style="margin-bottom:var(--space-4);">
                        <label for="business_hours" class="form-label">Business Hours (for footer)</label>
                        <input type="text" id="business_hours" name="business_hours" class="form-input" value="<?= htmlspecialchars($config['business_hours'] ?? '10:00am – 6:00pm IST, Mon–Sat') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Payment Methods Image</label>
                        <?php if (!empty($config['footer_payment_icons'])): ?>
                            <div style="margin-bottom:0.75rem;">
                                <img src="<?= htmlspecialchars($config['footer_payment_icons']) ?>" style="max-height: 40px; background: #eee; padding: 5px; border-radius: 4px;" alt="Current Payment Icons">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="footer_payment_icons" class="form-input" accept="image/jpeg,image/png,image/webp,image/avif,image/svg+xml,image/gif">
                        <p class="form-hint">Upload image with payment logos (Visa, Mastercard, UPI etc.). All image formats supported.</p>
                    </div>
                </div>

                <div style="margin-top:var(--space-8);">
                    <button type="submit" class="btn btn--primary" style="padding: 0.75rem 2rem; font-size: 1rem;">💾 Save All Settings</button>
                </div>

            </form>
        </div>
    <?php require VIEWS_PATH . '/admin/layouts/footer.php'; ?>
