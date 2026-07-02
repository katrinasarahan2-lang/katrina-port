<?php $skills = parseJsonSetting($settings['skills'] ?? '[]'); ?>
<?php $services = parseJsonSetting($settings['services'] ?? '[]'); ?>

<section class="hero">
    <div class="container hero-content">
        <p class="hero-greeting animate-fade-up">Welcome to my portfolio</p>
        <h1 class="hero-title animate-fade-up delay-1"><?= e($settings['hero_title'] ?? 'Hi, I\'m Katrina') ?></h1>
        <p class="hero-subtitle animate-fade-up delay-2"><?= e($settings['hero_subtitle'] ?? '') ?></p>
        <p class="hero-description animate-fade-up delay-3"><?= e($settings['hero_description'] ?? '') ?></p>
        <a href="<?= e($settings['hero_cta_link'] ?? '/portfolio') ?>" class="btn btn-primary animate-fade-up delay-4">
            <?= e($settings['hero_cta_text'] ?? 'View My Work') ?>
        </a>
    </div>
    <div class="hero-bg"></div>
</section>

<?php if (!empty($featuredProjects)): ?>
<section class="section featured-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Featured Work</h2>
            <p class="section-subtitle">A selection of my recent projects</p>
        </div>
        <div class="project-grid">
            <?php foreach ($featuredProjects as $project): ?>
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
        <div class="section-cta">
            <a href="<?= baseUrl() ?>/portfolio" class="btn btn-outline">View All Projects</a>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($services)): ?>
<section class="section services-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Services</h2>
            <p class="section-subtitle">What I can do for you</p>
        </div>
        <div class="services-grid">
            <?php foreach ($services as $service): ?>
            <div class="service-card">
                <div class="service-icon"><?= e($service['icon'] ?? '✨') ?></div>
                <h3><?= e($service['title'] ?? '') ?></h3>
                <p><?= e($service['description'] ?? '') ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($skills)): ?>
<section class="section skills-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Skills</h2>
            <p class="section-subtitle">Technologies and tools I work with</p>
        </div>
        <div class="skills-grid">
            <?php foreach ($skills as $skill): ?>
            <span class="skill-tag"><?= e($skill) ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section cta-section">
    <div class="container cta-content">
        <h2>Let's Work Together</h2>
        <p>Have a project in mind? I'd love to hear about it.</p>
        <a href="<?= baseUrl() ?>/contact" class="btn btn-primary">Get In Touch</a>
    </div>
</section>
