<?php
/**
 * Customer Profile Edit View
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
            <aside style="background: var(--color-gray-100); padding: var(--space-6); border-radius: var(--radius-lg);">
                <nav style="display: flex; flex-direction: column; gap: var(--space-2);">
                    <a href="/account" style="padding: var(--space-3); border-radius: var(--radius-md); color: var(--color-gray-600); text-decoration: none;">Dashboard</a>
                    <a href="/account/profile" style="padding: var(--space-3); background: var(--color-white); border-radius: var(--radius-md); font-weight: var(--weight-medium); color: var(--color-charcoal); text-decoration: none; box-shadow: var(--shadow-sm);">Edit Profile</a>
                    <a href="/account/addresses" style="padding: var(--space-3); border-radius: var(--radius-md); color: var(--color-gray-600); text-decoration: none;">Addresses</a>
                    <form action="/logout" method="POST" style="margin-top: var(--space-4);">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                        <button type="submit" style="width: 100%; text-align: left; padding: var(--space-3); background: none; border: none; color: var(--color-error); cursor: pointer; font-family: inherit; font-size: inherit;">Log Out</button>
                    </form>
                </nav>
            </aside>

            <!-- Main Content -->
            <div>
                <h1 style="font-family: var(--font-heading); font-size: var(--text-3xl); margin-bottom: var(--space-6);">
                    Edit Profile
                </h1>

                <?php if (!empty($flash['error'])): ?>
                    <div class="alert alert--error" style="margin-bottom: var(--space-6);">
                        <?= htmlspecialchars($flash['error']) ?>
                    </div>
                <?php endif; ?>

                <div class="admin-table-card" style="padding: var(--space-8); max-width: 600px;">
                    <form action="/account/profile" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4); margin-bottom: var(--space-4);">
                            <div class="form-group">
                                <label for="first_name" class="form-label">First Name</label>
                                <input type="text" id="first_name" name="first_name" class="form-input" required
                                       value="<?= htmlspecialchars($user['first_name'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label for="last_name" class="form-label">Last Name</label>
                                <input type="text" id="last_name" name="last_name" class="form-input" required
                                       value="<?= htmlspecialchars($user['last_name'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-group" style="margin-bottom: var(--space-4);">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" id="email" class="form-input" disabled readonly
                                   value="<?= htmlspecialchars($user['email'] ?? '') ?>">
                            <p class="form-hint">Email address cannot be changed.</p>
                        </div>

                        <div class="form-group" style="margin-bottom: var(--space-8);">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-input"
                                   value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                        </div>

                        <button type="submit" class="btn btn--primary">Save Changes</button>
                    </form>
                </div>
            </div>
            
        </div>
    </div>
</div>

<?php require VIEWS_PATH . '/customer/layouts/footer.php'; ?>
