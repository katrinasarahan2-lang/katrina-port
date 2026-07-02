<section class="page-hero">
    <div class="container">
        <h1>Portfolio</h1>
        <p>Browse my creative work and projects</p>
    </div>
</section>

<section class="section portfolio-section">
    <div class="container">
        <div class="portfolio-filters">
            <form method="GET" action="<?= baseUrl() ?>/portfolio" class="filter-form">
                <input type="text" name="search" placeholder="Search projects..." value="<?= e($search ?? '') ?>" class="search-input">
                <button type="submit" class="btn btn-primary btn-sm">Search</button>
            </form>
            <div class="category-filters">
                <a href="<?= baseUrl() ?>/portfolio" class="filter-btn <?= empty($currentCategory) ? 'active' : '' ?>">All</a>
                <?php foreach ($categories as $cat): ?>
                <a href="<?= baseUrl() ?>/portfolio?category=<?= urlencode($cat) ?>"
                   class="filter-btn <?= ($currentCategory === $cat) ? 'active' : '' ?>">
                    <?= e($cat) ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (empty($projects)): ?>
            <div class="empty-state">
                <p>No projects found. Check back soon!</p>
            </div>
        <?php else: ?>
            <div class="project-grid">
                <?php foreach ($projects as $project): ?>
                <article class="project-card">
                    <a href="<?= baseUrl() ?>/project/<?= e($project['slug']) ?>" class="project-card-link">
                        <div class="project-card-image">
                            <?php if ($project['primary_image']): ?>
                                <img src="<?= uploadUrl($project['primary_image']) ?>" alt="<?= e($project['title']) ?>" loading="lazy">
                            <?php else: ?>
                                <div class="project-placeholder">📷</div>
                            <?php endif; ?>
                            <div class="project-overlay">
                                <span class="view-project">View Project →</span>
                            </div>
                        </div>
                        <div class="project-card-body">
                            <span class="project-category"><?= e($project['category']) ?></span>
                            <h3><?= e($project['title']) ?></h3>
                            <p><?= e(truncate($project['description'] ?? '', 100)) ?></p>
                        </div>
                    </a>
                </article>
                <?php endforeach; ?>
            </div>

            <?php if ($pagination['total_pages'] > 1): ?>
            <nav class="pagination" aria-label="Portfolio pagination">
                <?php if ($pagination['has_prev']): ?>
                    <a href="?page=<?= $pagination['current_page'] - 1 ?><?= $currentCategory ? '&category=' . urlencode($currentCategory) : '' ?><?= $search ? '&search=' . urlencode($search) : '' ?>" class="page-link">← Previous</a>
                <?php endif; ?>
                <span class="page-info">Page <?= $pagination['current_page'] ?> of <?= $pagination['total_pages'] ?></span>
                <?php if ($pagination['has_next']): ?>
                    <a href="?page=<?= $pagination['current_page'] + 1 ?><?= $currentCategory ? '&category=' . urlencode($currentCategory) : '' ?><?= $search ? '&search=' . urlencode($search) : '' ?>" class="page-link">Next →</a>
                <?php endif; ?>
            </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
