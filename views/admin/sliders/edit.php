<?php
/**
 * Admin: Edit Slider
 */
?>
<div class="mb-4">
    <h2>Edit Slider</h2>
    <a href="/admin/sliders" class="btn btn-secondary btn-sm">← Back to Sliders</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="/admin/sliders/update/<?= $slider['id'] ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= $this->escape($csrfToken) ?>">
            
            <div class="mb-4">
                <p>Current Image:</p>
                <img src="<?= $this->escape($slider['image_path']) ?>" alt="Slider Image" style="max-height: 150px; border-radius: 4px; object-fit: contain; background: #333;">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Replace Image (Optional)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= $slider['sort_order'] ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="<?= $this->escape($slider['title']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Subtitle</label>
                <input type="text" name="subtitle" class="form-control" value="<?= $this->escape($slider['subtitle']) ?>">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Button Text</label>
                    <input type="text" name="button_text" class="form-control" value="<?= $this->escape($slider['button_text']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Button Link</label>
                    <input type="text" name="button_link" class="form-control" value="<?= $this->escape($slider['button_link']) ?>">
                </div>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="isActive" name="is_active" <?= $slider['is_active'] ? 'checked' : '' ?>>
                <label class="form-check-label" for="isActive">Active</label>
            </div>

            <hr>
            <button type="submit" class="btn btn-primary">Update Slider</button>
        </form>
    </div>
</div>
