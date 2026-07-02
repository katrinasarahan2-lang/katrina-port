<form method="POST" action="<?= baseUrl() ?>/admin/forgot-password" class="auth-form">
    <?= \App\CSRF::field() ?>
    <p class="auth-description">Enter your email address and we'll generate a password reset link.</p>
    <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" value="<?= old('email') ?>" required autofocus>
    </div>
    <button type="submit" class="btn btn-primary btn-block">Send Reset Link</button>
    <p class="auth-link"><a href="<?= baseUrl() ?>/admin/login">Back to login</a></p>
</form>
