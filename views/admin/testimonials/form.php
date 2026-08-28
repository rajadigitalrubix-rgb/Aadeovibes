<?php
/**
 * Admin - Testimonial Form (Create/Edit)
 */
$isEdit = isset($testimonial);
$actionUrl = $isEdit ? "/admin/testimonials/update/{$testimonial['id']}" : "/admin/testimonials/store";

require VIEWS_PATH . '/admin/layouts/header.php';
?>

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
            <div>
                <a href="/admin/testimonials" style="color:#6b7280; text-decoration:none; font-size:0.875rem; display:inline-flex; align-items:center; gap:0.25rem; margin-bottom:0.5rem;">
                    &larr; Back to Testimonials
                </a>
                <h1 style="font-size:1.75rem; font-weight:800; color:var(--color-charcoal); margin-bottom:0.25rem;">
                    <?= $isEdit ? 'Edit Testimonial' : 'Add New Testimonial' ?>
                </h1>
            </div>
        </div>

        <div style="background:#fff; border-radius:16px; padding:2rem; box-shadow:0 2px 12px rgba(0,0,0,0.08); border:1px solid #e5e7eb; max-width:800px;">
            <form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

                <div style="display:grid; grid-template-columns:1fr; gap:1.5rem;">
                    <!-- Customer Name -->
                    <div>
                        <label for="name" class="form-label" style="display:block; margin-bottom:0.5rem; font-weight:600; color:#374151;">Customer Name <span style="color:#ef4444;">*</span></label>
                        <input type="text" id="name" name="name" class="form-control" style="width:100%; padding:0.75rem; border:1px solid #d1d5db; border-radius:8px;" value="<?= htmlspecialchars($testimonial['name'] ?? '') ?>" required>
                    </div>

                    <!-- Customer Image -->
                    <div>
                        <label for="image" class="form-label" style="display:block; margin-bottom:0.5rem; font-weight:600; color:#374151;">Customer Photo (Optional)</label>
                        <?php if ($isEdit && !empty($testimonial['image_url'])): ?>
                            <div style="margin-bottom:1rem;">
                                <img src="<?= htmlspecialchars($testimonial['image_url']) ?>" alt="Current Image" style="max-width:100px; height:100px; object-fit:cover; border-radius:50%; border:2px solid #e5e7eb;">
                            </div>
                        <?php endif; ?>
                        <input type="file" id="image" name="image" class="form-control" accept="image/*" style="width:100%; padding:0.75rem; border:1px solid #d1d5db; border-radius:8px; background:#f9fafb;">
                        <p style="font-size:0.8rem; color:#6b7280; margin-top:0.25rem;">Recommended: Square image (e.g. 200x200px)</p>
                    </div>

                    <!-- Rating -->
                    <div>
                        <label for="rating" class="form-label" style="display:block; margin-bottom:0.5rem; font-weight:600; color:#374151;">Rating (1-5) <span style="color:#ef4444;">*</span></label>
                        <input type="number" id="rating" name="rating" class="form-control" style="width:100%; padding:0.75rem; border:1px solid #d1d5db; border-radius:8px;" min="1" max="5" step="0.5" value="<?= htmlspecialchars((string)($testimonial['rating'] ?? '5')) ?>" required>
                    </div>

                    <!-- Review Text -->
                    <div>
                        <label for="review_text" class="form-label" style="display:block; margin-bottom:0.5rem; font-weight:600; color:#374151;">Review Text <span style="color:#ef4444;">*</span></label>
                        <textarea id="review_text" name="review_text" class="form-control" style="width:100%; padding:0.75rem; border:1px solid #d1d5db; border-radius:8px; min-height:120px;" required><?= htmlspecialchars($testimonial['review_text'] ?? '') ?></textarea>
                    </div>

                    <!-- Sort Order -->
                    <div>
                        <label for="sort_order" class="form-label" style="display:block; margin-bottom:0.5rem; font-weight:600; color:#374151;">Sort Order</label>
                        <input type="number" id="sort_order" name="sort_order" class="form-control" style="width:100%; padding:0.75rem; border:1px solid #d1d5db; border-radius:8px;" value="<?= htmlspecialchars((string)($testimonial['sort_order'] ?? '0')) ?>">
                        <p style="font-size:0.8rem; color:#6b7280; margin-top:0.25rem;">Lower numbers appear first.</p>
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="form-label" style="display:block; margin-bottom:0.5rem; font-weight:600; color:#374151;">Status</label>
                        <label style="display:inline-flex; align-items:center; gap:0.5rem; cursor:pointer;">
                            <input type="checkbox" name="is_active" value="1" <?= (!isset($testimonial) || $testimonial['is_active']) ? 'checked' : '' ?> style="width:1.2rem; height:1.2rem; accent-color:#1B4D4D;">
                            <span>Active (Show on homepage)</span>
                        </label>
                    </div>
                </div>

                <div style="margin-top:2rem; padding-top:1.5rem; border-top:1px solid #e5e7eb; display:flex; justify-content:flex-end; gap:1rem;">
                    <a href="/admin/testimonials" style="padding:0.75rem 1.5rem; color:#4b5563; background:#f3f4f6; border-radius:8px; text-decoration:none; font-weight:600; transition:background 0.2s;" onmouseover="this.style.background='#e5e7eb'" onmouseout="this.style.background='#f3f4f6'">Cancel</a>
                    <button type="submit" class="btn btn--primary" style="padding:0.75rem 2rem; border-radius:8px;">
                        <?= $isEdit ? 'Save Changes' : 'Create Testimonial' ?>
                    </button>
                </div>
            </form>
        </div>

    <?php require VIEWS_PATH . '/admin/layouts/footer.php'; ?>
