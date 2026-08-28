<?php
/**
 * Admin - Create Slider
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
        <div style="margin-bottom:2rem;">
            <a href="/admin/sliders" style="color:#6b7280; font-size:0.875rem; text-decoration:none;">&larr; Back to Sliders</a>
            <h1 style="font-size:1.75rem; font-weight:800; color:var(--color-charcoal); margin-top:0.5rem;">Add New Slider</h1>
        </div>

        <?php if (!empty($flash['error'])): ?>
        <div style="background:#fee2e2; border:1px solid #fca5a5; color:#991b1b; padding:1rem 1.5rem; border-radius:12px; margin-bottom:1.5rem;">
            <?= htmlspecialchars($flash['error']) ?>
        </div>
        <?php endif; ?>

        <form action="/admin/sliders/store" method="POST" enctype="multipart/form-data"
              style="display:grid; grid-template-columns:1fr 380px; gap:2rem; align-items:start;">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

            <!-- LEFT: Form fields -->
            <div>
                <!-- Image Upload -->
                <div style="background:#fff; border-radius:16px; padding:1.5rem; box-shadow:0 2px 12px rgba(0,0,0,0.06); border:1px solid #e5e7eb; margin-bottom:1.5rem;">
                    <h3 style="font-weight:700; font-size:1rem; color:#374151; margin-bottom:1rem;">Slider Image</h3>
                    <div id="dropzone" style="border:2px dashed #d1d5db; border-radius:12px; padding:3rem 2rem; text-align:center; cursor:pointer; transition:border-color 0.2s; background:#f9fafb;" onclick="document.getElementById('imageInput').click()">
                        <div id="dropzone-placeholder">
                            <div style="font-size:3rem; margin-bottom:0.75rem;">🖼️</div>
                            <div style="font-weight:700; color:#374151; margin-bottom:0.35rem;">Click to upload or drag & drop</div>
                            <div style="color:#6b7280; font-size:0.875rem;">JPG, PNG, WebP &mdash; Recommended: 1920x1080px</div>
                        </div>
                        <img id="imagePreview" src="" alt="Preview" style="display:none; max-height:240px; border-radius:8px; margin:0 auto;">
                    </div>
                    <input type="file" name="image" id="imageInput" accept="image/*" style="display:none;" onchange="previewImage(this)">
                </div>

                <!-- Text Content -->
                <div style="background:#fff; border-radius:16px; padding:1.5rem; box-shadow:0 2px 12px rgba(0,0,0,0.06); border:1px solid #e5e7eb; margin-bottom:1.5rem;">
                    <h3 style="font-weight:700; font-size:1rem; color:#374151; margin-bottom:1rem;">Slide Content</h3>
                    <div style="margin-bottom:1.25rem;">
                        <label style="display:block; font-weight:600; font-size:0.875rem; color:#374151; margin-bottom:0.5rem;">Title <span style="color:#ef4444;">*</span></label>
                        <input type="text" name="title" class="form-input" placeholder="e.g. Summer Collection 2026" required
                               style="width:100%; padding:0.75rem 1rem; border:1px solid #d1d5db; border-radius:10px; font-size:0.95rem; outline:none; transition:border-color 0.2s;"
                               onfocus="this.style.borderColor='#1B4D4D'" onblur="this.style.borderColor='#d1d5db'">
                    </div>
                    <div>
                        <label style="display:block; font-weight:600; font-size:0.875rem; color:#374151; margin-bottom:0.5rem;">Subtitle / Eyebrow Text</label>
                        <input type="text" name="subtitle" class="form-input" placeholder="e.g. NEW ARRIVALS | ETHNIC WEAR"
                               style="width:100%; padding:0.75rem 1rem; border:1px solid #d1d5db; border-radius:10px; font-size:0.95rem; outline:none; transition:border-color 0.2s;"
                               onfocus="this.style.borderColor='#1B4D4D'" onblur="this.style.borderColor='#d1d5db'">
                    </div>
                </div>

                <!-- CTA -->
                <div style="background:#fff; border-radius:16px; padding:1.5rem; box-shadow:0 2px 12px rgba(0,0,0,0.06); border:1px solid #e5e7eb; margin-bottom:1.5rem;">
                    <h3 style="font-weight:700; font-size:1rem; color:#374151; margin-bottom:1rem;">Call to Action Button</h3>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                        <div>
                            <label style="display:block; font-weight:600; font-size:0.875rem; color:#374151; margin-bottom:0.5rem;">Button Text</label>
                            <input type="text" name="button_text" class="form-input" placeholder="e.g. Shop Now"
                                   style="width:100%; padding:0.75rem 1rem; border:1px solid #d1d5db; border-radius:10px; font-size:0.95rem; outline:none; transition:border-color 0.2s;"
                                   onfocus="this.style.borderColor='#1B4D4D'" onblur="this.style.borderColor='#d1d5db'">
                        </div>
                        <div>
                            <label style="display:block; font-weight:600; font-size:0.875rem; color:#374151; margin-bottom:0.5rem;">Button Link (URL)</label>
                            <input type="text" name="button_link" class="form-input" placeholder="e.g. /category/women-ethnic"
                                   style="width:100%; padding:0.75rem 1rem; border:1px solid #d1d5db; border-radius:10px; font-size:0.95rem; outline:none; transition:border-color 0.2s;"
                                   onfocus="this.style.borderColor='#1B4D4D'" onblur="this.style.borderColor='#d1d5db'">
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT: Settings card -->
            <div style="position:sticky; top:1.5rem;">
                <div style="background:#fff; border-radius:16px; padding:1.5rem; box-shadow:0 2px 12px rgba(0,0,0,0.06); border:1px solid #e5e7eb; margin-bottom:1.5rem;">
                    <h3 style="font-weight:700; font-size:1rem; color:#374151; margin-bottom:1rem;">Publish Settings</h3>
                    <div style="margin-bottom:1.25rem;">
                        <label style="display:block; font-weight:600; font-size:0.875rem; color:#374151; margin-bottom:0.5rem;">Sort Order</label>
                        <input type="number" name="sort_order" value="0" min="0" class="form-input"
                               style="width:100%; padding:0.75rem 1rem; border:1px solid #d1d5db; border-radius:10px; font-size:0.95rem; outline:none;"
                               onfocus="this.style.borderColor='#1B4D4D'" onblur="this.style.borderColor='#d1d5db'">
                        <p style="color:#6b7280; font-size:0.8rem; margin-top:0.35rem;">Lower number shows first.</p>
                    </div>
                    <div style="display:flex; align-items:center; justify-content:space-between; padding:0.875rem 1rem; background:#f9fafb; border-radius:10px; border:1px solid #e5e7eb;">
                        <div>
                            <div style="font-weight:600; font-size:0.875rem; color:#374151;">Active / Visible</div>
                            <div style="font-size:0.8rem; color:#6b7280;">Show this slide on homepage</div>
                        </div>
                        <label style="position:relative; cursor:pointer; display:inline-block; width:44px; height:24px;">
                            <input type="checkbox" name="is_active" value="1" checked id="activeToggle" style="opacity:0; width:0; height:0;">
                            <span style="position:absolute; inset:0; background:#d1d5db; border-radius:50px; transition:0.3s;" id="toggleBg"></span>
                            <span style="position:absolute; left:3px; top:3px; width:18px; height:18px; background:#fff; border-radius:50%; transition:0.3s; box-shadow:0 1px 3px rgba(0,0,0,0.2);" id="toggleDot"></span>
                        </label>
                    </div>
                </div>
                <button type="submit" style="width:100%; padding:1rem; background:#1B4D4D; color:#fff; border:none; border-radius:12px; font-size:1rem; font-weight:700; cursor:pointer; transition:background 0.2s;" onmouseover="this.style.background='#163E3E'" onmouseout="this.style.background='#1B4D4D'">
                    Save Slider
                </button>
            </div>
        </form>
    </div>
</main>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('dropzone-placeholder').style.display = 'none';
            const preview = document.getElementById('imagePreview');
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

const toggle = document.getElementById('activeToggle');
const bg = document.getElementById('toggleBg');
const dot = document.getElementById('toggleDot');
function updateToggle() {
    if (toggle.checked) {
        bg.style.background = '#1B4D4D';
        dot.style.left = '23px';
    } else {
        bg.style.background = '#d1d5db';
        dot.style.left = '3px';
    }
}
toggle.addEventListener('change', updateToggle);
updateToggle();

const dropzone = document.getElementById('dropzone');
dropzone.addEventListener('dragover', e => { e.preventDefault(); dropzone.style.borderColor = '#1B4D4D'; });
dropzone.addEventListener('dragleave', () => { dropzone.style.borderColor = '#d1d5db'; });
dropzone.addEventListener('drop', e => {
    e.preventDefault();
    dropzone.style.borderColor = '#d1d5db';
    const input = document.getElementById('imageInput');
    const dt = new DataTransfer();
    dt.items.add(e.dataTransfer.files[0]);
    input.files = dt.files;
    previewImage(input);
});
</script>

<?php require VIEWS_PATH . '/admin/layouts/footer.php'; ?>
