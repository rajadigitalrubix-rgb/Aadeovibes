<?php
/**
 * Admin: Create Slider
 */
?>
<div class="mb-4">
    <h2>Add New Slider</h2>
    <a href="/admin/sliders" class="btn btn-secondary btn-sm">← Back to Sliders</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="/admin/sliders/store" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= $this->escape($csrfToken) ?>">
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Slider Image (Required)</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                    <small class="text-muted">Recommended size: 1920x800 px (16:9 or similar horizontal aspect ratio)</small>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="0">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" placeholder="E.g. Summer Collection">
            </div>

            <div class="mb-3">
                <label class="form-label">Subtitle</label>
                <input type="text" name="subtitle" class="form-control" placeholder="E.g. Discover the latest trends">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Button Text</label>
                    <input type="text" name="button_text" class="form-control" placeholder="E.g. Shop Now">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Button Link</label>
                    <input type="text" name="button_link" class="form-control" placeholder="E.g. /category/women">
                </div>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="isActive" name="is_active" checked>
                <label class="form-check-label" for="isActive">Active</label>
            </div>

            <hr>
            <button type="submit" class="btn btn-primary">Save Slider</button>
        </form>
    </div>
</div>
