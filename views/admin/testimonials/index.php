<?php
/**
 * Admin - Testimonials Index
 */
require VIEWS_PATH . '/admin/layouts/header.php';
?>


        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
            <div>
                <h1 style="font-size:1.75rem; font-weight:800; color:var(--color-charcoal); margin-bottom:0.25rem;">Testimonials</h1>
                <p style="color:#6b7280; font-size:0.9rem;">Manage customer reviews displayed on the homepage.</p>
            </div>
            <a href="/admin/testimonials/create" class="btn btn--primary" style="display:inline-flex; align-items:center; gap:0.5rem;">
                + Add New Testimonial
            </a>
        </div>

        

        <?php if (empty($testimonials)): ?>
        <div style="text-align:center; padding:5rem 2rem; background:#f9fafb; border-radius:20px; border:2px dashed #d1d5db;">
            <div style="font-size:4rem; margin-bottom:1rem;">💬</div>
            <h3 style="font-size:1.3rem; font-weight:700; color:#374151; margin-bottom:0.5rem;">No Testimonials Yet</h3>
            <p style="color:#6b7280; margin-bottom:1.5rem;">Add your first customer review to build trust!</p>
            <a href="/admin/testimonials/create" class="btn btn--primary">+ Create First Testimonial</a>
        </div>
        <?php else: ?>
        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(320px, 1fr)); gap:1.5rem;">
            <?php foreach ($testimonials as $testimonial): ?>
            <div style="background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 2px 12px rgba(0,0,0,0.08); border:1px solid #e5e7eb; transition:box-shadow 0.2s;" onmouseover="this.style.boxShadow='0 8px 30px rgba(0,0,0,0.12)'" onmouseout="this.style.boxShadow='0 2px 12px rgba(0,0,0,0.08)'">
                
                <div style="padding:1.25rem; display:flex; align-items:flex-start; gap:1rem;">
                    <div style="width:64px; height:64px; border-radius:50%; overflow:hidden; background:#f3f4f6; flex-shrink:0;">
                        <?php if ($testimonial['image_url']): ?>
                        <img src="<?= htmlspecialchars($testimonial['image_url']) ?>" alt="<?= htmlspecialchars($testimonial['name']) ?>" style="width:100%; height:100%; object-fit:cover;">
                        <?php else: ?>
                        <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; font-size:1.5rem; color:#9ca3af; font-weight:bold;">
                            <?= strtoupper(substr($testimonial['name'], 0, 1)) ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h4 style="margin:0 0 0.25rem 0; font-size:1.1rem; color:#1f2937;"><?= htmlspecialchars($testimonial['name']) ?></h4>
                        <div style="color:#f59e0b; font-size:0.9rem; margin-bottom:0.5rem;">
                            <?php for ($i=1; $i<=5; $i++): ?>
                                <?= $i <= $testimonial['rating'] ? '★' : '☆' ?>
                            <?php endfor; ?>
                        </div>
                        <p style="margin:0; font-size:0.875rem; color:#4b5563; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden;">
                            "<?= htmlspecialchars($testimonial['review_text']) ?>"
                        </p>
                    </div>
                </div>

                <div style="padding:0 1.25rem 1.25rem 1.25rem;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem; padding-top:1rem; border-top:1px solid #e5e7eb;">
                        <div style="font-size:0.8rem; color:#6b7280;">Order: #<?= $testimonial['sort_order'] ?></div>
                        <div>
                            <?php if ($testimonial['is_active']): ?>
                            <span style="background:#d1fae5; color:#065f46; font-size:0.75rem; font-weight:700; padding:0.25rem 0.5rem; border-radius:4px;">Active</span>
                            <?php else: ?>
                            <span style="background:#f3f4f6; color:#4b5563; font-size:0.75rem; font-weight:700; padding:0.25rem 0.5rem; border-radius:4px;">Inactive</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div style="display:flex; gap:0.75rem;">
                        <a href="/admin/testimonials/edit/<?= $testimonial['id'] ?>" style="flex:1; text-align:center; padding:0.6rem; background:#1B4D4D; color:#fff; border-radius:8px; font-weight:600; font-size:0.875rem; text-decoration:none;">
                            Edit
                        </a>
                        <form action="/admin/testimonials/delete/<?= $testimonial['id'] ?>" method="POST" onsubmit="return confirm('Delete this testimonial?')" style="flex:0 0 auto;">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                            <button type="submit" style="padding:0.6rem 1rem; background:#fee2e2; color:#991b1b; border:none; border-radius:8px; font-weight:600; font-size:0.875rem; cursor:pointer;">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

    <?php require VIEWS_PATH . '/admin/layouts/footer.php'; ?>
