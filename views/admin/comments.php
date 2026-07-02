<div class="page-actions">
    <form method="GET" class="search-form">
        <input type="text" name="search" placeholder="Search comments..." value="<?= e($search ?? '') ?>">
        <button type="submit" class="btn btn-sm">Search</button>
    </form>
</div>

<div class="table-wrapper">
    <table class="data-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Project</th>
                <th>Comment</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($comments)): ?>
            <tr><td colspan="5" class="empty-text">No comments found.</td></tr>
            <?php else: ?>
            <?php foreach ($comments as $comment): ?>
            <tr>
                <td><?= e($comment['name']) ?></td>
                <td><?= e($comment['project_title'] ?? '') ?></td>
                <td><?= e(truncate($comment['comment'], 80)) ?></td>
                <td><?= date('M j, Y', strtotime($comment['created_at'])) ?></td>
                <td>
                    <form method="POST" action="<?= baseUrl() ?>/admin/comments/delete/<?= $comment['id'] ?>" class="inline-form" onsubmit="return confirm('Delete this comment?')">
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
