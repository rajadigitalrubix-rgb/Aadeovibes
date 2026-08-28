<?php
/**
 * Admin Collections — Create/Edit Form (shared partial included by both)
 * $mode = 'create'|'edit', $collection for edit mode, $products, $assignedIds
 */
$isEdit     = ($mode ?? 'create') === 'edit';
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
        <a href="/admin/collections" style="color:var(--color-gray-500);font-size:0.85rem;">← Back to Collections</a>
        <h1 style="font-size:var(--text-2xl);font-family:var(--font-heading);margin-top:4px;">
            <?= $isEdit ? 'Edit Collection' : 'Create New Collection' ?>
        </h1>
    </div>
</div>

<?php if (!empty($flash['error'])): ?>
    <div class="alert alert--error" style="margin-bottom:var(--space-4);"><?= htmlspecialchars($flash['error']) ?></div>
<?php endif; ?>

<form method="POST" action="<?= $isEdit ? '/admin/collections/' . $collection['id'] . '/update' : '/admin/collections/store' ?>">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:2rem;">
        <!-- Left: Basic Info -->
        <div class="admin-table-card" style="padding:var(--space-6);">
            <h3 style="margin-bottom:1.5rem;font-size:var(--text-lg);border-bottom:1px solid var(--color-gray-200);padding-bottom:0.75rem;">Collection Details</h3>

            <div class="form-group" style="margin-bottom:1rem;">
                <label class="form-label">Collection Name *</label>
                <input type="text" name="name" class="form-input" required
                       value="<?= htmlspecialchars($collection['name'] ?? '') ?>"
                       placeholder="e.g. Occasional Wear">
            </div>

            <div class="form-group" style="margin-bottom:1rem;">
                <label class="form-label">Collection Type</label>
                <select name="type" class="form-input">
                    <?php
                    $types = ['occasional_wear'=>'Occasional Wear','night_wear'=>'Night Wear','day_wear'=>'Day Wear','party_wear'=>'Party Wear','ethnic_wear'=>'Ethnic Wear','kids_wear'=>'Kids Wear','sports_wear'=>'Sports Wear'];
                    foreach ($types as $val => $label): ?>
                    <option value="<?= $val ?>" <?= ($collection['type'] ?? 'day_wear') === $val ? 'selected' : '' ?>>
                        <?= $label ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem;">
                <div class="form-group">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-input" min="0"
                           value="<?= (int)($collection['sort_order'] ?? 0) ?>">
                </div>
                <div class="form-group" style="display:flex;align-items:flex-end;padding-bottom:0.25rem;">
                    <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;">
                        <input type="checkbox" name="is_active" value="1"
                               <?= ($collection['is_active'] ?? 1) ? 'checked' : '' ?>
                               style="width:18px;height:18px;accent-color:#1B4D4D;">
                        <span style="font-weight:600;">Active (visible on site)</span>
                    </label>
                </div>
            </div>

            <div style="background:#fef9e7;border:1px solid #f0d080;border-radius:8px;padding:1rem;font-size:0.85rem;color:#92400e;">
                💡 <strong>Tip:</strong> The "Best Collection" section on the homepage shows up to 5 collections. The first collection gets the large featured card, and the next 4 appear as smaller cards.
            </div>
        </div>

        <!-- Right: Product Picker -->
        <div class="admin-table-card" style="padding:var(--space-6);">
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

    <div style="margin-top:1.5rem;display:flex;gap:1rem;">
        <button type="submit" class="btn btn--primary">
            <?= $isEdit ? '💾 Update Collection' : '✅ Create Collection' ?>
        </button>
        <a href="/admin/collections" class="btn btn--ghost">Cancel</a>
    </div>
</form>

<script>

// Count selected
function updateCount() {
    const count = document.querySelectorAll('#productPicker input[type=checkbox]:checked').length;
    document.getElementById('selectedCount').textContent = count + ' selected';
}
document.querySelectorAll('#productPicker input[type=checkbox]').forEach(function(cb) {
    cb.addEventListener('change', updateCount);
});
</script>
<?php require VIEWS_PATH . '/admin/layouts/footer.php'; ?>
