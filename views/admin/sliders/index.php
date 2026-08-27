<?php
/**
 * Admin: Sliders List
 */
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage Hero Sliders</h2>
    <a href="/admin/sliders/create" class="btn btn-primary">Add New Slider</a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Order</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($sliders)): ?>
                <tr><td colspan="5" class="text-center">No sliders found.</td></tr>
            <?php else: ?>
                <?php foreach ($sliders as $slider): ?>
                <tr>
                    <td><img src="<?= $this->escape($slider['image_path']) ?>" alt="Slider" style="height: 50px; object-fit: cover; border-radius: 4px;"></td>
                    <td><?= $this->escape($slider['title']) ?></td>
                    <td><?= $slider['sort_order'] ?></td>
                    <td>
                        <span class="badge <?= $slider['is_active'] ? 'bg-success' : 'bg-secondary' ?>">
                            <?= $slider['is_active'] ? 'Active' : 'Inactive' ?>
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="/admin/sliders/edit/<?= $slider['id'] ?>" class="btn btn-sm btn-info text-white">Edit</a>
                            <form action="/admin/sliders/delete/<?= $slider['id'] ?>" method="POST" onsubmit="return confirm('Delete this slider?');">
                                <input type="hidden" name="csrf_token" value="<?= $this->escape($csrfToken) ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
