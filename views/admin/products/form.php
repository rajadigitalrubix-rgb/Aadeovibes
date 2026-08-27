<?php
/**
 * Admin Product Form (Create / Edit)
 */
require VIEWS_PATH . '/admin/layouts/header.php';

$isEdit = isset($product);
$action = $isEdit ? "/admin/products/{$product['id']}/edit" : "/admin/products/create";
?>

<div class="admin-page-header">
    <div>
        <a href="/admin/products" style="font-size: var(--text-sm); color: var(--color-gray-500); text-decoration: none; margin-bottom: var(--space-2); display: inline-block;">← Back to Products</a>
        <h1 class="admin-page-title"><?= $isEdit ? 'Edit Product' : 'Add Product' ?></h1>
    </div>
</div>

<form action="<?= $action ?>" method="POST" class="product-form-layout" style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--space-6); align-items: start;">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
    
    <!-- Main Column -->
    <div style="display: flex; flex-direction: column; gap: var(--space-6);">
        <div class="admin-table-card" style="padding: var(--space-6);">
            <h2 style="font-size: var(--text-lg); margin-bottom: var(--space-4);">Basic Information</h2>
            
            <div class="form-group" style="margin-bottom: var(--space-4);">
                <label for="name" class="form-label">Product Name <span style="color:var(--color-error)">*</span></label>
                <input type="text" id="name" name="name" class="form-input" required
                       value="<?= htmlspecialchars($product['name'] ?? '') ?>"
                       onkeyup="generateSlug(this.value)">
            </div>
            
            <div class="form-group" style="margin-bottom: var(--space-4);">
                <label for="slug" class="form-label">URL Slug <span style="color:var(--color-error)">*</span></label>
                <input type="text" id="slug" name="slug" class="form-input" required
                       value="<?= htmlspecialchars($product['slug'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" class="form-input" rows="8"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
            </div>
        </div>
        
        <div class="admin-table-card" style="padding: var(--space-6);">
            <h2 style="font-size: var(--text-lg); margin-bottom: var(--space-4);">Pricing & Inventory</h2>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4);">
                <div class="form-group">
                    <label for="price" class="form-label">Price (₹) <span style="color:var(--color-error)">*</span></label>
                    <input type="number" step="0.01" min="0" id="price" name="price" class="form-input" required
                           value="<?= htmlspecialchars((string)($product['price'] ?? '')) ?>">
                </div>
                
                <div class="form-group">
                    <label for="compare_at_price" class="form-label">Compare at Price (₹)</label>
                    <input type="number" step="0.01" min="0" id="compare_at_price" name="compare_at_price" class="form-input"
                           value="<?= htmlspecialchars((string)($product['compare_at_price'] ?? '')) ?>">
                    <p class="form-hint">To show a crossed-out original price.</p>
                </div>
            </div>
            
            <div class="form-group" style="margin-top: var(--space-4);">
                <label for="sku" class="form-label">SKU (Stock Keeping Unit) <span style="color:var(--color-error)">*</span></label>
                <input type="text" id="sku" name="sku" class="form-input" required
                       value="<?= htmlspecialchars($product['sku'] ?? '') ?>">
            </div>
        </div>
    </div>
    
    <!-- Sidebar Column -->
    <div style="display: flex; flex-direction: column; gap: var(--space-6);">
        <div class="admin-table-card" style="padding: var(--space-6);">
            <h2 style="font-size: var(--text-lg); margin-bottom: var(--space-4);">Organization</h2>
            
            <div class="form-group" style="margin-bottom: var(--space-4);">
                <label class="form-label" style="display:flex; align-items:center; gap:var(--space-2);">
                    <input type="checkbox" name="is_active" value="1" <?= (!isset($product) || $product['is_active']) ? 'checked' : '' ?>>
                    Active (Visible in store)
                </label>
            </div>
            
            <div class="form-group" style="margin-bottom: var(--space-4);">
                <label for="category_id" class="form-label">Category</label>
                <select id="category_id" name="category_id" class="form-input">
                    <option value="">None</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($product['category_id'] ?? null) == $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="brand_id" class="form-label">Brand</label>
                <select id="brand_id" name="brand_id" class="form-input">
                    <option value="">None</option>
                    <?php foreach ($brands as $brand): ?>
                        <option value="<?= $brand['id'] ?>" <?= ($product['brand_id'] ?? null) == $brand['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($brand['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        
        <div class="admin-table-card" style="padding: var(--space-6);">
            <button type="submit" class="btn btn--primary btn--full" style="margin-bottom: var(--space-3);"><?= $isEdit ? 'Save Product' : 'Create Product' ?></button>
            <a href="/admin/products" class="btn btn--outline btn--full">Discard</a>
        </div>
    </div>
</form>

<?php
$inlineJs = <<<JS
function generateSlug(text) {
    const slugInput = document.getElementById('slug');
    if (!slugInput.dataset.manualEdit) {
        slugInput.value = text.toLowerCase()
            .replace(/[^\w ]+/g, '')
            .replace(/ +/g, '-');
    }
}
document.getElementById('slug').addEventListener('input', function() {
    this.dataset.manualEdit = 'true';
});
JS;

require VIEWS_PATH . '/admin/layouts/footer.php';
?>
