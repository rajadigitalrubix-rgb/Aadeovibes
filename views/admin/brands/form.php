<?php
/**
 * Admin Brand Form (Create / Edit)
 */
require VIEWS_PATH . '/admin/layouts/header.php';

$isEdit = isset($brand);
$action = $isEdit ? "/admin/brands/{$brand['id']}/edit" : "/admin/brands/create";
?>

<div class="admin-page-header">
    <div>
        <a href="/admin/brands" style="font-size: var(--text-sm); color: var(--color-gray-500); text-decoration: none; margin-bottom: var(--space-2); display: inline-block;">← Back to Brands</a>
        <h1 class="admin-page-title"><?= $isEdit ? 'Edit Brand' : 'Add Brand' ?></h1>
    </div>
</div>

<div class="admin-table-card" style="max-width: 800px; padding: var(--space-8);">
    <form action="<?= $action ?>" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
        
        <div class="form-group" style="margin-bottom: var(--space-5);">
            <label for="name" class="form-label">Brand Name <span style="color:var(--color-error)">*</span></label>
            <input type="text" id="name" name="name" class="form-input" required
                   value="<?= htmlspecialchars($brand['name'] ?? '') ?>"
                   onkeyup="generateSlug(this.value)">
        </div>
        
        <div class="form-group" style="margin-bottom: var(--space-5);">
            <label for="slug" class="form-label">URL Slug <span style="color:var(--color-error)">*</span></label>
            <input type="text" id="slug" name="slug" class="form-input" required
                   value="<?= htmlspecialchars($brand['slug'] ?? '') ?>">
            <p class="form-hint">The URL-friendly version of the name. Must be unique.</p>
        </div>
        
        <div class="form-group" style="margin-bottom: var(--space-5);">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" class="form-input" rows="4"><?= htmlspecialchars($brand['description'] ?? '') ?></textarea>
        </div>
        
        <div class="form-group" style="margin-bottom: var(--space-8);">
            <label class="form-label" style="display:flex; align-items:center; gap:var(--space-2);">
                <input type="checkbox" name="is_active" value="1" <?= (!isset($brand) || $brand['is_active']) ? 'checked' : '' ?>>
                Active (Visible in store)
            </label>
        </div>
        
        <div style="display: flex; gap: var(--space-4);">
            <button type="submit" class="btn btn--primary"><?= $isEdit ? 'Save Changes' : 'Create Brand' ?></button>
            <a href="/admin/brands" class="btn btn--outline">Cancel</a>
        </div>
    </form>
</div>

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
