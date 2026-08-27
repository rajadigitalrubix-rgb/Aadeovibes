<?php
/**
 * Customer Addresses View
 */
require VIEWS_PATH . '/customer/layouts/header.php';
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
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-6);">
                    <h1 style="font-family: var(--font-heading); font-size: var(--text-3xl); margin: 0;">
                        My Addresses
                    </h1>
                    <a href="/account/addresses/add" class="btn btn--primary" style="padding: var(--space-2) var(--space-4); font-size: var(--text-sm);">
                        + Add New Address
                    </a>
                </div>

                <?php if (!empty($flash['success'])): ?>
                    <div class="alert alert--success" style="margin-bottom: var(--space-6);">
                        <?= htmlspecialchars($flash['success']) ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($flash['error'])): ?>
                    <div class="alert alert--error" style="margin-bottom: var(--space-6);">
                        <?= htmlspecialchars($flash['error']) ?>
                    </div>
                <?php endif; ?>

                <?php if (empty($addresses)): ?>
                    <div class="admin-table-card" style="padding: var(--space-12); text-align: center; border: 1px dashed var(--color-gray-300);">
                        <div style="font-size: 3rem; margin-bottom: var(--space-4); opacity: 0.3;">📍</div>
                        <h3 style="font-family: var(--font-heading); margin-bottom: var(--space-2);">No Addresses Found</h3>
                        <p style="color: var(--color-gray-500); margin-bottom: var(--space-6);">You haven't saved any delivery addresses yet.</p>
                        <a href="/account/addresses/add" class="btn btn--outline">Add Your First Address</a>
                    </div>
                <?php else: ?>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: var(--space-6);">
                        <?php foreach ($addresses as $address): ?>
                            <div style="background: var(--color-white); border: 1px solid <?= $address['is_default'] ? 'var(--color-charcoal)' : 'var(--color-gray-200)' ?>; border-radius: var(--radius-lg); padding: var(--space-6); box-shadow: var(--shadow-sm); position: relative;">
                                <?php if ($address['is_default']): ?>
                                    <span style="position: absolute; top: 12px; right: 12px; background: var(--color-charcoal); color: var(--color-white); font-size: 0.75rem; padding: 2px 8px; border-radius: 99px; font-weight: 600;">Default</span>
                                <?php endif; ?>
                                
                                <h3 style="font-family: var(--font-heading); font-size: 1.1rem; margin-bottom: var(--space-2); margin-top: 0;">
                                    <?= htmlspecialchars($address['first_name'] . ' ' . $address['last_name']) ?>
                                </h3>
                                <div style="color: var(--color-gray-600); font-size: 0.9rem; line-height: 1.6; margin-bottom: var(--space-4);">
                                    <?= htmlspecialchars($address['address_line1']) ?><br>
                                    <?php if (!empty($address['address_line2'])): ?>
                                        <?= htmlspecialchars($address['address_line2']) ?><br>
                                    <?php endif; ?>
                                    <?= htmlspecialchars($address['city']) ?>, <?= htmlspecialchars($address['state']) ?> <?= htmlspecialchars($address['postal_code']) ?><br>
                                    <?= htmlspecialchars($address['country']) ?><br>
                                    📞 <?= htmlspecialchars($address['phone']) ?>
                                </div>
                                
                                <div style="display: flex; gap: var(--space-3); border-top: 1px solid var(--color-gray-100); padding-top: var(--space-4);">
                                    <a href="/account/addresses/edit/<?= $address['id'] ?>" style="color: var(--color-charcoal); text-decoration: none; font-size: 0.9rem; font-weight: 500;">Edit</a>
                                    <span style="color: var(--color-gray-300);">|</span>
                                    <form action="/account/addresses/delete/<?= $address['id'] ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this address?');" style="margin: 0;">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                        <button type="submit" style="background: none; border: none; color: var(--color-error); cursor: pointer; font-size: 0.9rem; font-weight: 500; padding: 0;">Delete</button>
                                    </form>
                                    <?php if (!$address['is_default']): ?>
                                        <span style="color: var(--color-gray-300);">|</span>
                                        <form action="/account/addresses/default/<?= $address['id'] ?>" method="POST" style="margin: 0; margin-left: auto;">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                            <button type="submit" style="background: none; border: none; color: var(--color-charcoal); cursor: pointer; font-size: 0.9rem; font-weight: 500; padding: 0; text-decoration: underline;">Set Default</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            
        </div>
    </div>
</div>

<?php require VIEWS_PATH . '/customer/layouts/footer.php'; ?>
