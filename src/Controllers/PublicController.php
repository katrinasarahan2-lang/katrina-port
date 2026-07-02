<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Comment;
use App\Models\Feedback;
use App\Models\Project;
use App\Models\Reaction;
use App\Models\ProjectImage;
use App\Models\Setting;
use App\CSRF;
use App\Validator;

class PublicController
{
    public function home(): void
    {
        $settings = Setting::getAll();
        $featuredProjects = Project::featured(6);

        view('public/home', [
            'title' => $settings['hero_title'] ?? 'Portfolio',
            'settings' => $settings,
            'featuredProjects' => $featuredProjects,
        ]);
    }

    public function about(): void
    {
        $settings = Setting::getAll();

        view('public/about', [
            'title' => 'About Me',
            'settings' => $settings,
        ]);
    }

    public function portfolio(): void
    {
        $settings = Setting::getAll();
        $category = query('category') ? (string) query('category') : null;
        $search = query('search') ? trim((string) query('search')) : null;
        $page = max(1, (int) query('page', 1));
        $perPage = 9;

        $total = Project::countFiltered($category, $search);
        $pagination = paginate($total, $perPage, $page);
        $projects = Project::all($perPage, $pagination['offset'], $category, $search);
        $categories = Project::categories();

        view('public/portfolio', [
            'title' => 'Portfolio',
            'settings' => $settings,
            'projects' => $projects,
            'categories' => $categories,
            'currentCategory' => $category,
            'search' => $search,
            'pagination' => $pagination,
        ]);
    }

    public function project(string $slug): void
    {
        $project = Project::findBySlug($slug);

        if (!$project) {
            http_response_code(404);
            view('public/404', ['title' => 'Project Not Found']);
            return;
        }

        $settings = Setting::getAll();
        $images = ProjectImage::byProject((int) $project['id']);
        $comments = Comment::byProject((int) $project['id']);
        $reactions = Reaction::countsByProject((int) $project['id']);
        $shareUrl = baseUrl() . '/project/' . $project['slug'];

        view('public/project', [
            'title' => $project['title'],
            'settings' => $settings,
            'project' => $project,
            'images' => $images,
            'comments' => $comments,
            'reactions' => $reactions,
            'shareUrl' => $shareUrl,
        ]);
    }

    public function contact(): void
    {
        $settings = Setting::getAll();

        view('public/contact', [
            'title' => 'Contact',
            'settings' => $settings,
        ]);
    }

    public function submitFeedback(): void
    {
        if (!isPost() || !CSRF::verify()) {
            flash('error', 'Invalid request.');
            redirect(baseUrl() . '/contact');
        }

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'message' => trim($_POST['message'] ?? ''),
        ];

        setOld($data);

        $validator = new Validator($data);
        $validator->required('name', 'Name')
            ->required('email', 'Email')
            ->email('email', 'Email')
            ->required('message', 'Message')
            ->minLength('message', 10, 'Message')
            ->maxLength('message', 2000, 'Message');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            redirect(baseUrl() . '/contact');
        }

        Feedback::create($data['name'], $data['email'], $data['message']);
        clearOld();
        flash('success', 'Thank you for your feedback! I will get back to you soon.');
        redirect(baseUrl() . '/contact');
    }

    public function submitComment(string $slug): void
    {
        if (!isPost() || !CSRF::verify()) {
            jsonResponse(['success' => false, 'message' => 'Invalid request.'], 400);
        }

        $project = Project::findBySlug($slug);
        if (!$project) {
            jsonResponse(['success' => false, 'message' => 'Project not found.'], 404);
        }

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'comment' => trim($_POST['comment'] ?? ''),
        ];

        $validator = new Validator($data);
        $validator->required('name', 'Name')
            ->required('comment', 'Comment')
            ->minLength('comment', 3, 'Comment')
            ->maxLength('comment', 1000, 'Comment');

        if ($data['email'] !== '') {
            $validator->email('email', 'Email');
        }

        if ($validator->fails()) {
            jsonResponse(['success' => false, 'message' => $validator->firstError()], 422);
        }

        $id = Comment::create(
            (int) $project['id'],
            $data['name'],
            $data['email'] ?: null,
            $data['comment']
        );

        jsonResponse([
            'success' => true,
            'message' => 'Comment posted successfully!',
            'comment' => [
                'id' => $id,
                'name' => $data['name'],
                'comment' => $data['comment'],
                'created_at' => date('M j, Y g:i A'),
            ],
        ]);
    }
}
