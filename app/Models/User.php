<?php

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected string $table = 'users';
    protected array $fillable = [
        'uuid', 'full_name', 'email', 'phone', 'avatar', 'password',
        'role', 'status', 'language', 'theme', 'notification_enabled',
        'email_verified_at', 'last_login',
    ];
    protected array $hidden = ['password'];

    public function findByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }

    public function findByUuid(string $uuid): ?array
    {
        return $this->where('uuid', $uuid)->first();
    }

    public function create(array $data): int
    {
        $data['uuid'] = generate_uuid();
        $data['password'] = password_hash($data['password'], PASSWORD_ARGON2ID);
        $data['created_at'] = now();
        $data['updated_at'] = now();

        $id = parent::create($data);

        $db = \App\Core\Database::getInstance();
        $db->insert('user_settings', [
            'user_id' => $id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $id;
    }

    public function verifyPassword(string $password): bool
    {
        $user = $this->getCurrentUser();
        if (!$user) return false;
        return password_verify($password, $user['password']);
    }

    public function getCurrentUser(): ?array
    {
        if (isset($_SESSION['user']['id'])) {
            return $this->find($_SESSION['user']['id']);
        }
        return null;
    }

    public function updateLastLogin(int $userId): void
    {
        $this->updateById($userId, ['last_login' => now()]);
    }

    public function getSettings(int $userId): ?array
    {
        $db = \App\Core\Database::getInstance();
        return $db->fetch("SELECT * FROM user_settings WHERE user_id = ?", [$userId]);
    }

    public function updateSettings(int $userId, array $data): bool
    {
        $db = \App\Core\Database::getInstance();
        $existing = $db->fetch("SELECT id FROM user_settings WHERE user_id = ?", [$userId]);

        if ($existing) {
            $data['updated_at'] = now();
            $db->update('user_settings', $data, 'user_id = ?', [$userId]);
            return true;
        }

        $data['user_id'] = $userId;
        $data['created_at'] = now();
        $data['updated_at'] = now();
        $db->insert('user_settings', $data);
        return true;
    }

    public function countAll(): int
    {
        return $this->count();
    }

    public function countActive(): int
    {
        return $this->where('status', 'active')->count();
    }

    public function countTodayLogins(): int
    {
        $db = \App\Core\Database::getInstance();
        $result = $db->fetch("SELECT COUNT(*) as cnt FROM users WHERE DATE(last_login) = CURDATE()");
        return (int) ($result['cnt'] ?? 0);
    }

    public function paginateUsers(int $page = 1, int $perPage = 15, string $search = ''): array
    {
        $db = \App\Core\Database::getInstance();
        $offset = ($page - 1) * $perPage;

        $where = '1=1';
        $params = [];

        if ($search) {
            $where .= " AND (full_name LIKE ? OR email LIKE ? OR phone LIKE ?)";
            $searchParam = "%{$search}%";
            $params = [$searchParam, $searchParam, $searchParam];
        }

        $total = (int) $db->fetch("SELECT COUNT(*) as cnt FROM users WHERE {$where}", $params)['cnt'];

        $data = $db->fetchAll(
            "SELECT id, uuid, full_name, email, phone, role, status, last_login, created_at
             FROM users WHERE {$where} ORDER BY created_at DESC LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        return [
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage),
        ];
    }
}
