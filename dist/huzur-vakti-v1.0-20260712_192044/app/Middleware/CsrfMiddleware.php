<?php

namespace App\Middleware;

class CsrfMiddleware
{
    public function handle(): bool
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            return true;
        }

        if (str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/api/')) {
            $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
            if (str_contains($contentType, 'application/json')) {
                return true;
            }
        }

        if (!csrf_verify()) {
            http_response_code(419);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'message' => 'CSRF token geçersiz.',
            ]);
            exit;
        }

        return true;
    }
}
