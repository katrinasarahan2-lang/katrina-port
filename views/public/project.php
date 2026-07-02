<section class="page-hero project-hero">
    <div class="container">
        <span class="project-category"><?= e($project['category']) ?></span>
        <h1><?= e($project['title']) ?></h1>
    </div>
</section>

<section class="section project-detail">
    <div class="container">
        <?php if (!empty($images)): ?>
        <div class="project-gallery">
            <?php foreach ($images as $index => $image): ?>
            <div class="gallery-item <?= $index === 0 ? 'gallery-main' : '' ?>">
                <img src="<?= uploadUrl($image['filename']) ?>" alt="<?= e($image['alt_text'] ?: $project['title']) ?>" loading="<?= $index === 0 ? 'eager' : 'lazy' ?>">
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="project-content">
            <div class="project-description">
                <h2>About This Project</h2>
                <p><?= nl2br(e($project['description'] ?? '')) ?></p>
            </div>

            <!-- Reactions -->
            <div class="reactions-section" data-project-id="<?= (int) $project['id'] ?>">
                <h3>React to this project</h3>
                <div class="reaction-buttons">
                    <button class="reaction-btn" data-type="like" aria-label="Like">
                        👍 <span class="reaction-count"><?= $reactions['like'] ?></span>
                    </button>
                    <button class="reaction-btn" data-type="love" aria-label="Love">
                        ❤️ <span class="reaction-count"><?= $reactions['love'] ?></span>
                    </button>
                    <button class="reaction-btn" data-type="clap" aria-label="Clap">
                        👏 <span class="reaction-count"><?= $reactions['clap'] ?></span>
                    </button>
                </div>
            </div>

            <!-- Share -->
            <div class="share-section">
                <h3>Share this project</h3>
                <div class="share-buttons">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($shareUrl) ?>" target="_blank" rel="noopener" class="share-btn share-facebook">Facebook</a>
                    <a href="https://www.facebook.com/dialog/send?link=<?= urlencode($shareUrl) ?>&app_id=123456789" target="_blank" rel="noopener" class="share-btn share-messenger">Messenger</a>
                    <a href="https://twitter.com/intent/tweet?url=<?= urlencode($shareUrl) ?>&text=<?= urlencode($project['title']) ?>" target="_blank" rel="noopener" class="share-btn share-twitter">X (Twitter)</a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($shareUrl) ?>" target="_blank" rel="noopener" class="share-btn share-linkedin">LinkedIn</a>
                    <button class="share-btn share-copy" data-url="<?= e($shareUrl) ?>">Copy Link</button>
                </div>
            </div>
        </div>

        <!-- Comments -->
        <div class="comments-section">
            <h2>Comments (<?= count($comments) ?>)</h2>

            <form id="comment-form" class="comment-form" data-slug="<?= e($project['slug']) ?>">
                <?= \App\CSRF::field() ?>
                <div class="form-row">
                    <div class="form-group">
                        <label for="comment-name">Name *</label>
                        <input type="text" id="comment-name" name="name" required maxlength="100">
                    </div>
                    <div class="form-group">
                        <label for="comment-email">Email (optional)</label>
                        <input type="email" id="comment-email" name="email" maxlength="255">
                    </div>
                </div>
                <div class="form-group">
                    <label for="comment-text">Comment *</label>
                    <textarea id="comment-text" name="comment" rows="4" required maxlength="1000"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Post Comment</button>
                <div id="comment-message" class="form-message" role="alert"></div>
            </form>

            <div id="comments-list" class="comments-list">
                <?php foreach ($comments as $comment): ?>
                <div class="comment-item">
                    <div class="comment-header">
                        <strong><?= e($comment['name']) ?></strong>
                        <time datetime="<?= e($comment['created_at']) ?>">
                            <?= date('M j, Y g:i A', strtotime($comment['created_at'])) ?>
                        </time>
                    </div>
                    <p><?= nl2br(e($comment['comment'])) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="project-nav">
            <a href="<?= baseUrl() ?>/portfolio" class="btn btn-outline">← Back to Portfolio</a>
        </div>
    </div>
</section>

<script>
    window.CSRF_TOKEN = '<?= \App\CSRF::token() ?>';
    window.BASE_URL = '<?= baseUrl() ?>';
</script>
