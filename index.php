<?php

declare(strict_types=1);

use App\Controllers\AdminController;
use App\Controllers\ApiController;
use App\Controllers\AuthController;
use App\Controllers\PublicController;
use App\Router;

$config = require __DIR__ . '/src/bootstrap.php';

$public = new PublicController();
$auth = new AuthController($config);
$admin = new AdminController($config);
$api = new ApiController();

$router = new Router();

// Public routes
$router->get('/', fn() => $public->home());
$router->get('/about', fn() => $public->about());
$router->get('/portfolio', fn() => $public->portfolio());
$router->get('/project/{slug}', fn($slug) => $public->project($slug));
$router->get('/contact', fn() => $public->contact());
$router->post('/contact', fn() => $public->submitFeedback());
$router->post('/project/{slug}/comment', fn($slug) => $public->submitComment($slug));

// API routes
$router->post('/api/react/{id}', fn($id) => $api->react($id));

// Admin auth routes
$router->get('/admin/login', fn() => $auth->loginForm());
$router->post('/admin/login', fn() => $auth->login());
$router->get('/admin/logout', fn() => $auth->logout());
$router->post('/admin/logout', fn() => $auth->logout());
$router->get('/admin/forgot-password', fn() => $auth->forgotPasswordForm());
$router->post('/admin/forgot-password', fn() => $auth->forgotPassword());
$router->get('/admin/reset-password', fn() => $auth->resetPasswordForm());
$router->post('/admin/reset-password', fn() => $auth->resetPassword());

// Admin panel routes
$router->get('/admin', fn() => redirect(baseUrl() . '/admin/dashboard'));
$router->get('/admin/dashboard', fn() => $admin->dashboard());
$router->get('/admin/projects', fn() => $admin->projects());
$router->get('/admin/projects/create', fn() => $admin->projectCreateForm());
$router->post('/admin/projects/create', fn() => $admin->projectCreate());
$router->get('/admin/projects/edit/{id}', fn($id) => $admin->projectEditForm($id));
$router->post('/admin/projects/edit/{id}', fn($id) => $admin->projectUpdate($id));
$router->post('/admin/projects/delete/{id}', fn($id) => $admin->projectDelete($id));
$router->get('/admin/images', fn() => $admin->images());
$router->post('/admin/images/upload', fn() => $admin->imageUpload());
$router->post('/admin/images/replace/{id}', fn($id) => $admin->imageReplace($id));
$router->post('/admin/images/delete/{id}', fn($id) => $admin->imageDelete($id));
$router->get('/admin/content', fn() => $admin->content());
$router->post('/admin/content', fn() => $admin->contentUpdate());
$router->get('/admin/comments', fn() => $admin->comments());
$router->post('/admin/comments/delete/{id}', fn($id) => $admin->commentDelete($id));
$router->get('/admin/feedback', fn() => $admin->feedback());
$router->post('/admin/feedback/delete/{id}', fn($id) => $admin->feedbackDelete($id));
$router->post('/admin/feedback/read/{id}', fn($id) => $admin->feedbackMarkRead($id));

$uri = $_SERVER['REQUEST_URI'] ?? '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$router->dispatch($method, $uri);
