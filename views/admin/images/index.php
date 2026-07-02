<div class="page-actions">
    <form method="GET" class="filter-form">
        <select name="project" onchange="this.form.submit()">
            <option value="">Select a project...</option>
            <?php foreach ($projects as $proj): ?>
            <option value="<?= $proj['id'] ?>" <?= ($selectedProject == $proj['id']) ? 'selected' : '' ?>>
                <?= e($proj['title']) ?>
            </option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<?php if ($selectedProject): ?>
<div class="upload-section">
    <h3>Upload New Image</h3>
    <form method="POST" action="<?= baseUrl() ?>/admin/images/upload" enctype="multipart/form-data" class="admin-form">
        <?= \App\CSRF::field() ?>
        <input type="hidden" name="project_id" value="<?= $selectedProject ?>">
        <div class="form-grid">
            <div class="form-group">
                <label for="image">Select Image *</label>
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif,image/webp" required>
            </div>
            <div class="form-group">
                <label for="alt_text">Alt Text</label>
                <input type="text" id="alt_text" name="alt_text" placeholder="Image description">
            </div>
            <div class="form-group checkbox-group">
                <label><input type="checkbox" name="is_primary"> Set as primary image</label>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Upload Image</button>
    </form>
</div>

<?php if (!empty($images)): ?>
<div class="image-management">
    <h3>Project Images (<?= count($images) ?>)</h3>
    <div class="image-grid">
        <?php foreach ($images as $image): ?>
        <div class="image-card">
            <img src="<?= uploadUrl($image['filename']) ?>" alt="<?= e($image['alt_text']) ?>">
            <?php if ($image['is_primary']): ?><span class="badge badge-primary">Primary</span><?php endif; ?>
            <div class="image-actions">
                <form method="POST" action="<?= baseUrl() ?>/admin/images/replace/<?= $image['id'] ?>" enctype="multipart/form-data" class="replace-form">
                    <?= \App\CSRF::field() ?>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp" required onchange="if(confirm('Replace this image?')) this.form.submit()">
                    <label class="btn btn-sm btn-outline">Replace</label>
                </form>
                <form method="POST" action="<?= baseUrl() ?>/admin/images/delete/<?= $image['id'] ?>" onsubmit="return confirm('Delete this image?')">
                    <?= \App\CSRF::field() ?>
                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php else: ?>
    <p class="empty-text">No images uploaded for this project yet.</p>
<?php endif; ?>

<?php else: ?>
    <p class="empty-text">Select a project above to manage its images.</p>
<?php endif; ?>
