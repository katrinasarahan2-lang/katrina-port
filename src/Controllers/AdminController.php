<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Auth;
use App\CSRF;
use App\FileUploader;
use App\Models\Comment;
use App\Models\Feedback;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Reaction;
use App\Models\Setting;
use App\Validator;

class AdminController
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function dashboard(): void
    {
        Auth::requireAuth();

        view('admin/dashboard', [
            'title' => 'Dashboard',
            'stats' => [
                'projects' => Project::count(),
                'images' => ProjectImage::count(),
                'comments' => Comment::count(),
                'feedback' => Feedback::count(),
                'reactions' => Reaction::count(),
            ],
            'recentFeedback' => Feedback::all(5, 0),
            'recentComments' => Comment::all(5, 0),
        ], 'admin');
    }

    public function projects(): void
    {
        Auth::requireAuth();

        $search = query('search') ? trim((string) query('search')) : null;
        $page = max(1, (int) query('page', 1));
        $perPage = 10;

        $total = Project::countFiltered(null, $search);
        $pagination = paginate($total, $perPage, $page);
        $projects = Project::all($perPage, $pagination['offset'], null, $search);

        view('admin/projects/index', [
            'title' => 'Projects',
            'projects' => $projects,
            'search' => $search,
            'pagination' => $pagination,
        ], 'admin');
    }

    public function projectCreateForm(): void
    {
        Auth::requireAuth();

        view('admin/projects/form', [
            'title' => 'Add Project',
            'project' => null,
            'categories' => Project::categories(),
        ], 'admin');
    }

    public function projectCreate(): void
    {
        Auth::requireAuth();

        if (!isPost() || !CSRF::verify()) {
            flash('error', 'Invalid request.');
            redirect(baseUrl() . '/admin/projects/create');
        }

        $data = $this->getProjectData();
        setOld($data);

        $validator = new Validator($data);
        $validator->required('title', 'Title');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            redirect(baseUrl() . '/admin/projects/create');
        }

        $slug = slugify($data['title']);
        $existing = Project::findBySlug($slug);
        if ($existing) {
            $slug .= '-' . time();
        }

        $projectId = Project::create([
            'title' => $data['title'],
            'slug' => $slug,
            'description' => $data['description'],
            'category' => $data['category'],
            'featured' => $data['featured'],
            'sort_order' => (int) $data['sort_order'],
        ]);

        $this->handleProjectImages($projectId);

        clearOld();
        flash('success', 'Project created successfully.');
        redirect(baseUrl() . '/admin/projects');
    }

    public function projectEditForm(string $id): void
    {
        Auth::requireAuth();

        $project = Project::findById((int) $id);
        if (!$project) {
            flash('error', 'Project not found.');
            redirect(baseUrl() . '/admin/projects');
        }

        $images = ProjectImage::byProject((int) $id);

        view('admin/projects/form', [
            'title' => 'Edit Project',
            'project' => $project,
            'images' => $images,
            'categories' => Project::categories(),
        ], 'admin');
    }

    public function projectUpdate(string $id): void
    {
        Auth::requireAuth();

        $project = Project::findById((int) $id);
        if (!$project) {
            flash('error', 'Project not found.');
            redirect(baseUrl() . '/admin/projects');
        }

        if (!isPost() || !CSRF::verify()) {
            flash('error', 'Invalid request.');
            redirect(baseUrl() . '/admin/projects/edit/' . $id);
        }

        $data = $this->getProjectData();
        setOld($data);

        $validator = new Validator($data);
        $validator->required('title', 'Title');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            redirect(baseUrl() . '/admin/projects/edit/' . $id);
        }

        $slug = slugify($data['title']);
        $existing = Project::findBySlug($slug);
        if ($existing && (int) $existing['id'] !== (int) $id) {
            $slug .= '-' . time();
        }

        Project::update((int) $id, [
            'title' => $data['title'],
            'slug' => $slug,
            'description' => $data['description'],
            'category' => $data['category'],
            'featured' => $data['featured'],
            'sort_order' => (int) $data['sort_order'],
        ]);

        $this->handleProjectImages((int) $id);

        clearOld();
        flash('success', 'Project updated successfully.');
        redirect(baseUrl() . '/admin/projects');
    }

    public function projectDelete(string $id): void
    {
        Auth::requireAuth();

        if (!isPost() || !CSRF::verify()) {
            flash('error', 'Invalid request.');
            redirect(baseUrl() . '/admin/projects');
        }

        Project::delete((int) $id);
        flash('success', 'Project deleted successfully.');
        redirect(baseUrl() . '/admin/projects');
    }

    public function images(): void
    {
        Auth::requireAuth();

        $projectId = query('project') ? (int) query('project') : null;
        $projects = Project::all();
        $images = [];

        if ($projectId) {
            $images = ProjectImage::byProject($projectId);
        }

        view('admin/images/index', [
            'title' => 'Image Management',
            'projects' => $projects,
            'images' => $images,
            'selectedProject' => $projectId,
        ], 'admin');
    }

    public function imageUpload(): void
    {
        Auth::requireAuth();

        if (!isPost() || !CSRF::verify()) {
            flash('error', 'Invalid request.');
            redirect(baseUrl() . '/admin/images');
        }

        $projectId = (int) ($_POST['project_id'] ?? 0);
        $project = Project::findById($projectId);

        if (!$project) {
            flash('error', 'Please select a valid project.');
            redirect(baseUrl() . '/admin/images');
        }

        if (empty($_FILES['image']['name'])) {
            flash('error', 'Please select an image to upload.');
            redirect(baseUrl() . '/admin/images?project=' . $projectId);
        }

        $uploader = new FileUploader($this->config);
        $result = $uploader->upload($_FILES['image']);

        if (!$result['success']) {
            flash('error', $result['error']);
            redirect(baseUrl() . '/admin/images?project=' . $projectId);
        }

        $isPrimary = isset($_POST['is_primary']);
        ProjectImage::create(
            $projectId,
            $result['filename'],
            trim($_POST['alt_text'] ?? ''),
            $isPrimary
        );

        flash('success', 'Image uploaded successfully.');
        redirect(baseUrl() . '/admin/images?project=' . $projectId);
    }

    public function imageReplace(string $id): void
    {
        Auth::requireAuth();

        if (!isPost() || !CSRF::verify()) {
            flash('error', 'Invalid request.');
            redirect(baseUrl() . '/admin/images');
        }

        $image = ProjectImage::findById((int) $id);
        if (!$image) {
            flash('error', 'Image not found.');
            redirect(baseUrl() . '/admin/images');
        }

        if (empty($_FILES['image']['name'])) {
            flash('error', 'Please select an image to upload.');
            redirect(baseUrl() . '/admin/images?project=' . $image['project_id']);
        }

        $uploader = new FileUploader($this->config);
        $result = $uploader->upload($_FILES['image'], $image['filename']);

        if (!$result['success']) {
            flash('error', $result['error']);
            redirect(baseUrl() . '/admin/images?project=' . $image['project_id']);
        }

        ProjectImage::replaceFilename((int) $id, $result['filename']);
        flash('success', 'Image replaced successfully.');
        redirect(baseUrl() . '/admin/images?project=' . $image['project_id']);
    }

    public function imageDelete(string $id): void
    {
        Auth::requireAuth();

        if (!isPost() || !CSRF::verify()) {
            flash('error', 'Invalid request.');
            redirect(baseUrl() . '/admin/images');
        }

        $image = ProjectImage::findById((int) $id);
        $projectId = $image ? $image['project_id'] : null;

        ProjectImage::delete((int) $id);
        flash('success', 'Image deleted successfully.');
        redirect(baseUrl() . '/admin/images' . ($projectId ? '?project=' . $projectId : ''));
    }

    public function content(): void
    {
        Auth::requireAuth();

        view('admin/content', [
            'title' => 'Content Management',
            'settings' => Setting::getAll(),
        ], 'admin');
    }

    public function contentUpdate(): void
    {
        Auth::requireAuth();

        if (!isPost() || !CSRF::verify()) {
            flash('error', 'Invalid request.');
            redirect(baseUrl() . '/admin/content');
        }

        $settings = [
            'hero_title' => trim($_POST['hero_title'] ?? ''),
            'hero_subtitle' => trim($_POST['hero_subtitle'] ?? ''),
            'hero_description' => trim($_POST['hero_description'] ?? ''),
            'hero_cta_text' => trim($_POST['hero_cta_text'] ?? ''),
            'hero_cta_link' => trim($_POST['hero_cta_link'] ?? ''),
            'about_title' => trim($_POST['about_title'] ?? ''),
            'about_content' => trim($_POST['about_content'] ?? ''),
            'contact_phone' => trim($_POST['contact_phone'] ?? ''),
            'contact_email' => trim($_POST['contact_email'] ?? ''),
            'contact_address' => trim($_POST['contact_address'] ?? ''),
            'social_facebook' => trim($_POST['social_facebook'] ?? ''),
            'social_twitter' => trim($_POST['social_twitter'] ?? ''),
            'social_linkedin' => trim($_POST['social_linkedin'] ?? ''),
            'social_instagram' => trim($_POST['social_instagram'] ?? ''),
            'social_github' => trim($_POST['social_github'] ?? ''),
            'footer_text' => trim($_POST['footer_text'] ?? ''),
            'footer_tagline' => trim($_POST['footer_tagline'] ?? ''),
        ];

        // Handle skills (comma-separated or JSON)
        $skillsRaw = trim($_POST['skills'] ?? '');
        if ($skillsRaw !== '') {
            $skills = array_map('trim', explode(',', $skillsRaw));
            $settings['skills'] = json_encode(array_filter($skills));
        }

        // Handle services JSON
        $servicesJson = trim($_POST['services_json'] ?? '');
        if ($servicesJson !== '') {
            $decoded = json_decode($servicesJson, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $settings['services'] = $servicesJson;
            }
        }

        Setting::setMany($settings);
        flash('success', 'Content updated successfully.');
        redirect(baseUrl() . '/admin/content');
    }

    public function comments(): void
    {
        Auth::requireAuth();

        $search = query('search') ? trim((string) query('search')) : null;
        $page = max(1, (int) query('page', 1));
        $perPage = 15;

        $total = Comment::countAll($search);
        $pagination = paginate($total, $perPage, $page);
        $comments = Comment::all($perPage, $pagination['offset'], $search);

        view('admin/comments', [
            'title' => 'Comments',
            'comments' => $comments,
            'search' => $search,
            'pagination' => $pagination,
        ], 'admin');
    }

    public function commentDelete(string $id): void
    {
        Auth::requireAuth();

        if (!isPost() || !CSRF::verify()) {
            flash('error', 'Invalid request.');
            redirect(baseUrl() . '/admin/comments');
        }

        Comment::delete((int) $id);
        flash('success', 'Comment deleted successfully.');
        redirect(baseUrl() . '/admin/comments');
    }

    public function feedback(): void
    {
        Auth::requireAuth();

        $search = query('search') ? trim((string) query('search')) : null;
        $page = max(1, (int) query('page', 1));
        $perPage = 15;

        $total = Feedback::countAll($search);
        $pagination = paginate($total, $perPage, $page);
        $feedbackList = Feedback::all($perPage, $pagination['offset'], $search);

        view('admin/feedback', [
            'title' => 'Feedback',
            'feedbackList' => $feedbackList,
            'search' => $search,
            'pagination' => $pagination,
        ], 'admin');
    }

    public function feedbackDelete(string $id): void
    {
        Auth::requireAuth();

        if (!isPost() || !CSRF::verify()) {
            flash('error', 'Invalid request.');
            redirect(baseUrl() . '/admin/feedback');
        }

        Feedback::delete((int) $id);
        flash('success', 'Feedback deleted successfully.');
        redirect(baseUrl() . '/admin/feedback');
    }

    public function feedbackMarkRead(string $id): void
    {
        Auth::requireAuth();

        if (!isPost() || !CSRF::verify()) {
            flash('error', 'Invalid request.');
            redirect(baseUrl() . '/admin/feedback');
        }

        Feedback::markRead((int) $id);
        flash('success', 'Feedback marked as read.');
        redirect(baseUrl() . '/admin/feedback');
    }

    private function getProjectData(): array
    {
        return [
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'category' => trim($_POST['category'] ?? 'General'),
            'featured' => isset($_POST['featured']) ? 1 : 0,
            'sort_order' => trim($_POST['sort_order'] ?? '0'),
        ];
    }

    private function handleProjectImages(int $projectId): void
    {
        if (empty($_FILES['images']['name'][0])) {
            return;
        }

        $uploader = new FileUploader($this->config);
        $files = $_FILES['images'];
        $count = count($files['name']);

        for ($i = 0; $i < $count; $i++) {
            if ($files['error'][$i] !== UPLOAD_ERR_OK) {
                continue;
            }

            $file = [
                'name' => $files['name'][$i],
                'type' => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error' => $files['error'][$i],
                'size' => $files['size'][$i],
            ];

            $result = $uploader->upload($file);
            if ($result['success']) {
                ProjectImage::create($projectId, $result['filename'], '', $i === 0);
            }
        }
    }
}
