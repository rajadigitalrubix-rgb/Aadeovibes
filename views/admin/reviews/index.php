<?php
/**
 * Admin Reviews List View
 */
require VIEWS_PATH . '/admin/layouts/header.php';
require VIEWS_PATH . '/admin/layouts/sidebar.php';
?>

<main class="admin-main">
    <header class="admin-topbar">
        <div class="admin-topbar__search">
            <input type="search" placeholder="Search reviews..." class="form-input">
        </div>
        <div class="admin-topbar__actions">
            <span>Admin</span>
        </div>
    </header>

    <div class="admin-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-6);">
            <h1 style="font-size: var(--text-2xl); font-family: var(--font-heading);">Product Reviews</h1>
        </div>

        <?php if (!empty($flash['success'])): ?>
            <div class="alert alert--success" style="margin-bottom: var(--space-6);">
                <?= htmlspecialchars($flash['success']) ?>
            </div>
        <?php endif; ?>

        <div class="admin-table-card">
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Customer</th>
                            <th>Rating</th>
                            <th>Comment</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reviews as $review): ?>
                            <tr>
                                <td style="font-weight: 500;">
                                    <?= htmlspecialchars($review['product_name']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($review['first_name'] . ' ' . $review['last_name']) ?>
                                </td>
                                <td>
                                    <?= str_repeat('★', (int)$review['rating']) ?><?= str_repeat('☆', 5 - (int)$review['rating']) ?>
                                </td>
                                <td style="max-width: 250px;">
                                    <strong><?= htmlspecialchars($review['title']) ?></strong><br>
                                    <span style="font-size: var(--text-sm); color: var(--color-gray-600);"><?= htmlspecialchars($review['comment']) ?></span>
                                </td>
                                <td>
                                    <?php
                                    $statusClass = match($review['status']) {
                                        'approved' => 'status-badge--success',
                                        'rejected' => 'status-badge--error',
                                        default    => 'status-badge--warning'
                                    };
                                    ?>
                                    <span class="status-badge <?= $statusClass ?>">
                                        <?= htmlspecialchars($review['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($review['status'] === 'pending'): ?>
                                        <div style="display: flex; gap: var(--space-2);">
                                            <form action="/admin/reviews/<?= $review['id'] ?>/approve" method="POST">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                                <button type="submit" class="btn btn--sm btn--primary">Approve</button>
                                            </form>
                                            <form action="/admin/reviews/<?= $review['id'] ?>/reject" method="POST">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                                <button type="submit" class="btn btn--sm btn--outline" style="color: var(--color-error); border-color: var(--color-error);">Reject</button>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($reviews)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: var(--space-8); color: var(--color-gray-500);">
                                    No reviews found.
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
