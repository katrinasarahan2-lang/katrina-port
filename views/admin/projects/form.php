<?php $isEdit = !empty($project); ?>

<form method="POST" action="<?= baseUrl() ?>/admin/projects/<?= $isEdit ? 'edit/' . $project['id'] : 'create' ?>" enctype="multipart/form-data" class="admin-form">
    <?= \App\CSRF::field() ?>

    <div class="form-grid">
        <div class="form-group">
            <label for="title">Title *</label>
            <input type="text" id="title" name="title" value="<?= e($project['title'] ?? old('title')) ?>" required>
        </div>
        <div class="form-group">
            <label for="category">Category</label>
            <input type="text" id="category" name="category" list="categories" value="<?= e($project['category'] ?? old('category', 'General')) ?>">
            <datalist id="categories">
                <?php foreach ($categories as $cat): ?>
                <option value="<?= e($cat) ?>">
                <?php endforeach; ?>
            </datalist>
        </div>
        <div class="form-group">
            <label for="sort_order">Sort Order</label>
            <input type="number" id="sort_order" name="sort_order" value="<?= e((string) ($project['sort_order'] ?? old('sort_order', '0'))) ?>">
        </div>
        <div class="form-group checkbox-group">
            <label>
                <input type="checkbox" name="featured" <?= !empty($project['featured']) ? 'checked' : '' ?>>
                Featured Project
            </label>
        </div>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="6"><?= e($project['description'] ?? old('description')) ?></textarea>
    </div>

    <div class="form-group">
        <label for="images">Upload Images</label>
        <input type="file" id="images" name="images[]" accept="image/jpeg,image/png,image/gif,image/webp" multiple>
        <small>Allowed: JPG, PNG, GIF, WEBP. Max 5MB each. First image will be set as primary.</small>
    </div>

    <?php if (!empty($images)): ?>
    <div class="existing-images">
        <h3>Current Images</h3>
        <div class="image-grid">
            <?php foreach ($images as $image): ?>
            <div class="image-card">
                <img src="<?= uploadUrl($image['filename']) ?>" alt="<?= e($image['alt_text']) ?>">
                <?php if ($image['is_primary']): ?><span class="badge">Primary</span><?php endif; ?>
                <form method="POST" action="<?= baseUrl() ?>/admin/images/delete/<?= $image['id'] ?>" onsubmit="return confirm('Delete this image?')">
                    <?= \App\CSRF::field() ?>
                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Update Project' : 'Create Project' ?></button>
        <a href="<?= baseUrl() ?>/admin/projects" class="btn btn-outline">Cancel</a>
    </div>
</form>
