<?php
/**
 * Customer Account Dashboard View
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
            <aside style="background: linear-gradient(145deg, #ffffff, var(--color-gray-50)); padding: var(--space-6); border-radius: var(--radius-lg); box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 1px solid rgba(0,0,0,0.05);">
                <div style="text-align: center; margin-bottom: var(--space-6); padding-bottom: var(--space-4); border-bottom: 1px solid var(--color-gray-100);">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--color-charcoal), #434343); color: var(--color-white); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: var(--weight-bold); margin: 0 auto var(--space-4); box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                        <?= strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1)) ?>
                    </div>
                    <h2 style="font-size: var(--text-xl); font-weight: var(--weight-bold); margin-bottom: 4px;"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></h2>
                    <p style="font-size: var(--text-sm); color: var(--color-gray-500);"><?= htmlspecialchars($user['email']) ?></p>
                </div>
                
                <nav style="display: flex; flex-direction: column; gap: 8px;">
                    <a href="/account" style="padding: 12px 16px; background: var(--color-charcoal); border-radius: var(--radius-md); font-weight: var(--weight-medium); color: white; text-decoration: none; box-shadow: 0 4px 10px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 12px; transition: all 0.3s ease;">
                        <span style="opacity: 0.8;">📊</span> Dashboard
                    </a>
                    <a href="/account/profile" style="padding: 12px 16px; border-radius: var(--radius-md); color: var(--color-gray-700); text-decoration: none; font-weight: 500; display: flex; align-items: center; gap: 12px; transition: all 0.3s ease;" onmouseover="this.style.background='var(--color-gray-100)'" onmouseout="this.style.background='transparent'">
                        <span style="opacity: 0.5;">👤</span> Edit Profile
                    </a>
                    <a href="/account/addresses" style="padding: 12px 16px; border-radius: var(--radius-md); color: var(--color-gray-700); text-decoration: none; font-weight: 500; display: flex; align-items: center; gap: 12px; transition: all 0.3s ease;" onmouseover="this.style.background='var(--color-gray-100)'" onmouseout="this.style.background='transparent'">
                        <span style="opacity: 0.5;">📍</span> Addresses
                    </a>
                    <a href="/orders" style="padding: 12px 16px; border-radius: var(--radius-md); color: var(--color-gray-700); text-decoration: none; font-weight: 500; display: flex; align-items: center; gap: 12px; transition: all 0.3s ease;" onmouseover="this.style.background='var(--color-gray-100)'" onmouseout="this.style.background='transparent'">
                        <span style="opacity: 0.5;">📦</span> My Orders
                    </a>
                    <a href="/wishlist" style="padding: 12px 16px; border-radius: var(--radius-md); color: var(--color-gray-700); text-decoration: none; font-weight: 500; display: flex; align-items: center; gap: 12px; transition: all 0.3s ease;" onmouseover="this.style.background='var(--color-gray-100)'" onmouseout="this.style.background='transparent'">
                        <span style="opacity: 0.5;">❤️</span> Wishlist
                    </a>
                    
                    <div style="height: 1px; background: var(--color-gray-200); margin: var(--space-2) 0;"></div>
                    
                    <form action="/logout" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                        <button type="submit" style="width: 100%; text-align: left; padding: 12px 16px; background: none; border: none; color: var(--color-error); cursor: pointer; font-family: inherit; font-size: inherit; font-weight: 500; display: flex; align-items: center; gap: 12px; border-radius: var(--radius-md); transition: all 0.3s ease;" onmouseover="this.style.background='#fff1f2'" onmouseout="this.style.background='transparent'">
                            <span style="opacity: 0.8;">🚪</span> Log Out
                        </button>
                    </form>
                </nav>
            </aside>

            <!-- Main Content -->
            <div style="background: white; border-radius: var(--radius-lg); padding: var(--space-8); box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 1px solid rgba(0,0,0,0.05);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-8); border-bottom: 1px solid var(--color-gray-100); padding-bottom: var(--space-4);">
                    <h1 style="font-family: var(--font-heading); font-size: var(--text-2xl); margin: 0; color: var(--color-charcoal);">
                        Welcome back, <?= htmlspecialchars($user['first_name']) ?>!
                    </h1>
                </div>

                <?php if (!empty($flash['success'])): ?>
                    <div class="alert alert--success" style="margin-bottom: var(--space-6);">
                        <?= htmlspecialchars($flash['success']) ?>
                    </div>
                <?php endif; ?>

                <div class="admin-table-card" style="margin-bottom: var(--space-8);">
                    <div style="padding: var(--space-6); border-bottom: 1px solid var(--color-gray-200); display: flex; justify-content: space-between; align-items: center;">
                        <h3 style="font-size: var(--text-lg); margin: 0;">Recent Orders</h3>
                        <a href="#" style="font-size: var(--text-sm); color: var(--color-charcoal); text-decoration: underline;">View All</a>
                    </div>
                    
                    <?php if (empty($orders)): ?>
                        <div class="empty-state" style="padding: var(--space-8) 0;">
                            <div class="empty-state__icon">🛍️</div>
                            <div class="empty-state__title">No orders yet</div>
                            <p class="empty-state__description">You haven't placed any orders yet.</p>
                            <a href="/shop" class="btn btn--outline" style="margin-top: var(--space-4);">Start Shopping</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Total</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                        <tr style="transition: background-color 0.2s ease;" onmouseover="this.style.backgroundColor='var(--color-gray-50)'" onmouseout="this.style.backgroundColor='transparent'">
                                            <td style="font-weight: 600; padding: 16px;">
                                                <a href="/orders/<?= $order['id'] ?>" style="color: var(--color-charcoal); text-decoration: none;">#<?= htmlspecialchars($order['order_number']) ?></a>
                                            </td>
                                            <td style="color: var(--color-gray-600); padding: 16px;"><?= date('M j, Y', strtotime($order['created_at'])) ?></td>
                                            <td style="padding: 16px;">
                                                <?php
                                                $statusClass = match($order['status']) {
                                                    'completed'  => 'status-badge--success',
                                                    'processing' => 'status-badge--info',
                                                    'pending'    => 'status-badge--warning',
                                                    'cancelled'  => 'status-badge--error',
                                                    default      => 'status-badge--neutral'
                                                };
                                                ?>
                                                <span class="status-badge <?= $statusClass ?>" style="font-size: 0.75rem; padding: 4px 10px; border-radius: 9999px;">
                                                    <?= ucfirst(htmlspecialchars($order['status'])) ?>
                                                </span>
                                            </td>
                                            <td style="font-weight: 600; color: var(--color-charcoal); padding: 16px;">₹<?= number_format((float)$order['total_amount'], 2) ?></td>
                                            <td style="text-align: right; padding: 16px;">
                                                <a href="/orders/<?= $order['id'] ?>" class="btn btn--outline btn--sm" style="border-radius: var(--radius-full);">View Details</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
        </div>
    </div>
</div>

<?php require VIEWS_PATH . '/customer/layouts/footer.php'; ?>
