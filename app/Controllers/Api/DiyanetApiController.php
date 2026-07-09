<?php

namespace App\Controllers\Api;

use App\Core\Controller;

class DiyanetApiController extends Controller
{
    private string $baseUrl = 'https://prayertimes.api.abdus.dev/api/diyanet';
    private string $cacheDir;

    public function __construct()
    {
        $this->cacheDir = ROOT_PATH . '/storage/cache/diyanet';
        if (!is_dir($this->cacheDir)) {
            mkdir($this->cacheDir, 0755, true);
        }
    }

    public function search(): void
    {
        $input = $this->getInput();
        $query = trim($input['q'] ?? '');

        if (strlen($query) < 2) {
            $this->error('Arama sorgusu en az 2 karakter olmalıdır.', [], 422);
            return;
        }

        $cacheKey = 'search_' . md5(strtolower($query));
        $cached = $this->getCache($cacheKey);
        if ($cached !== null) {
            $this->success($cached);
            return;
        }

        $url = "{$this->baseUrl}/search?q=" . urlencode($query);
        $data = $this->fetchFromApi($url);

        if ($data === null) {
            $this->error('Diyanet API\'sine bağlanılamadı.', [], 502);
            return;
        }

        $this->setCache($cacheKey, $data, 86400);
        $this->success($data);
    }

    public function prayerTimes(): void
    {
        $input = $this->getInput();
        $locationId = $input['location_id'] ?? null;

        if (!$locationId) {
            $this->error('location_id zorunludur.', [], 422);
            return;
        }

        $cacheKey = 'prayers_' . $locationId . '_' . date('Y-m');
        $cached = $this->getCache($cacheKey);
        if ($cached !== null) {
            $this->success($cached);
            return;
        }

        $url = "{$this->baseUrl}/prayertimes?location_id=" . (int)$locationId;
        $data = $this->fetchFromApi($url);

        if ($data === null) {
            $this->error('Diyanet API\'sine bağlanılamadı.', [], 502);
            return;
        }

        $this->setCache($cacheKey, $data, 86400);
        $this->success($data);
    }

    private function fetchFromApi(string $url)
    {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
                'User-Agent: HuzurVakti/1.0',
            ],
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200 || $response === false) {
            return null;
        }

        $decoded = json_decode($response, true);
        return json_last_error() === JSON_ERROR_NONE ? $decoded : null;
    }

    private function getCache(string $key)
    {
        $file = $this->cacheDir . "/{$key}.json";
        if (!file_exists($file)) {
            return null;
        }

        $age = time() - filemtime($file);
        if ($age > 86400) {
            unlink($file);
            return null;
        }

        $content = file_get_contents($file);
        return json_decode($content, true);
    }

    private function setCache(string $key, mixed $data, int $ttl): void
    {
        $file = $this->cacheDir . "/{$key}.json";
        file_put_contents($file, json_encode($data, JSON_UNESCAPED_UNICODE));
    }
}
