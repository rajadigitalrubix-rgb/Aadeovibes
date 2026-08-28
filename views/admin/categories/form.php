<?php
/**
 * Admin Category Form (Create / Edit)
 */
require VIEWS_PATH . '/admin/layouts/header.php';

$isEdit = isset($category);
$action = $isEdit ? "/admin/categories/{$category['id']}/edit" : "/admin/categories/create";
$assignedIds = $assignedIds ?? [];
?>

<style>
.product-picker { max-height: 450px; overflow-y: auto; border: 1px solid var(--color-gray-200); border-radius: 8px; }
.product-picker-item { display: flex; align-items: center; gap: 0.75rem; padding: 0.6rem 1rem; border-bottom: 1px solid var(--color-gray-100); cursor: pointer; }
.product-picker-item:hover { background: #f9fafb; }
.product-picker-item input[type=checkbox] { width: 16px; height: 16px; accent-color: #1B4D4D; flex-shrink: 0; }
.cat-group-label { background: #f3f4f6; padding: 0.4rem 1rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #6b7280; }
</style>

<div class="admin-page-header">
    <div>
        <a href="/admin/categories" style="font-size: var(--text-sm); color: var(--color-gray-500); text-decoration: none; margin-bottom: var(--space-2); display: inline-block;">← Back to Categories</a>
        <h1 class="admin-page-title"><?= $isEdit ? 'Edit Category' : 'Add Category' ?></h1>
    </div>
</div>

<div class="admin-table-card" style="padding: var(--space-8);">
    <form action="<?= $action ?>" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:2rem;">
            <!-- Left: Basic Info -->
            <div>
        
        <div class="form-group" style="margin-bottom: var(--space-5);">
            <label for="name" class="form-label">Category Name <span style="color:var(--color-error)">*</span></label>
            <input type="text" id="name" name="name" class="form-input" required
                   value="<?= htmlspecialchars($category['name'] ?? '') ?>"
                   onkeyup="generateSlug(this.value)">
        </div>
        
        <div class="form-group" style="margin-bottom: var(--space-5);">
            <label for="slug" class="form-label">URL Slug <span style="color:var(--color-error)">*</span></label>
            <input type="text" id="slug" name="slug" class="form-input" required
                   value="<?= htmlspecialchars($category['slug'] ?? '') ?>">
            <p class="form-hint">The URL-friendly version of the name. Must be unique.</p>
        </div>
        
        <div class="form-group" style="margin-bottom: var(--space-5);">
            <label for="parent_id" class="form-label">Parent Category</label>
            <select id="parent_id" name="parent_id" class="form-input">
                <option value="">None (Top Level)</option>
                <?php foreach ($parents as $p): ?>
                    <option value="<?= $p['id'] ?>" <?= ($category['parent_id'] ?? null) == $p['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group" style="margin-bottom: var(--space-5);">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" class="form-input" rows="4"><?= htmlspecialchars($category['description'] ?? '') ?></textarea>
        </div>
        
        <div class="form-group" style="margin-bottom: var(--space-4);">
            <label class="form-label" style="display:flex; align-items:center; gap:var(--space-2);">
                <input type="checkbox" name="is_active" value="1" <?= (!isset($category) || $category['is_active']) ? 'checked' : '' ?>>
                Active (Visible in store)
            </label>
        </div>
        
        <h3 style="font-size: var(--text-md); margin-top: var(--space-6); margin-bottom: var(--space-3);">Homepage Display</h3>
        
        <div class="form-group" style="margin-bottom: var(--space-2);">
            <label class="form-label" style="display:flex; align-items:center; gap:var(--space-2);">
                <input type="checkbox" name="show_in_collections" value="1" <?= (isset($category) && $category['show_in_collections']) ? 'checked' : '' ?>>
                Show in "Shop By Collection" section
            </label>
        </div>
        
        <div class="form-group" style="margin-bottom: var(--space-2);">
            <label class="form-label" style="display:flex; align-items:center; gap:var(--space-2);">
                <input type="checkbox" name="show_in_offers" value="1" <?= (isset($category) && $category['show_in_offers']) ? 'checked' : '' ?>>
                Show in "Current Offers" section
            </label>
        </div>
        
        <div class="form-group" style="margin-bottom: var(--space-8);">
            <label class="form-label" style="display:flex; align-items:center; gap:var(--space-2);">
                <input type="checkbox" name="show_in_best_sellers" value="1" <?= (isset($category) && $category['show_in_best_sellers']) ? 'checked' : '' ?>>
                Show in "Best Sellers" section
            </label>
        </div>
        
            </div>
            
            <!-- Right: Product Picker -->
            <div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;border-bottom:1px solid var(--color-gray-200);padding-bottom:0.75rem;">
                    <h3 style="font-size:var(--text-lg);">Assign Products</h3>
                    <span id="selectedCount" style="background:#1B4D4D;color:#fff;border-radius:50px;padding:2px 10px;font-size:0.8rem;font-weight:700;">
                        <?= count($assignedIds) ?> selected
                    </span>
                </div>

                <div class="product-picker" id="productPicker">
                    <?php foreach ($products ?? [] as $p): ?>
                    <label class="product-picker-item">
                        <input type="checkbox" name="product_ids[]" value="<?= $p['id'] ?>"
                               <?= in_array($p['id'], $assignedIds) ? 'checked' : '' ?>>
                        <span><?= htmlspecialchars($p['name']) ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <div style="display: flex; gap: var(--space-4); margin-top: 2rem;">
            <button type="submit" class="btn btn--primary"><?= $isEdit ? 'Save Changes' : 'Create Category' ?></button>
            <a href="/admin/categories" class="btn btn--outline">Cancel</a>
        </div>
    </form>
</div>

<?php
$inlineJs = <<<JS
function generateSlug(text) {
    // Only auto-generate if we are creating new, or slug is empty
    const slugInput = document.getElementById('slug');
    if (!slugInput.dataset.manualEdit) {
        slugInput.value = text.toLowerCase()
            .replace(/[^\w ]+/g, '')
            .replace(/ +/g, '-');
    }
}
function updateCount() {
    const count = document.querySelectorAll('#productPicker input[type=checkbox]:checked').length;
    document.getElementById('selectedCount').textContent = count + ' selected';
}
document.querySelectorAll('#productPicker input[type=checkbox]').forEach(function(cb) {
    cb.addEventListener('change', updateCount);
});
document.getElementById('slug').addEventListener('input', function() {
    this.dataset.manualEdit = 'true';
});
JS;

require VIEWS_PATH . '/admin/layouts/footer.php';
?>
