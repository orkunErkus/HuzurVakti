<?php

namespace App\Middleware;

use App\Core\Database;

class RateLimitMiddleware
{
    public function handle(): bool
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $uri = $_SERVER['REQUEST_URI'];
        $maxAttempts = (int) env('RATE_LIMIT_MAX', 60);
        $window = (int) env('RATE_LIMIT_WINDOW', 60);

        $db = Database::getInstance();

        $db->query(
            "DELETE FROM rate_limits WHERE window_start < DATE_SUB(NOW(), INTERVAL ? SECOND)",
            [$window]
        );

        $result = $db->fetch(
            "SELECT id, attempts FROM rate_limits WHERE ip_address = ? AND endpoint = ? AND window_start >= DATE_SUB(NOW(), INTERVAL ? SECOND)",
            [$ip, $uri, $window]
        );

        if ($result) {
            if ($result['attempts'] >= $maxAttempts) {
                http_response_code(429);
                header('Content-Type: application/json; charset=utf-8');
                header('Retry-After: ' . $window);
                echo json_encode([
                    'success' => false,
                    'message' => 'Çok fazla istek gönderdiniz. Lütfen bekleyin.',
                ]);
                exit;
            }

            $db->query(
                "UPDATE rate_limits SET attempts = attempts + 1 WHERE id = ?",
                [$result['id']]
            );
        } else {
            $db->insert('rate_limits', [
                'ip_address' => $ip,
                'endpoint' => $uri,
                'attempts' => 1,
                'window_start' => date('Y-m-d H:i:s'),
            ]);
        }

        return true;
    }
}
