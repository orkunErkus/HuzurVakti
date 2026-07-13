<?php

namespace App\Middleware;

class AdminMiddleware
{
    public function handle(): bool
    {
        $user = $_SESSION['user'] ?? null;

        if (!$user || !in_array($user['role'] ?? '', ['admin', 'super_admin'])) {
            $isApi = str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/api/');

            if ($isApi) {
                http_response_code(403);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success' => false,
                    'message' => 'Yetkiniz yok.',
                ]);
                exit;
            }

            http_response_code(403);
            require ROOT_PATH . '/resources/views/errors/403.php';
            exit;
        }

        return true;
    }
}
