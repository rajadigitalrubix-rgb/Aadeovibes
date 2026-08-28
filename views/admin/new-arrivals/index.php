<?php
/**
 * Admin New Arrivals
 */
require VIEWS_PATH . '/admin/layouts/header.php';
$assignedIds = $assignedIds ?? [];
?>
<style>
.product-picker { max-height: 500px; overflow-y: auto; border: 1px solid var(--color-gray-200); border-radius: 8px; background: #fff; }
.product-picker-item { display: flex; align-items: center; gap: 0.75rem; padding: 0.6rem 1rem; border-bottom: 1px solid var(--color-gray-100); cursor: pointer; }
.product-picker-item:hover { background: #f9fafb; }
.product-picker-item input[type=checkbox] { width: 16px; height: 16px; accent-color: #1B4D4D; flex-shrink: 0; }
.cat-group-label { background: #f3f4f6; padding: 0.4rem 1rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #6b7280; }
</style>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:var(--space-6);">
    <h1 style="font-size:var(--text-2xl);font-family:var(--font-heading);margin-top:4px;">
        Manage New Arrivals
    </h1>
</div>

<?php if (!empty($flash['error'])): ?>
    <div class="alert alert--error" style="margin-bottom:var(--space-4);"><?= htmlspecialchars($flash['error']) ?></div>
<?php endif; ?>
<?php if (!empty($flash['success'])): ?>
    <div class="alert alert--success" style="margin-bottom:var(--space-4);"><?= htmlspecialchars($flash['success']) ?></div>
<?php endif; ?>

<form method="POST" action="/admin/new-arrivals/store">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

    <div class="admin-table-card" style="padding:var(--space-6); max-width: 800px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;border-bottom:1px solid var(--color-gray-200);padding-bottom:0.75rem;">
            <h3 style="font-size:var(--text-lg);">Select Products to feature as New Arrivals</h3>
            <span id="selectedCount" style="background:#1B4D4D;color:#fff;border-radius:50px;padding:2px 10px;font-size:0.8rem;font-weight:700;">
                <?= count($assignedIds) ?> selected
            </span>
        </div>

        <div class="product-picker" id="productPicker">
            <?php foreach ($products as $p): ?>
            <label class="product-picker-item">
                <input type="checkbox" name="product_ids[]" value="<?= $p['id'] ?>"
                       <?= in_array($p['id'], $assignedIds) ? 'checked' : '' ?>>
                <span><?= htmlspecialchars($p['name']) ?></span>
            </label>
            <?php endforeach; ?>
        </div>

        <div style="margin-top:2rem;display:flex;gap:1rem;">
            <button type="submit" class="btn btn--primary">
                💾 Save New Arrivals
            </button>
        </div>
    </div>
</form>

<script>
function updateCount() {
    const count = document.querySelectorAll('#productPicker input[type=checkbox]:checked').length;
    document.getElementById('selectedCount').textContent = count + ' selected';
}
document.querySelectorAll('#productPicker input[type=checkbox]').forEach(function(cb) {
    cb.addEventListener('change', updateCount);
});
</script>
<?php require VIEWS_PATH . '/admin/layouts/footer.php'; ?>
