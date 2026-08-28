<?php
/**
 * Admin Current Offers — Create/Edit Form
 */
$isEdit = ($mode ?? 'create') === 'edit';
$offer  = $offer ?? [];
$assignedIds = $assignedIds ?? [];
require VIEWS_PATH . '/admin/layouts/header.php';
?>
<style>
.product-picker { max-height: 450px; overflow-y: auto; border: 1px solid var(--color-gray-200); border-radius: 8px; }
.product-picker-item { display: flex; align-items: center; gap: 0.75rem; padding: 0.6rem 1rem; border-bottom: 1px solid var(--color-gray-100); cursor: pointer; }
.product-picker-item:hover { background: #f9fafb; }
.product-picker-item input[type=checkbox] { width: 16px; height: 16px; accent-color: #1B4D4D; flex-shrink: 0; }
.cat-group-label { background: #f3f4f6; padding: 0.4rem 1rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #6b7280; }
</style>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:var(--space-6);">
    <div>
        <a href="/admin/current-offers" style="color:var(--color-gray-500);font-size:0.85rem;">← Back to Offers</a>
        <h1 style="font-size:var(--text-2xl);font-family:var(--font-heading);margin-top:4px;">
            <?= $isEdit ? 'Edit Offer' : 'Add New Offer' ?>
        </h1>
    </div>
</div>

<?php if (!empty($flash['error'])): ?>
    <div class="alert alert--error" style="margin-bottom:var(--space-4);"><?= htmlspecialchars($flash['error']) ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data"
      action="<?= $isEdit ? '/admin/current-offers/' . $offer['id'] . '/update' : '/admin/current-offers/store' ?>">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

    <div class="admin-table-card" style="padding:var(--space-6);">
        <div class="form-group" style="margin-bottom:1rem;">
            <label class="form-label">Offer Title *</label>
            <input type="text" name="title" class="form-input" required
                   value="<?= htmlspecialchars($offer['title'] ?? '') ?>"
                   placeholder="e.g. Women's Ethnic — Festive Sale">
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem;">
            <div class="form-group">
                <label class="form-label">Discount Text</label>
                <input type="text" name="discount_text" class="form-input"
                       value="<?= htmlspecialchars($offer['discount_text'] ?? 'Up to 40% OFF') ?>"
                       placeholder="e.g. Up to 50% OFF">
            </div>
            <div class="form-group">
                <label class="form-label">Link URL</label>
                <input type="text" name="link" class="form-input"
                       value="<?= htmlspecialchars($offer['link'] ?? '') ?>"
                       placeholder="/category/women">
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem;">
            <div class="form-group">
                <label class="form-label">Category (optional)</label>
                <select name="category_id" class="form-input">
                    <option value="">— None —</option>
                    <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= ($offer['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group" style="grid-column: 1 / -1; margin-top: 1rem;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;border-bottom:1px solid var(--color-gray-200);padding-bottom:0.75rem;">
                    <h3 style="font-size:var(--text-lg);">Select Products</h3>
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
            </div>
        </div>

        <div class="form-group" style="margin-bottom:1rem;">
            <label class="form-label">Offer Image</label>
            <?php if (!empty($offer['image'])): ?>
                <div style="margin-bottom:0.5rem;">
                    <img src="<?= htmlspecialchars($offer['image']) ?>" style="height:100px;border-radius:8px;object-fit:cover;">
                    <p style="font-size:0.8rem;color:#6b7280;margin-top:4px;">Current image. Upload new to replace.</p>
                </div>
            <?php endif; ?>
            <input type="file" name="image" class="form-input" accept="image/*">
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
            <div class="form-group">
                <label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" class="form-input" min="0"
                       value="<?= (int)($offer['sort_order'] ?? 0) ?>">
            </div>
            <div class="form-group" style="display:flex;align-items:flex-end;padding-bottom:0.25rem;">
                <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;">
                    <input type="checkbox" name="is_active" value="1"
                           <?= ($offer['is_active'] ?? 1) ? 'checked' : '' ?>
                           style="width:18px;height:18px;accent-color:#1B4D4D;">
                    <span style="font-weight:600;">Active (show on homepage)</span>
                </label>
            </div>
        </div>
    </div>

    <div style="margin-top:1.5rem;display:flex;gap:1rem;">
        <button type="submit" class="btn btn--primary">
            <?= $isEdit ? '💾 Update Offer' : '✅ Create Offer' ?>
        </button>
        <a href="/admin/current-offers" class="btn btn--ghost">Cancel</a>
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
