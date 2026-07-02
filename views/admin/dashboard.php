<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">📁</div>
        <div class="stat-info">
            <span class="stat-value"><?= $stats['projects'] ?></span>
            <span class="stat-label">Projects</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🖼️</div>
        <div class="stat-info">
            <span class="stat-value"><?= $stats['images'] ?></span>
            <span class="stat-label">Images</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">💬</div>
        <div class="stat-info">
            <span class="stat-value"><?= $stats['comments'] ?></span>
            <span class="stat-label">Comments</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📩</div>
        <div class="stat-info">
            <span class="stat-value"><?= $stats['feedback'] ?></span>
            <span class="stat-label">Feedback</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">❤️</div>
        <div class="stat-info">
            <span class="stat-value"><?= $stats['reactions'] ?></span>
            <span class="stat-label">Reactions</span>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <div class="dashboard-card">
        <h3>Recent Feedback</h3>
        <?php if (empty($recentFeedback)): ?>
            <p class="empty-text">No feedback yet.</p>
        <?php else: ?>
            <table class="data-table">
                <thead><tr><th>Name</th><th>Message</th><th>Date</th></tr></thead>
                <tbody>
                    <?php foreach ($recentFeedback as $item): ?>
                    <tr>
                        <td><?= e($item['name']) ?></td>
                        <td><?= e(truncate($item['message'], 50)) ?></td>
                        <td><?= date('M j, Y', strtotime($item['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        <a href="<?= baseUrl() ?>/admin/feedback" class="card-link">View all →</a>
    </div>

    <div class="dashboard-card">
        <h3>Recent Comments</h3>
        <?php if (empty($recentComments)): ?>
            <p class="empty-text">No comments yet.</p>
        <?php else: ?>
            <table class="data-table">
                <thead><tr><th>Name</th><th>Project</th><th>Date</th></tr></thead>
                <tbody>
                    <?php foreach ($recentComments as $item): ?>
                    <tr>
                        <td><?= e($item['name']) ?></td>
                        <td><?= e(truncate($item['project_title'] ?? '', 30)) ?></td>
                        <td><?= date('M j, Y', strtotime($item['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        <a href="<?= baseUrl() ?>/admin/comments" class="card-link">View all →</a>
    </div>
</div>
