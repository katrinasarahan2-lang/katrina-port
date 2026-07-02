<?php $skills = parseJsonSetting($settings['skills'] ?? '[]'); ?>

<section class="page-hero">
    <div class="container">
        <h1><?= e($settings['about_title'] ?? 'About Me') ?></h1>
    </div>
</section>

<section class="section about-section">
    <div class="container about-grid">
        <div class="about-content">
            <p class="about-text"><?= nl2br(e($settings['about_content'] ?? '')) ?></p>

            <?php if (!empty($skills)): ?>
            <div class="about-skills">
                <h3>My Skills</h3>
                <div class="skills-grid">
                    <?php foreach ($skills as $skill): ?>
                    <span class="skill-tag"><?= e($skill) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <div class="about-contact-card">
            <h3>Contact Information</h3>
            <?php if (!empty($settings['contact_phone'])): ?>
            <div class="contact-item">
                <span class="contact-label">Phone</span>
                <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $settings['contact_phone'])) ?>">
                    <?= e($settings['contact_phone']) ?>
                </a>
            </div>
            <?php endif; ?>
            <?php if (!empty($settings['contact_email'])): ?>
            <div class="contact-item">
                <span class="contact-label">Email</span>
                <a href="mailto:<?= e($settings['contact_email']) ?>"><?= e($settings['contact_email']) ?></a>
            </div>
            <?php endif; ?>
            <?php if (!empty($settings['contact_address'])): ?>
            <div class="contact-item">
                <span class="contact-label">Address</span>
                <span><?= e($settings['contact_address']) ?></span>
            </div>
            <?php endif; ?>

            <div class="about-social">
                <h4>Follow Me</h4>
                <div class="social-links">
                    <?php if (!empty($settings['social_facebook'])): ?>
                        <a href="<?= e($settings['social_facebook']) ?>" target="_blank" rel="noopener">Facebook</a>
                    <?php endif; ?>
                    <?php if (!empty($settings['social_twitter'])): ?>
                        <a href="<?= e($settings['social_twitter']) ?>" target="_blank" rel="noopener">X (Twitter)</a>
                    <?php endif; ?>
                    <?php if (!empty($settings['social_linkedin'])): ?>
                        <a href="<?= e($settings['social_linkedin']) ?>" target="_blank" rel="noopener">LinkedIn</a>
                    <?php endif; ?>
                    <?php if (!empty($settings['social_instagram'])): ?>
                        <a href="<?= e($settings['social_instagram']) ?>" target="_blank" rel="noopener">Instagram</a>
                    <?php endif; ?>
                    <?php if (!empty($settings['social_github'])): ?>
                        <a href="<?= e($settings['social_github']) ?>" target="_blank" rel="noopener">GitHub</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
