<form method="POST" action="<?= baseUrl() ?>/admin/login" class="auth-form">
    <?= \App\CSRF::field() ?>
    <div class="form-group">
        <label for="username">Username or Email</label>
        <input type="text" id="username" name="username" value="<?= old('username') ?>" required autofocus>
    </div>
    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
    </div>
    <button type="submit" class="btn btn-primary btn-block">Sign In</button>
    <p class="auth-link"><a href="<?= baseUrl() ?>/admin/forgot-password">Forgot password?</a></p>
</form>
