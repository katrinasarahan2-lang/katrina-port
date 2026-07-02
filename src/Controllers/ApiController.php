<?php

declare(strict_types=1);

namespace App\Controllers;

use App\CSRF;
use App\Models\Project;
use App\Models\Reaction;

class ApiController
{
    public function react(string $projectId): void
    {
        if (!isPost()) {
            jsonResponse(['success' => false, 'message' => 'Method not allowed.'], 405);
        }

        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $type = $input['type'] ?? '';
        $csrfToken = $input['_csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

        if (!CSRF::validate($csrfToken)) {
            jsonResponse(['success' => false, 'message' => 'Invalid CSRF token.'], 403);
        }

        $project = Project::findById((int) $projectId);
        if (!$project) {
            jsonResponse(['success' => false, 'message' => 'Project not found.'], 404);
        }

        if (!in_array($type, ['like', 'love', 'clap'], true)) {
            jsonResponse(['success' => false, 'message' => 'Invalid reaction type.'], 422);
        }

        $result = Reaction::toggle((int) $projectId, $type, hashIp(clientIp()));

        jsonResponse([
            'success' => true,
            'action' => $result['action'],
            'counts' => $result['counts'],
        ]);
    }
}
