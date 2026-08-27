<?php
/**
 * Admin Category Form (Create / Edit)
 */
require VIEWS_PATH . '/admin/layouts/header.php';

$isEdit = isset($category);
$action = $isEdit ? "/admin/categories/{$category['id']}/edit" : "/admin/categories/create";
?>

<div class="admin-page-header">
    <div>
        <a href="/admin/categories" style="font-size: var(--text-sm); color: var(--color-gray-500); text-decoration: none; margin-bottom: var(--space-2); display: inline-block;">← Back to Categories</a>
        <h1 class="admin-page-title"><?= $isEdit ? 'Edit Category' : 'Add Category' ?></h1>
    </div>
</div>

<div class="admin-table-card" style="max-width: 800px; padding: var(--space-8);">
    <form action="<?= $action ?>" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
        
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
        
        <div class="form-group" style="margin-bottom: var(--space-8);">
            <label class="form-label" style="display:flex; align-items:center; gap:var(--space-2);">
                <input type="checkbox" name="is_active" value="1" <?= (!isset($category) || $category['is_active']) ? 'checked' : '' ?>>
                Active (Visible in store)
            </label>
        </div>
        
        <div style="display: flex; gap: var(--space-4);">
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
document.getElementById('slug').addEventListener('input', function() {
    this.dataset.manualEdit = 'true';
});
JS;

require VIEWS_PATH . '/admin/layouts/footer.php';
?>
