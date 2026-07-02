<div class="page-actions">
    <form method="GET" class="search-form">
        <input type="text" name="search" placeholder="Search feedback..." value="<?= e($search ?? '') ?>">
        <button type="submit" class="btn btn-sm">Search</button>
    </form>
</div>

<div class="table-wrapper">
    <table class="data-table">
        <thead>
            <tr>
                <th>Status</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($feedbackList)): ?>
            <tr><td colspan="6" class="empty-text">No feedback found.</td></tr>
            <?php else: ?>
            <?php foreach ($feedbackList as $item): ?>
            <tr class="<?= !$item['is_read'] ? 'unread' : '' ?>">
                <td><?= $item['is_read'] ? '✓ Read' : '● New' ?></td>
                <td><?= e($item['name']) ?></td>
                <td><a href="mailto:<?= e($item['email']) ?>"><?= e($item['email']) ?></a></td>
                <td><?= e(truncate($item['message'], 60)) ?></td>
                <td><?= date('M j, Y', strtotime($item['created_at'])) ?></td>
                <td class="actions">
                    <?php if (!$item['is_read']): ?>
                    <form method="POST" action="<?= baseUrl() ?>/admin/feedback/read/<?= $item['id'] ?>" class="inline-form">
                        <?= \App\CSRF::field() ?>
                        <button type="submit" class="btn btn-sm btn-outline">Mark Read</button>
                    </form>
                    <?php endif; ?>
                    <form method="POST" action="<?= baseUrl() ?>/admin/feedback/delete/<?= $item['id'] ?>" class="inline-form" onsubmit="return confirm('Delete this feedback?')">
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
