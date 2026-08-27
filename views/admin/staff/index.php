<?php
/**
 * Admin Staff List View
 */
require VIEWS_PATH . '/admin/layouts/header.php';
require VIEWS_PATH . '/admin/layouts/sidebar.php';
?>

<main class="admin-main">
    <header class="admin-topbar">
        <div class="admin-topbar__search">
            <!-- Search placeholder -->
        </div>
        <div class="admin-topbar__actions">
            <span>Admin</span>
        </div>
    </header>

    <div class="admin-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-6);">
            <h1 style="font-size: var(--text-2xl); font-family: var(--font-heading);">Staff & Roles</h1>
            <a href="/admin/staff/create" class="btn btn--primary">Add Staff Member</a>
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

        <div class="admin-table-card">
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Added On</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($staff as $member): ?>
                            <tr>
                                <td style="font-weight: 500;">
                                    <?= htmlspecialchars($member['first_name'] . ' ' . $member['last_name']) ?>
                                    <?php if ((int)$member['id'] === (int)($_SESSION['user_id'] ?? 0)): ?>
                                        <span class="status-badge" style="margin-left: 8px; font-size: 0.7em;">You</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($member['email']) ?></td>
                                <td>
                                    <?php if ($member['role'] === 'admin'): ?>
                                        <span class="status-badge status-badge--success">Admin</span>
                                    <?php else: ?>
                                        <span class="status-badge status-badge--warning">Manager</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('M j, Y', strtotime($member['created_at'])) ?></td>
                                <td>
                                    <?php if ((int)$member['id'] !== (int)($_SESSION['user_id'] ?? 0)): ?>
                                        <form action="/admin/staff/<?= $member['id'] ?>/delete" method="POST" onsubmit="return confirm('Remove this staff member?');">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                            <button type="submit" class="btn btn--sm btn--outline" style="color: var(--color-error); border-color: var(--color-error);">Remove</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($staff)): ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: var(--space-8); color: var(--color-gray-500);">
                                    No staff members found.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php require VIEWS_PATH . '/admin/layouts/footer.php'; ?>
