<?php
/**
 * Admin Reports View
 */
require VIEWS_PATH . '/admin/layouts/header.php';
require VIEWS_PATH . '/admin/layouts/sidebar.php';

$monthNames = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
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
            <h1 style="font-size: var(--text-2xl); font-family: var(--font-heading);">Reports & Analytics (<?= $currentYear ?>)</h1>
        </div>

        <div style="display: grid; grid-template-columns: 1fr; gap: var(--space-6); margin-bottom: var(--space-8);">
            <!-- Monthly Sales Table -->
            <div class="admin-table-card">
                <div style="padding: var(--space-4); border-bottom: 1px solid var(--color-gray-200);">
                    <h2 style="font-size: var(--text-lg); font-weight: bold;">Monthly Sales</h2>
                </div>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th>Total Orders</th>
                                <th>Total Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($salesData as $data): ?>
                                <tr>
                                    <td style="font-weight: 500;"><?= $monthNames[(int)$data['month']] ?></td>
                                    <td><?= (int)$data['total_orders'] ?></td>
                                    <td style="color: var(--color-success); font-weight: bold;">₹<?= number_format((float)$data['total_revenue'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($salesData)): ?>
                                <tr>
                                    <td colspan="3" style="text-align: center; padding: var(--space-8); color: var(--color-gray-500);">
                                        No sales data available for this year.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Top Selling Products -->
            <div class="admin-table-card">
                <div style="padding: var(--space-4); border-bottom: 1px solid var(--color-gray-200);">
                    <h2 style="font-size: var(--text-lg); font-weight: bold;">Top Selling Products</h2>
                </div>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Units Sold</th>
                                <th>Revenue Generated</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topProducts as $product): ?>
                                <tr>
                                    <td style="font-weight: 500;"><?= htmlspecialchars($product['name']) ?></td>
                                    <td><?= (int)$product['units_sold'] ?></td>
                                    <td>₹<?= number_format((float)$product['revenue'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($topProducts)): ?>
                                <tr>
                                    <td colspan="3" style="text-align: center; padding: var(--space-8); color: var(--color-gray-500);">
                                        No product sales data available.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require VIEWS_PATH . '/admin/layouts/footer.php'; ?>
