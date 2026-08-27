<?php
/**
 * Customer Address Add/Edit Form View
 */
require VIEWS_PATH . '/customer/layouts/header.php';
$isEdit = isset($address) && $address !== null;
?>

<div class="container" style="padding-top: var(--space-8); padding-bottom: var(--space-16);">
    
    <div style="display: grid; grid-template-columns: 1fr; gap: var(--space-8);">
        <style>
            @media (min-width: 768px) {
                .account-layout { grid-template-columns: 250px 1fr; }
            }
        </style>
        <div class="account-layout" style="display: grid; gap: var(--space-8); align-items: start;">
            
            <!-- Sidebar -->
            <aside style="background: var(--color-white); padding: var(--space-4); border-radius: var(--radius-lg); border: 1px solid var(--color-gray-200); box-shadow: var(--shadow-sm);">
                <nav style="display: flex; flex-direction: column; gap: var(--space-2);">
                    <a href="/account" style="padding: 12px 16px; border-radius: var(--radius-md); color: var(--color-gray-700); text-decoration: none; font-weight: 500; display: flex; align-items: center; gap: 12px; transition: all 0.3s ease;" onmouseover="this.style.background='var(--color-gray-100)'" onmouseout="this.style.background='transparent'">
                        <span style="opacity: 0.5;">📊</span> Dashboard
                    </a>
                    <a href="/account/profile" style="padding: 12px 16px; border-radius: var(--radius-md); color: var(--color-gray-700); text-decoration: none; font-weight: 500; display: flex; align-items: center; gap: 12px; transition: all 0.3s ease;" onmouseover="this.style.background='var(--color-gray-100)'" onmouseout="this.style.background='transparent'">
                        <span style="opacity: 0.5;">👤</span> Edit Profile
                    </a>
                    <a href="/account/addresses" style="padding: 12px 16px; background: rgba(0, 0, 0, 0.03); border-radius: var(--radius-md); font-weight: 600; color: var(--color-charcoal); text-decoration: none; display: flex; align-items: center; gap: 12px; border-left: 3px solid var(--color-charcoal);">
                        <span style="opacity: 0.8;">📍</span> Addresses
                    </a>
                    <a href="/orders" style="padding: 12px 16px; border-radius: var(--radius-md); color: var(--color-gray-700); text-decoration: none; font-weight: 500; display: flex; align-items: center; gap: 12px; transition: all 0.3s ease;" onmouseover="this.style.background='var(--color-gray-100)'" onmouseout="this.style.background='transparent'">
                        <span style="opacity: 0.5;">📦</span> My Orders
                    </a>
                    <form action="/logout" method="POST" style="margin-top: var(--space-4); border-top: 1px solid var(--color-gray-200); padding-top: var(--space-4);">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                        <button type="submit" style="width: 100%; text-align: left; padding: 12px 16px; background: none; border: none; color: var(--color-error); cursor: pointer; font-family: inherit; font-size: inherit; font-weight: 500; display: flex; align-items: center; gap: 12px; transition: all 0.3s ease;" onmouseover="this.style.background='rgba(220, 38, 38, 0.05)'; this.style.borderRadius='var(--radius-md)'" onmouseout="this.style.background='transparent'">
                            <span style="opacity: 0.5;">🚪</span> Log Out
                        </button>
                    </form>
                </nav>
            </aside>

            <!-- Main Content -->
            <div>
                <a href="/account/addresses" style="display: inline-flex; align-items: center; gap: 5px; color: var(--color-gray-600); text-decoration: none; margin-bottom: var(--space-4); font-size: 0.9rem;">
                    ← Back to Addresses
                </a>
                
                <h1 style="font-family: var(--font-heading); font-size: var(--text-3xl); margin-bottom: var(--space-6); margin-top: 0;">
                    <?= $isEdit ? 'Edit Address' : 'Add New Address' ?>
                </h1>

                <?php if (!empty($flash['error'])): ?>
                    <div class="alert alert--error" style="margin-bottom: var(--space-6);">
                        <?= htmlspecialchars($flash['error']) ?>
                    </div>
                <?php endif; ?>

                <div class="admin-table-card" style="padding: var(--space-8); max-width: 800px;">
                    <form action="<?= $isEdit ? '/account/addresses/update/' . $address['id'] : '/account/addresses/store' ?>" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                        
                        <h3 style="margin-bottom: var(--space-4); padding-bottom: var(--space-2); border-bottom: 1px solid var(--color-gray-200);">Contact Information</h3>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4); margin-bottom: var(--space-4);">
                            <div class="form-group">
                                <label for="first_name" class="form-label">First Name *</label>
                                <input type="text" id="first_name" name="first_name" class="form-input" required
                                       value="<?= htmlspecialchars($address['first_name'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label for="last_name" class="form-label">Last Name *</label>
                                <input type="text" id="last_name" name="last_name" class="form-input" required
                                       value="<?= htmlspecialchars($address['last_name'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-group" style="margin-bottom: var(--space-8);">
                            <label for="phone" class="form-label">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" class="form-input" required
                                   value="<?= htmlspecialchars($address['phone'] ?? '') ?>">
                        </div>

                        <h3 style="margin-bottom: var(--space-4); padding-bottom: var(--space-2); border-bottom: 1px solid var(--color-gray-200);">Delivery Details</h3>
                        <div class="form-group" style="margin-bottom: var(--space-4);">
                            <label for="address_line1" class="form-label">Address Line 1 (Flat, House no., Building) *</label>
                            <input type="text" id="address_line1" name="address_line1" class="form-input" required
                                   value="<?= htmlspecialchars($address['address_line1'] ?? '') ?>">
                        </div>

                        <div class="form-group" style="margin-bottom: var(--space-4);">
                            <label for="address_line2" class="form-label">Address Line 2 (Area, Colony, Street) (Optional)</label>
                            <input type="text" id="address_line2" name="address_line2" class="form-input"
                                   value="<?= htmlspecialchars($address['address_line2'] ?? '') ?>">
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4); margin-bottom: var(--space-4);">
                            <div class="form-group">
                                <label for="city" class="form-label">City *</label>
                                <input type="text" id="city" name="city" class="form-input" required
                                       value="<?= htmlspecialchars($address['city'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label for="state" class="form-label">State *</label>
                                <input type="text" id="state" name="state" class="form-input" required
                                       value="<?= htmlspecialchars($address['state'] ?? '') ?>">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4); margin-bottom: var(--space-6);">
                            <div class="form-group">
                                <label for="postal_code" class="form-label">PIN Code *</label>
                                <input type="text" id="postal_code" name="postal_code" class="form-input" required
                                       value="<?= htmlspecialchars($address['postal_code'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label for="country" class="form-label">Country</label>
                                <input type="text" id="country" name="country" class="form-input" required
                                       value="<?= htmlspecialchars($address['country'] ?? 'India') ?>">
                            </div>
                        </div>

                        <div class="form-group" style="margin-bottom: var(--space-8); display: flex; align-items: center; gap: 10px;">
                            <input type="checkbox" id="is_default" name="is_default" value="1" <?= (!empty($address['is_default']) ? 'checked' : '') ?> style="width: 20px; height: 20px; cursor: pointer;">
                            <label for="is_default" style="margin: 0; cursor: pointer; font-weight: 500;">Set as default delivery address</label>
                        </div>

                        <div style="display: flex; gap: var(--space-4);">
                            <button type="submit" class="btn btn--primary"><?= $isEdit ? 'Update Address' : 'Save Address' ?></button>
                            <a href="/account/addresses" class="btn btn--outline">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
            
        </div>
    </div>
</div>

<?php require VIEWS_PATH . '/customer/layouts/footer.php'; ?>
