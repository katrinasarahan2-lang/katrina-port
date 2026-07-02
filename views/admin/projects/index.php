<div class="page-actions">
    <form method="GET" class="search-form">
        <input type="text" name="search" placeholder="Search projects..." value="<?= e($search ?? '') ?>">
        <button type="submit" class="btn btn-sm">Search</button>
    </form>
    <a href="<?= baseUrl() ?>/admin/projects/create" class="btn btn-primary">+ Add Project</a>
</div>

<div class="table-wrapper">
    <table class="data-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Featured</th>
                <th>Order</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($projects)): ?>
            <tr><td colspan="6" class="empty-text">No projects found.</td></tr>
            <?php else: ?>
            <?php foreach ($projects as $project): ?>
            <tr>
                <td><strong><?= e($project['title']) ?></strong></td>
                <td><?= e($project['category']) ?></td>
                <td><?= $project['featured'] ? '⭐ Yes' : 'No' ?></td>
                <td><?= (int) $project['sort_order'] ?></td>
                <td><?= date('M j, Y', strtotime($project['created_at'])) ?></td>
                <td class="actions">
                    <a href="<?= baseUrl() ?>/admin/projects/edit/<?= $project['id'] ?>" class="btn btn-sm btn-outline">Edit</a>
                    <form method="POST" action="<?= baseUrl() ?>/admin/projects/delete/<?= $project['id'] ?>" class="inline-form" onsubmit="return confirm('Delete this project and all its images?')">
                        <?= \App\CSRF::field() ?>
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if ($pagination['total_pages'] > 1): ?>
<nav class="pagination">
    <?php if ($pagination['has_prev']): ?>
        <a href="?page=<?= $pagination['current_page'] - 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>" class="page-link">← Prev</a>
    <?php endif; ?>
    <span>Page <?= $pagination['current_page'] ?> of <?= $pagination['total_pages'] ?></span>
    <?php if ($pagination['has_next']): ?>
        <a href="?page=<?= $pagination['current_page'] + 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>" class="page-link">Next →</a>
    <?php endif; ?>
</nav>
<?php endif; ?>
