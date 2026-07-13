<?php

namespace App\Core;

abstract class Controller
{
    protected function view(string $view, array $data = []): void
    {
        extract($data);
        $viewPath = ROOT_PATH . "/resources/views/{$view}.php";

        if (!file_exists($viewPath)) {
            throw new \RuntimeException("Görünüm bulunamadı: {$view}");
        }

        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        require ROOT_PATH . '/resources/views/layouts/main.php';
    }

    protected function viewAdmin(string $view, array $data = []): void
    {
        extract($data);
        $viewPath = ROOT_PATH . "/resources/views/admin/{$view}.php";

        if (!file_exists($viewPath)) {
            throw new \RuntimeException("Admin görünümü bulunamadı: {$view}");
        }

        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        require ROOT_PATH . '/resources/views/layouts/admin.php';
    }

    protected function json(mixed $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function success(mixed $data = null, string $message = 'İşlem başarılı.', int $statusCode = 200): void
    {
        $this->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }

    protected function error(string $message = 'Bir hata oluştu.', array $errors = [], int $statusCode = 400): void
    {
        $this->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $statusCode);
    }

    protected function validate(array $data, array $rules): array
    {
        $errors = [];

        foreach ($rules as $field => $ruleString) {
            $rulesList = explode('|', $ruleString);

            foreach ($rulesList as $rule) {
                $params = explode(':', $rule);
                $ruleName = $params[0];
                $ruleParam = $params[1] ?? null;

                $value = $data[$field] ?? null;

                switch ($ruleName) {
                    case 'required':
                        if (empty($value) && $value !== '0') {
                            $errors[$field][] = "{$field} zorunludur.";
                        }
                        break;
                    case 'email':
                        if ($value && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                            $errors[$field][] = "{$field} geçerli bir e-posta olmalıdır.";
                        }
                        break;
                    case 'min':
                        if ($value && strlen($value) < (int)$ruleParam) {
                            $errors[$field][] = "{$field} en az {$ruleParam} karakter olmalıdır.";
                        }
                        break;
                    case 'max':
                        if ($value && strlen($value) > (int)$ruleParam) {
                            $errors[$field][] = "{$field} en fazla {$ruleParam} karakter olmalıdır.";
                        }
                        break;
                    case 'confirmed':
                        $confirmField = $field . '_confirmation';
                        if (($data[$confirmField] ?? null) !== $value) {
                            $errors[$field][] = "{$field} onayı eşleşmiyor.";
                        }
                        break;
                    case 'numeric':
                        if ($value && !is_numeric($value)) {
                            $errors[$field][] = "{$field} sayısal olmalıdır.";
                        }
                        break;
                    case 'in':
                        $allowed = explode(',', $ruleParam);
                        if ($value && !in_array($value, $allowed)) {
                            $errors[$field][] = "{$field} geçerli bir değer olmalıdır.";
                        }
                        break;
                }
            }
        }

        return $errors;
    }

    protected function getInput(): array
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

        if (str_contains($contentType, 'application/json')) {
            $raw = file_get_contents('php://input');
            return json_decode($raw, true) ?? [];
        }

        return array_merge($_GET, $_POST);
    }

    protected function getJsonInput(): array
    {
        $raw = file_get_contents('php://input');
        return json_decode($raw, true) ?? [];
    }

    protected function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    protected function getAuthUser(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    protected function isLoggedIn(): bool
    {
        return isset($_SESSION['user']);
    }

    protected function requireAuth(): void
    {
        if (!$this->isLoggedIn()) {
            $this->redirect('/giris');
        }
    }

    protected function requireAdmin(): void
    {
        $this->requireAuth();
        if (($this->getAuthUser()['role'] ?? '') !== 'admin' && ($this->getAuthUser()['role'] ?? '') !== 'super_admin') {
            $this->error('Yetkiniz yok.', [], 403);
        }
    }
}
