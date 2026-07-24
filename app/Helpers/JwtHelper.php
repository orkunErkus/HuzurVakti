<?php

namespace App\Helpers;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtHelper
{
    private static string $secret = '';
    private static int $expiry = 315360000;
    private static int $refreshExpiry = 315360000;

    public static function init(): void
    {
        self::$secret = env('JWT_SECRET', 'default-secret');
        self::$expiry = (int) env('JWT_EXPIRY', 900);
        self::$refreshExpiry = (int) env('JWT_REFRESH_EXPIRY', 2592000);
    }

    public static function generateToken(array $payload): string
    {
        self::init();

        $now = time();
        $payload['iat'] = $now;
        $payload['exp'] = $now + self::$expiry;
        $payload['iss'] = env('APP_URL', 'http://localhost:8000');

        return JWT::encode($payload, self::$secret, 'HS256');
    }

    public static function generateRefreshToken(array $payload): string
    {
        self::init();

        $now = time();
        $payload['iat'] = $now;
        $payload['exp'] = $now + self::$refreshExpiry;
        $payload['type'] = 'refresh';
        $payload['iss'] = env('APP_URL', 'http://localhost:8000');

        return JWT::encode($payload, self::$secret, 'HS256');
    }

    public static function decodeToken(string $token): ?array
    {
        self::init();

        try {
            $decoded = JWT::decode($token, new Key(self::$secret, 'HS256'));
            return (array) $decoded;
        } catch (\Exception $e) {
            return null;
        }
    }

    public static function getTokenFromRequest(): ?string
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

        if (preg_match('/Bearer\s+(.+)$/i', $header, $matches)) {
            return $matches[1];
        }

        return $_COOKIE['access_token'] ?? null;
    }

    public static function getUserFromToken(): ?array
    {
        $token = self::getTokenFromRequest();
        if (!$token) {
            return null;
        }

        $payload = self::decodeToken($token);
        if (!$payload || ($payload['type'] ?? '') === 'refresh') {
            return null;
        }

        $userId = $payload['user_id'] ?? null;
        if (!$userId) {
            return null;
        }

        $db = \App\Core\Database::getInstance();
        return $db->fetch("SELECT * FROM users WHERE id = ? AND status = 'active'", [$userId]);
    }

    public static function setTokenCookies(string $token, string $refreshToken): void
    {
        $secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
        $sameSite = 'Strict';

        setcookie('access_token', $token, [
            'expires' => time() + self::$expiry,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => $sameSite,
        ]);

        setcookie('refresh_token', $refreshToken, [
            'expires' => time() + self::$refreshExpiry,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => $sameSite,
        ]);
    }

    public static function clearTokenCookies(): void
    {
        setcookie('access_token', '', time() - 3600, '/');
        setcookie('refresh_token', '', time() - 3600, '/');
    }
}
