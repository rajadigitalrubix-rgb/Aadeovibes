<?php
/**
 * Admin - Sliders Index
 */
require VIEWS_PATH . '/admin/layouts/header.php';
require VIEWS_PATH . '/admin/layouts/sidebar.php';
?>

<main class="admin-main">
    <header class="admin-topbar">
        <div class="admin-topbar__search"></div>
        <div class="admin-topbar__actions"><span>Admin</span></div>
    </header>

    <div class="admin-content">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
            <div>
                <h1 style="font-size:1.75rem; font-weight:800; color:var(--color-charcoal); margin-bottom:0.25rem;">Hero Sliders</h1>
                <p style="color:#6b7280; font-size:0.9rem;">Manage homepage hero banner slides. Drag to reorder (coming soon).</p>
            </div>
            <a href="/admin/sliders/create" class="btn btn--primary" style="display:inline-flex; align-items:center; gap:0.5rem;">
                + Add New Slider
            </a>
        </div>

        <?php if (!empty($flash['success'])): ?>
        <div style="background:#d1fae5; border:1px solid #6ee7b7; color:#065f46; padding:1rem 1.5rem; border-radius:12px; margin-bottom:1.5rem;">
            <?= htmlspecialchars($flash['success']) ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($flash['error'])): ?>
        <div style="background:#fee2e2; border:1px solid #fca5a5; color:#991b1b; padding:1rem 1.5rem; border-radius:12px; margin-bottom:1.5rem;">
            <?= htmlspecialchars($flash['error']) ?>
        </div>
        <?php endif; ?>

        <?php if (empty($sliders)): ?>
        <div style="text-align:center; padding:5rem 2rem; background:#f9fafb; border-radius:20px; border:2px dashed #d1d5db;">
            <div style="font-size:4rem; margin-bottom:1rem;">🖼️</div>
            <h3 style="font-size:1.3rem; font-weight:700; color:#374151; margin-bottom:0.5rem;">No Sliders Yet</h3>
            <p style="color:#6b7280; margin-bottom:1.5rem;">Add your first hero slider to make the homepage shine!</p>
            <a href="/admin/sliders/create" class="btn btn--primary">+ Create First Slider</a>
        </div>
        <?php else: ?>
        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(320px, 1fr)); gap:1.5rem;">
            <?php foreach ($sliders as $slider): ?>
            <div style="background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 2px 12px rgba(0,0,0,0.08); border:1px solid #e5e7eb; transition:box-shadow 0.2s;" onmouseover="this.style.boxShadow='0 8px 30px rgba(0,0,0,0.12)'" onmouseout="this.style.boxShadow='0 2px 12px rgba(0,0,0,0.08)'">
                <!-- Thumbnail -->
                <div style="position:relative; height:200px; background:#1B4D4D; overflow:hidden;">
                    <img src="<?= htmlspecialchars($slider['image_path'] ?? '') ?>"
                         alt="<?= htmlspecialchars($slider['title']) ?>"
                         style="width:100%; height:100%; object-fit:cover;"
                         onerror="this.style.display='none'">
                    <!-- Status Badge -->
                    <div style="position:absolute; top:0.75rem; right:0.75rem;">
                        <?php if ($slider['is_active']): ?>
                        <span style="background:#10b981; color:#fff; font-size:0.75rem; font-weight:700; padding:0.25rem 0.75rem; border-radius:50px; letter-spacing:0.05em;">ACTIVE</span>
                        <?php else: ?>
                        <span style="background:#6b7280; color:#fff; font-size:0.75rem; font-weight:700; padding:0.25rem 0.75rem; border-radius:50px; letter-spacing:0.05em;">INACTIVE</span>
                        <?php endif; ?>
                    </div>
                    <!-- Order Badge -->
                    <div style="position:absolute; top:0.75rem; left:0.75rem; background:rgba(0,0,0,0.6); color:#f0d080; font-size:0.75rem; font-weight:700; padding:0.25rem 0.6rem; border-radius:50px;">
                        #<?= $slider['sort_order'] ?>
                    </div>
                    <!-- Overlay gradient -->
                    <div style="position:absolute; inset:0; background:linear-gradient(to bottom, transparent 50%, rgba(0,0,0,0.6) 100%); pointer-events:none;"></div>
                    <div style="position:absolute; bottom:0.75rem; left:0.75rem; right:0.75rem;">
                        <div style="color:#fff; font-weight:700; font-size:1rem; text-shadow:0 1px 4px rgba(0,0,0,0.5);"><?= htmlspecialchars($slider['title']) ?></div>
                        <?php if ($slider['subtitle']): ?>
                        <div style="color:rgba(255,255,255,0.8); font-size:0.8rem; margin-top:0.2rem;"><?= htmlspecialchars($slider['subtitle']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Card Body -->
                <div style="padding:1.25rem;">
                    <div style="display:flex; gap:0.5rem; flex-wrap:wrap; margin-bottom:1rem;">
                        <?php if ($slider['button_text']): ?>
                        <div style="background:#f3f4f6; border-radius:8px; padding:0.35rem 0.75rem; font-size:0.8rem; color:#374151;">
                            Button: <strong><?= htmlspecialchars($slider['button_text']) ?></strong>
                        </div>
                        <?php endif; ?>
                        <?php if ($slider['button_link']): ?>
                        <div style="background:#f3f4f6; border-radius:8px; padding:0.35rem 0.75rem; font-size:0.8rem; color:#374151; max-width:180px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="<?= htmlspecialchars($slider['button_link']) ?>">
                            Link: <?= htmlspecialchars($slider['button_link']) ?>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div style="display:flex; gap:0.75rem;">
                        <a href="/admin/sliders/edit/<?= $slider['id'] ?>" style="flex:1; text-align:center; padding:0.6rem; background:#1B4D4D; color:#fff; border-radius:10px; font-weight:600; font-size:0.875rem; text-decoration:none; transition:background 0.2s;" onmouseover="this.style.background='#163E3E'" onmouseout="this.style.background='#1B4D4D'">
                            Edit
                        </a>
                        <form action="/admin/sliders/delete/<?= $slider['id'] ?>" method="POST" onsubmit="return confirm('Delete this slider?')" style="flex:0 0 auto;">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                            <button type="submit" style="padding:0.6rem 1rem; background:#fee2e2; color:#991b1b; border:none; border-radius:10px; font-weight:600; font-size:0.875rem; cursor:pointer; transition:background 0.2s;" onmouseover="this.style.background='#fca5a5'" onmouseout="this.style.background='#fee2e2'">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

    </div>
</main>

<?php require VIEWS_PATH . '/admin/layouts/footer.php'; ?>
