<section class="page-hero">
    <div class="container">
        <h1>Contact</h1>
        <p>Get in touch — I'd love to hear from you</p>
    </div>
</section>

<section class="section contact-section">
    <div class="container contact-grid">
        <div class="contact-info">
            <h2>Let's Connect</h2>
            <p>Whether you have a project in mind or just want to say hello, feel free to reach out.</p>

            <?php if (!empty($settings['contact_phone'])): ?>
            <div class="contact-item">
                <span class="contact-icon">📱</span>
                <div>
                    <strong>Phone</strong>
                    <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $settings['contact_phone'])) ?>">
                        <?= e($settings['contact_phone']) ?>
                    </a>
                </div>
            </div>
            <?php endif; ?>

            <?php if (!empty($settings['contact_email'])): ?>
            <div class="contact-item">
                <span class="contact-icon">✉️</span>
                <div>
                    <strong>Email</strong>
                    <a href="mailto:<?= e($settings['contact_email']) ?>"><?= e($settings['contact_email']) ?></a>
                </div>
            </div>
            <?php endif; ?>

            <?php if (!empty($settings['contact_address'])): ?>
            <div class="contact-item">
                <span class="contact-icon">📍</span>
                <div>
                    <strong>Address</strong>
                    <span><?= e($settings['contact_address']) ?></span>
                </div>
            </div>
            <?php endif; ?>

            <div class="contact-social">
                <h3>Social Media</h3>
                <div class="social-links">
                    <?php if (!empty($settings['social_facebook'])): ?>
                        <a href="<?= e($settings['social_facebook']) ?>" target="_blank" rel="noopener">Facebook</a>
                    <?php endif; ?>
                    <?php if (!empty($settings['social_twitter'])): ?>
                        <a href="<?= e($settings['social_twitter']) ?>" target="_blank" rel="noopener">X</a>
                    <?php endif; ?>
                    <?php if (!empty($settings['social_linkedin'])): ?>
                        <a href="<?= e($settings['social_linkedin']) ?>" target="_blank" rel="noopener">LinkedIn</a>
                    <?php endif; ?>
                    <?php if (!empty($settings['social_instagram'])): ?>
                        <a href="<?= e($settings['social_instagram']) ?>" target="_blank" rel="noopener">Instagram</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="contact-form-wrapper">
            <h2>Send Feedback</h2>
            <form method="POST" action="<?= baseUrl() ?>/contact" class="contact-form">
                <?= \App\CSRF::field() ?>
                <div class="form-group">
                    <label for="name">Name *</label>
                    <input type="text" id="name" name="name" value="<?= old('name') ?>" required maxlength="100">
                </div>
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="<?= old('email') ?>" required maxlength="255">
                </div>
                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" rows="6" required maxlength="2000"><?= old('message') ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Send Message</button>
            </form>
        </div>
    </div>
</section>
