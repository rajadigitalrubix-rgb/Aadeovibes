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
            
            <div class="form-group" style="margin-bottom: var(--space-4);">
                <label for="short_description" class="form-label">Short Description</label>
                <textarea id="short_description" name="short_description" class="form-input" rows="3"><?= htmlspecialchars($product['short_description'] ?? '') ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" class="form-input" rows="8"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
            </div>
        </div>
        
        <div class="admin-table-card" style="padding: var(--space-6);">
            <h2 style="font-size: var(--text-lg); margin-bottom: var(--space-4);">Important Notes</h2>
            <p class="form-hint" style="margin-bottom: var(--space-4);">Enter key features or important notes (e.g., 100% Secure, Fresh Packaging). Leave empty inputs blank to ignore.</p>
            <div id="important-notes-container" style="display: flex; flex-direction: column; gap: var(--space-2);">
                <?php 
                $notes = isset($product['important_notes']) && $product['important_notes'] ? json_decode($product['important_notes'], true) : [''];
                if (!is_array($notes) || empty($notes)) $notes = [''];
                foreach ($notes as $note): 
                ?>
                <input type="text" name="important_notes[]" class="form-input" value="<?= htmlspecialchars($note) ?>" placeholder="e.g. Rich & Tangy Flavor">
                <?php endforeach; ?>
                <input type="text" name="important_notes[]" class="form-input" placeholder="e.g. Premium Quality Ingredients">
                <input type="text" name="important_notes[]" class="form-input" placeholder="e.g. Natural & Preservative-Free">
            </div>
        </div>
        
        <div class="admin-table-card" style="padding: var(--space-6);">
            <h2 style="font-size: var(--text-lg); margin-bottom: var(--space-4);">Pricing & Inventory</h2>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: var(--space-4);">
                <div class="form-group">
                    <label for="base_price" class="form-label">Base Price (₹) <span style="color:var(--color-error)">*</span></label>
                    <input type="number" step="0.01" min="0" id="base_price" name="base_price" class="form-input" required
                           value="<?= htmlspecialchars((string)($product['base_price'] ?? '')) ?>">
                </div>
                
                <div class="form-group">
                    <label for="sale_price" class="form-label">Sale Price (₹)</label>
                    <input type="number" step="0.01" min="0" id="sale_price" name="sale_price" class="form-input"
                           value="<?= htmlspecialchars((string)($product['sale_price'] ?? '')) ?>">
                    <p class="form-hint">Leaves base price crossed out.</p>
                </div>
                
                <div class="form-group">
                    <label for="cost_price" class="form-label">Cost Price (₹)</label>
                    <input type="number" step="0.01" min="0" id="cost_price" name="cost_price" class="form-input"
                           value="<?= htmlspecialchars((string)($product['cost_price'] ?? '')) ?>">
                </div>
            </div>
            
            <div class="form-group" style="margin-top: var(--space-4);">
                <label for="sku" class="form-label">SKU (Stock Keeping Unit) <span style="color:var(--color-error)">*</span></label>
                <input type="text" id="sku" name="sku" class="form-input" required
                       value="<?= htmlspecialchars($product['sku'] ?? '') ?>">
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: var(--space-4); margin-top: var(--space-4);">
                <div class="form-group">
                    <label for="weight" class="form-label">Weight (kg)</label>
                    <input type="number" step="0.01" min="0" id="weight" name="weight" class="form-input"
                           value="<?= htmlspecialchars((string)($product['weight'] ?? '')) ?>">
                </div>
                <div class="form-group">
                    <label for="tax_rate" class="form-label">Tax Rate (%)</label>
                    <input type="number" step="0.01" min="0" id="tax_rate" name="tax_rate" class="form-input"
                           value="<?= htmlspecialchars((string)($product['tax_rate'] ?? '0.00')) ?>">
                </div>
            </div>
        </div>
        
        <div class="admin-table-card" style="padding: var(--space-6);">
            <h2 style="font-size: var(--text-lg); margin-bottom: var(--space-4);">Product Details & SEO</h2>
            
            <div class="form-group" style="margin-bottom: var(--space-4);">
                <label for="material" class="form-label">Material</label>
                <input type="text" id="material" name="material" class="form-input" placeholder="e.g., 100% Cotton"
                       value="<?= htmlspecialchars($product['material'] ?? '') ?>">
            </div>
            
            <div class="form-group" style="margin-bottom: var(--space-4);">
                <label for="care_instructions" class="form-label">Care Instructions</label>
                <textarea id="care_instructions" name="care_instructions" class="form-input" rows="3" placeholder="e.g., Machine wash cold"><?= htmlspecialchars($product['care_instructions'] ?? '') ?></textarea>
            </div>
            
            <div class="form-group" style="margin-bottom: var(--space-4);">
                <label for="seo_title" class="form-label">SEO Title</label>
                <input type="text" id="seo_title" name="seo_title" class="form-input"
                       value="<?= htmlspecialchars($product['seo_title'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="seo_description" class="form-label">SEO Description</label>
                <textarea id="seo_description" name="seo_description" class="form-input" rows="3"><?= htmlspecialchars($product['seo_description'] ?? '') ?></textarea>
            </div>
        </div>
    </div>
    
    <!-- Sidebar Column -->
    <div style="display: flex; flex-direction: column; gap: var(--space-6);">
        <div class="admin-table-card" style="padding: var(--space-6);">
            <h2 style="font-size: var(--text-lg); margin-bottom: var(--space-4);">Organization</h2>
            
            <div class="form-group" style="margin-bottom: var(--space-4);">
                <label class="form-label" style="display:flex; align-items:center; gap:var(--space-2);">
                    <input type="checkbox" name="is_active" value="1" <?= (!isset($product) || ($product['status'] ?? 'draft') === 'published') ? 'checked' : '' ?>>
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
            


            <div class="form-group" style="margin-bottom: var(--space-2);">
                <label for="badge" class="form-label">Badge Text (e.g., Sale, Hot)</label>
                <input type="text" id="badge" name="badge" class="form-input"
                       value="<?= htmlspecialchars($product['badge'] ?? '') ?>">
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
