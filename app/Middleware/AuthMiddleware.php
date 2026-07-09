<?php

namespace App\Middleware;

use App\Helpers\JwtHelper;

class AuthMiddleware
{
    public function handle(): bool
    {
        $user = JwtHelper::getUserFromToken();

        if (!$user) {
            $isApi = str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/api/');

            if ($isApi) {
                http_response_code(401);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success' => false,
                    'message' => 'Lütfen giriş yapın.',
                ]);
                exit;
            }

            redirect('/giris');
            return false;
        }

        $_SESSION['user'] = $user;
        return true;
    }
}
