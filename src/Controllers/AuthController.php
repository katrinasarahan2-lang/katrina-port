<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Auth;
use App\CSRF;
use App\FileUploader;
use App\Models\Admin;
use App\Models\Comment;
use App\Models\Feedback;
use App\Models\PasswordReset;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Reaction;
use App\Models\Setting;
use App\Validator;

class AuthController
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function loginForm(): void
    {
        if (Auth::check()) {
            redirect(baseUrl() . '/admin/dashboard');
        }

        view('admin/login', [
            'title' => 'Admin Login',
        ], 'admin-auth');
    }

    public function login(): void
    {
        if (!isPost() || !CSRF::verify()) {
            flash('error', 'Invalid request.');
            redirect(baseUrl() . '/admin/login');
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        setOld(['username' => $username]);

        $validator = new Validator(['username' => $username, 'password' => $password]);
        $validator->required('username', 'Username')
            ->required('password', 'Password');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            redirect(baseUrl() . '/admin/login');
        }

        if (!Auth::attempt($username, $password)) {
            flash('error', 'Invalid username or password.');
            redirect(baseUrl() . '/admin/login');
        }

        clearOld();
        flash('success', 'Welcome back!');
        redirect(baseUrl() . '/admin/dashboard');
    }

    public function logout(): void
    {
        Auth::logout();
        flash('success', 'You have been logged out.');
        redirect(baseUrl() . '/admin/login');
    }

    public function forgotPasswordForm(): void
    {
        view('admin/forgot-password', [
            'title' => 'Forgot Password',
        ], 'admin-auth');
    }

    public function forgotPassword(): void
    {
        if (!isPost() || !CSRF::verify()) {
            flash('error', 'Invalid request.');
            redirect(baseUrl() . '/admin/forgot-password');
        }

        $email = trim($_POST['email'] ?? '');
        setOld(['email' => $email]);

        $validator = new Validator(['email' => $email]);
        $validator->required('email', 'Email')->email('email', 'Email');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            redirect(baseUrl() . '/admin/forgot-password');
        }

        PasswordReset::cleanup();
        $admin = Admin::findByEmail($email);

        // Always show success to prevent email enumeration
        if ($admin) {
            $token = PasswordReset::create((int) $admin['id']);
            $resetUrl = baseUrl() . '/admin/reset-password?token=' . $token;

            // Store reset link in session for demo (simulated email)
            $_SESSION['reset_link'] = $resetUrl;
        }

        clearOld();
        flash('success', 'If an account exists with that email, a reset link has been generated.');
        redirect(baseUrl() . '/admin/forgot-password');
    }

    public function resetPasswordForm(): void
    {
        $token = query('token') ? (string) query('token') : '';
        $reset = PasswordReset::findValidToken($token);

        if (!$reset) {
            flash('error', 'Invalid or expired reset token.');
            redirect(baseUrl() . '/admin/forgot-password');
        }

        view('admin/reset-password', [
            'title' => 'Reset Password',
            'token' => $token,
        ], 'admin-auth');
    }

    public function resetPassword(): void
    {
        if (!isPost() || !CSRF::verify()) {
            flash('error', 'Invalid request.');
            redirect(baseUrl() . '/admin/forgot-password');
        }

        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';

        $reset = PasswordReset::findValidToken($token);
        if (!$reset) {
            flash('error', 'Invalid or expired reset token.');
            redirect(baseUrl() . '/admin/forgot-password');
        }

        $validator = new Validator([
            'password' => $password,
            'password_confirm' => $confirm,
        ]);
        $validator->required('password', 'Password')
            ->minLength('password', 8, 'Password')
            ->match('password', 'password_confirm', 'Password');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            redirect(baseUrl() . '/admin/reset-password?token=' . urlencode($token));
        }

        Admin::updatePassword((int) $reset['admin_id'], $password);
        PasswordReset::deleteByToken($token);

        flash('success', 'Password updated successfully. Please log in.');
        redirect(baseUrl() . '/admin/login');
    }
}
