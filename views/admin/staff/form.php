<?php
/**
 * Admin Staff Form View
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
        <div style="margin-bottom: var(--space-4);">
            <a href="/admin/staff" style="color: var(--color-gray-600); text-decoration: none;">&larr; Back to Staff</a>
        </div>
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-6);">
            <h1 style="font-size: var(--text-2xl); font-family: var(--font-heading);">Add Staff Member</h1>
        </div>

        <?php if (!empty($flash['error'])): ?>
            <div class="alert alert--error" style="margin-bottom: var(--space-6);">
                <?= htmlspecialchars($flash['error']) ?>
            </div>
        <?php endif; ?>

        <div class="admin-table-card" style="padding: var(--space-6); max-width: 600px;">
            <form action="/admin/staff" method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4); margin-bottom: var(--space-4);">
                    <div class="form-group">
                        <label for="first_name" class="form-label">First Name *</label>
                        <input type="text" id="first_name" name="first_name" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input type="text" id="last_name" name="last_name" class="form-input">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: var(--space-4);">
                    <label for="email" class="form-label">Email Address *</label>
                    <input type="email" id="email" name="email" class="form-input" required>
                </div>

                <div class="form-group" style="margin-bottom: var(--space-4);">
                    <label for="password" class="form-label">Password *</label>
                    <input type="password" id="password" name="password" class="form-input" required minlength="8">
                </div>

                <div class="form-group" style="margin-bottom: var(--space-6);">
                    <label for="role" class="form-label">Role</label>
                    <select id="role" name="role" class="form-input">
                        <option value="manager">Manager (Standard Admin Access)</option>
                        <option value="admin">Super Admin (Full Access)</option>
                    </select>
                </div>

                <button type="submit" class="btn btn--primary">Create Staff Member</button>
            </form>
        </div>
    </div>
</main>

<?php require VIEWS_PATH . '/admin/layouts/footer.php'; ?>
