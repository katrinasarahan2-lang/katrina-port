<form method="POST" action="<?= baseUrl() ?>/admin/reset-password" class="auth-form">
    <?= \App\CSRF::field() ?>
    <input type="hidden" name="token" value="<?= e($token) ?>">
    <div class="form-group">
        <label for="password">New Password</label>
        <input type="password" id="password" name="password" required minlength="8">
    </div>
    <div class="form-group">
        <label for="password_confirm">Confirm Password</label>
        <input type="password" id="password_confirm" name="password_confirm" required minlength="8">
    </div>
    <button type="submit" class="btn btn-primary btn-block">Reset Password</button>
</form>
