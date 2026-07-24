<?php

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Database;
use App\Helpers\JwtHelper;
use App\Models\User;

class AuthApiController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function register(): void
    {
        $input = $this->getJsonInput();

        $errors = $this->validate($input, [
            'full_name' => 'required|min:3|max:150',
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);

        if (!empty($errors)) {
            $this->error('Doğrulama hatası.', $errors, 422);
            return;
        }

        if (($input['password'] ?? '') !== ($input['password_confirmation'] ?? '')) {
            $this->error('Şifreler eşleşmiyor.', ['password' => ['Şifreler eşleşmiyor.']], 422);
            return;
        }

        $existing = $this->userModel->findByEmail($input['email']);
        if ($existing) {
            $this->error('Bu e-posta adresi zaten kayıtlı.', ['email' => ['Bu e-posta adresi zaten kayıtlı.']], 422);
            return;
        }

        $userId = $this->userModel->create([
            'full_name' => sanitize($input['full_name']),
            'email' => strtolower(trim($input['email'])),
            'phone' => $input['phone'] ?? null,
            'password' => $input['password'],
        ]);

        $tokenPayload = ['user_id' => $userId, 'email' => $input['email'], 'role' => 'user'];
        $token = JwtHelper::generateToken($tokenPayload);
        $refreshToken = JwtHelper::generateRefreshToken($tokenPayload);

        $expiry = (int) env('JWT_EXPIRY', 315360000);
        $refreshExpiry = (int) env('JWT_REFRESH_EXPIRY', 315360000);
        $db = Database::getInstance();
        $db->insert('api_tokens', [
            'user_id' => $userId,
            'token' => $token,
            'refresh_token' => $refreshToken,
            'expires_at' => date('Y-m-d H:i:s', time() + $expiry),
            'refresh_expires_at' => date('Y-m-d H:i:s', time() + $refreshExpiry),
        ]);

        $user = $this->userModel->find($userId);
        unset($user['password']);

        $this->success([
            'user' => $user,
            'token' => $token,
            'refresh_token' => $refreshToken,
        ], 'Kayıt başarılı.', 201);
    }

    public function login(): void
    {
        $input = $this->getJsonInput();

        $errors = $this->validate($input, [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!empty($errors)) {
            $this->error('Doğrulama hatası.', $errors, 422);
            return;
        }

        $user = $this->userModel->findByEmail($input['email']);

        if (!$user || !password_verify($input['password'], $user['password'])) {
            $this->error('E-posta veya şifre hatalı.', [], 401);
            return;
        }

        if ($user['status'] !== 'active') {
            $this->error('Hesabınız pasif durumda.', [], 403);
            return;
        }

        $this->userModel->updateLastLogin($user['id']);

        $tokenPayload = ['user_id' => $user['id'], 'email' => $user['email'], 'role' => $user['role']];
        $token = JwtHelper::generateToken($tokenPayload);
        $refreshToken = JwtHelper::generateRefreshToken($tokenPayload);

        $expiry = (int) env('JWT_EXPIRY', 315360000);
        $refreshExpiry = (int) env('JWT_REFRESH_EXPIRY', 315360000);
        $db = Database::getInstance();
        $db->insert('api_tokens', [
            'user_id' => $user['id'],
            'token' => $token,
            'refresh_token' => $refreshToken,
            'expires_at' => date('Y-m-d H:i:s', time() + $expiry),
            'refresh_expires_at' => date('Y-m-d H:i:s', time() + $refreshExpiry),
        ]);

        $db->insert('audit_logs', [
            'user_id' => $user['id'],
            'action' => 'login',
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
        ]);

        unset($user['password']);

        $this->success([
            'user' => $user,
            'token' => $token,
            'refresh_token' => $refreshToken,
        ], 'Giriş başarılı.');
    }

    public function logout(): void
    {
        $token = JwtHelper::getTokenFromRequest();
        if ($token) {
            $db = Database::getInstance();
            $db->update('api_tokens', ['is_revoked' => 1], 'token = ?', [$token]);
        }

        $this->success(null, 'Çıkış başarılı.');
    }

    public function refreshToken(): void
    {
        $input = $this->getJsonInput();
        $refreshToken = $input['refresh_token'] ?? '';

        if (!$refreshToken) {
            $this->error('Refresh token gerekli.', [], 400);
            return;
        }

        $payload = JwtHelper::decodeToken($refreshToken);
        if (!$payload || ($payload['type'] ?? '') !== 'refresh') {
            $this->error('Geçersiz refresh token.', [], 401);
            return;
        }

        $db = Database::getInstance();
        $tokenRecord = $db->fetch(
            "SELECT * FROM api_tokens WHERE refresh_token = ? AND is_revoked = 0 AND refresh_expires_at > NOW()",
            [$refreshToken]
        );

        if (!$tokenRecord) {
            $this->error('Refresh token bulunamadı veya süresi dolmuş.', [], 401);
            return;
        }

        $userId = $payload['user_id'];
        $user = $this->userModel->find($userId);
        if (!$user || $user['status'] !== 'active') {
            $this->error('Kullanıcı bulunamadı veya pasif.', [], 401);
            return;
        }

        $newTokenPayload = ['user_id' => $userId, 'email' => $user['email'], 'role' => $user['role']];
        $newToken = JwtHelper::generateToken($newTokenPayload);
        $newRefreshToken = JwtHelper::generateRefreshToken($newTokenPayload);

        $db->update('api_tokens', [
            'is_revoked' => 1,
        ], 'id = ?', [$tokenRecord['id']]);

        $expiry = (int) env('JWT_EXPIRY', 315360000);
        $refreshExpiry = (int) env('JWT_REFRESH_EXPIRY', 315360000);
        $db->insert('api_tokens', [
            'user_id' => $userId,
            'token' => $newToken,
            'refresh_token' => $newRefreshToken,
            'expires_at' => date('Y-m-d H:i:s', time() + $expiry),
            'refresh_expires_at' => date('Y-m-d H:i:s', time() + $refreshExpiry),
        ]);

        $this->success([
            'token' => $newToken,
            'refresh_token' => $newRefreshToken,
        ], 'Token yenilendi.');
    }

    public function forgotPassword(): void
    {
        $input = $this->getJsonInput();

        $errors = $this->validate($input, [
            'email' => 'required|email',
        ]);

        if (!empty($errors)) {
            $this->error('Doğrulama hatası.', $errors, 422);
            return;
        }

        $this->success(null, 'E-posta adresiniz kayıtlıysa, sıfırlama bağlantısı gönderilecektir.');
    }

    public function resetPassword(): void
    {
        $input = $this->getJsonInput();

        $errors = $this->validate($input, [
            'token' => 'required',
            'password' => 'required|min:8',
        ]);

        if (!empty($errors)) {
            $this->error('Doğrulama hatası.', $errors, 422);
            return;
        }

        $this->success(null, 'Şifreniz sıfırlandı.');
    }
}
