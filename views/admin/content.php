<?php
$skills = parseJsonSetting($settings['skills'] ?? '[]');
$services = parseJsonSetting($settings['services'] ?? '[]');
$skillsStr = is_array($skills) ? implode(', ', $skills) : '';
$servicesJson = is_array($services) ? json_encode($services, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : ($settings['services'] ?? '[]');
?>

<form method="POST" action="<?= baseUrl() ?>/admin/content" class="admin-form">
    <?= \App\CSRF::field() ?>

    <fieldset class="form-section">
        <legend>Homepage (Hero Section)</legend>
        <div class="form-grid">
            <div class="form-group">
                <label for="hero_title">Hero Title</label>
                <input type="text" id="hero_title" name="hero_title" value="<?= e($settings['hero_title'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="hero_subtitle">Hero Subtitle</label>
                <input type="text" id="hero_subtitle" name="hero_subtitle" value="<?= e($settings['hero_subtitle'] ?? '') ?>">
            </div>
        </div>
        <div class="form-group">
            <label for="hero_description">Hero Description</label>
            <textarea id="hero_description" name="hero_description" rows="3"><?= e($settings['hero_description'] ?? '') ?></textarea>
        </div>
        <div class="form-grid">
            <div class="form-group">
                <label for="hero_cta_text">CTA Button Text</label>
                <input type="text" id="hero_cta_text" name="hero_cta_text" value="<?= e($settings['hero_cta_text'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="hero_cta_link">CTA Button Link</label>
                <input type="text" id="hero_cta_link" name="hero_cta_link" value="<?= e($settings['hero_cta_link'] ?? '') ?>">
            </div>
        </div>
    </fieldset>

    <fieldset class="form-section">
        <legend>About Me</legend>
        <div class="form-group">
            <label for="about_title">About Title</label>
            <input type="text" id="about_title" name="about_title" value="<?= e($settings['about_title'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="about_content">About Content</label>
            <textarea id="about_content" name="about_content" rows="6"><?= e($settings['about_content'] ?? '') ?></textarea>
        </div>
    </fieldset>

    <fieldset class="form-section">
        <legend>Skills & Services</legend>
        <div class="form-group">
            <label for="skills">Skills (comma-separated)</label>
            <input type="text" id="skills" name="skills" value="<?= e($skillsStr) ?>" placeholder="HTML, CSS, JavaScript, PHP">
        </div>
        <div class="form-group">
            <label for="services_json">Services (JSON format)</label>
            <textarea id="services_json" name="services_json" rows="8"><?= e($servicesJson) ?></textarea>
            <small>Format: [{"title":"...","description":"...","icon":"code"}]</small>
        </div>
    </fieldset>

    <fieldset class="form-section">
        <legend>Contact Information</legend>
        <div class="form-grid">
            <div class="form-group">
                <label for="contact_phone">Phone</label>
                <input type="text" id="contact_phone" name="contact_phone" value="<?= e($settings['contact_phone'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="contact_email">Email</label>
                <input type="email" id="contact_email" name="contact_email" value="<?= e($settings['contact_email'] ?? '') ?>">
            </div>
        </div>
        <div class="form-group">
            <label for="contact_address">Address (optional)</label>
            <input type="text" id="contact_address" name="contact_address" value="<?= e($settings['contact_address'] ?? '') ?>">
        </div>
    </fieldset>

    <fieldset class="form-section">
        <legend>Social Media Links</legend>
        <div class="form-grid">
            <div class="form-group">
                <label for="social_facebook">Facebook</label>
                <input type="url" id="social_facebook" name="social_facebook" value="<?= e($settings['social_facebook'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="social_twitter">X (Twitter)</label>
                <input type="url" id="social_twitter" name="social_twitter" value="<?= e($settings['social_twitter'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="social_linkedin">LinkedIn</label>
                <input type="url" id="social_linkedin" name="social_linkedin" value="<?= e($settings['social_linkedin'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="social_instagram">Instagram</label>
                <input type="url" id="social_instagram" name="social_instagram" value="<?= e($settings['social_instagram'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="social_github">GitHub</label>
                <input type="url" id="social_github" name="social_github" value="<?= e($settings['social_github'] ?? '') ?>">
            </div>
        </div>
    </fieldset>

    <fieldset class="form-section">
        <legend>Footer</legend>
        <div class="form-grid">
            <div class="form-group">
                <label for="footer_text">Footer Copyright Text</label>
                <input type="text" id="footer_text" name="footer_text" value="<?= e($settings['footer_text'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="footer_tagline">Footer Tagline</label>
                <input type="text" id="footer_tagline" name="footer_tagline" value="<?= e($settings['footer_tagline'] ?? '') ?>">
            </div>
        </div>
    </fieldset>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Save Changes</button>
    </div>
</form>
