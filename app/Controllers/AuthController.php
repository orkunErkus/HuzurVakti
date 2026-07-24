<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Helpers\JwtHelper;
use App\Models\User;

class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function loginForm(): void
    {
        if ($this->isLoggedIn()) {
            $this->redirect('/');
        }

        $this->view('auth/login', [
            'title' => 'Giriş Yap - Huzur Vakti',
            'csrf_token' => csrf_token(),
        ]);
    }

    public function login(): void
    {
        $input = $this->getInput();

        $errors = $this->validate($input, [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (!empty($errors)) {
            $this->view('auth/login', [
                'title' => 'Giriş Yap - Huzur Vakti',
                'errors' => $errors,
                'old' => $input,
                'csrf_token' => csrf_token(),
            ]);
            return;
        }

        $user = $this->userModel->findByEmail($input['email']);

        if (!$user || !password_verify($input['password'], $user['password'])) {
            $this->view('auth/login', [
                'title' => 'Giriş Yap - Huzur Vakti',
                'errors' => ['email' => ['E-posta veya şifre hatalı.']],
                'old' => $input,
                'csrf_token' => csrf_token(),
            ]);
            return;
        }

        if ($user['status'] !== 'active') {
            $this->view('auth/login', [
                'title' => 'Giriş Yap - Huzur Vakti',
                'errors' => ['email' => ['Hesabınız pasif durumda.']],
                'old' => $input,
                'csrf_token' => csrf_token(),
            ]);
            return;
        }

        $this->userModel->updateLastLogin($user['id']);

        $tokenPayload = ['user_id' => $user['id'], 'email' => $user['email'], 'role' => $user['role']];
        $token = JwtHelper::generateToken($tokenPayload);
        $refreshToken = JwtHelper::generateRefreshToken($tokenPayload);

        $db = Database::getInstance();
        $expiry = (int) env('JWT_EXPIRY', 315360000);
        $refreshExpiry = (int) env('JWT_REFRESH_EXPIRY', 315360000);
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

        JwtHelper::setTokenCookies($token, $refreshToken);

        unset($user['password']);
        $_SESSION['user'] = $user;

        $this->redirect('/');
    }

    public function registerForm(): void
    {
        if ($this->isLoggedIn()) {
            $this->redirect('/');
        }

        $this->view('auth/register', [
            'title' => 'Kayıt Ol - Huzur Vakti',
            'csrf_token' => csrf_token(),
        ]);
    }

    public function register(): void
    {
        $input = $this->getInput();

        $errors = $this->validate($input, [
            'full_name' => 'required|min:3|max:150',
            'email' => 'required|email',
            'password' => 'required|min:8',
            'password_confirmation' => 'required',
        ]);

        if (!empty($errors)) {
            $this->view('auth/register', [
                'title' => 'Kayıt Ol - Huzur Vakti',
                'errors' => $errors,
                'old' => $input,
                'csrf_token' => csrf_token(),
            ]);
            return;
        }

        if (($input['password'] ?? '') !== ($input['password_confirmation'] ?? '')) {
            $errors['password'] = ['Şifreler eşleşmiyor.'];
            $this->view('auth/register', [
                'title' => 'Kayıt Ol - Huzur Vakti',
                'errors' => $errors,
                'old' => $input,
                'csrf_token' => csrf_token(),
            ]);
            return;
        }

        $existing = $this->userModel->findByEmail($input['email']);
        if ($existing) {
            $errors['email'] = ['Bu e-posta adresi zaten kayıtlı.'];
            $this->view('auth/register', [
                'title' => 'Kayıt Ol - Huzur Vakti',
                'errors' => $errors,
                'old' => $input,
                'csrf_token' => csrf_token(),
            ]);
            return;
        }

        $userId = $this->userModel->create([
            'full_name' => $input['full_name'],
            'email' => $input['email'],
            'phone' => $input['phone'] ?? null,
            'password' => $input['password'],
        ]);

        $tokenPayload = ['user_id' => $userId, 'email' => $input['email'], 'role' => 'user'];
        $token = JwtHelper::generateToken($tokenPayload);
        $refreshToken = JwtHelper::generateRefreshToken($tokenPayload);

        $db = Database::getInstance();
        $expiry = (int) env('JWT_EXPIRY', 315360000);
        $refreshExpiry = (int) env('JWT_REFRESH_EXPIRY', 315360000);
        $db->insert('api_tokens', [
            'user_id' => $userId,
            'token' => $token,
            'refresh_token' => $refreshToken,
            'expires_at' => date('Y-m-d H:i:s', time() + $expiry),
            'refresh_expires_at' => date('Y-m-d H:i:s', time() + $refreshExpiry),
        ]);

        $user = $this->userModel->find($userId);
        unset($user['password']);
        $_SESSION['user'] = $user;

        JwtHelper::setTokenCookies($token, $refreshToken);

        $this->redirect('/');
    }

    public function logout(): void
    {
        $user = $this->getAuthUser();

        if ($user) {
            $db = Database::getInstance();
            $db->update('api_tokens', ['is_revoked' => 1], 'user_id = ?', [$user['id']]);

            $db->insert('audit_logs', [
                'user_id' => $user['id'],
                'action' => 'logout',
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            ]);
        }

        JwtHelper::clearTokenCookies();
        session_destroy();

        $this->redirect('/giris');
    }

    public function forgotPasswordForm(): void
    {
        $this->view('auth/forgot-password', [
            'title' => 'Şifre Sıfırlama - Huzur Vakti',
            'csrf_token' => csrf_token(),
        ]);
    }

    public function forgotPassword(): void
    {
        $input = $this->getInput();

        $errors = $this->validate($input, [
            'email' => 'required|email',
        ]);

        if (!empty($errors)) {
            $this->view('auth/forgot-password', [
                'title' => 'Şifre Sıfırlama - Huzur Vakti',
                'errors' => $errors,
                'old' => $input,
                'csrf_token' => csrf_token(),
            ]);
            return;
        }

        $user = $this->userModel->findByEmail($input['email']);

        $this->view('auth/forgot-password', [
            'title' => 'Şifre Sıfırlama - Huzur Vakti',
            'success' => 'E-posta adresiniz kayıtlıysa, sıfırlama bağlantısı gönderilecektir.',
            'csrf_token' => csrf_token(),
        ]);
    }
}
