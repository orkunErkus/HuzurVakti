<?php

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        // 1. $_ENV'den kontrol et
        $value = $_ENV[$key] ?? null;

        // 2. $_SERVER'den kontrol et (bazı hostingler buraya koyar)
        if ($value === null || $value === '') {
            $value = $_SERVER[$key] ?? null;
        }

        // 3. getenv() ile kontrol et (Hostinger ve genel PHP ortam değişkenleri)
        if ($value === null || $value === '') {
            $envValue = getenv($key);
            if ($envValue !== false) {
                $value = $envValue;
            }
        }

        if ($value === false || $value === null || $value === '') {
            return $default;
        }

        return $value;
    }
}

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_token" value="' . csrf_token() . '">';
    }
}

if (!function_exists('csrf_verify')) {
    function csrf_verify(): bool
    {
        $token = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        return hash_equals(csrf_token(), $token);
    }
}

if (!function_exists('redirect')) {
    function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        $base = rtrim(env('APP_URL', 'http://localhost:8000'), '/');
        return $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return url('public/' . ltrim($path, '/'));
    }
}

if (!function_exists('now')) {
    function now(): string
    {
        return date('Y-m-d H:i:s');
    }
}

if (!function_exists('today')) {
    function today(): string
    {
        return date('Y-m-d');
    }
}

if (!function_exists('hijri_date')) {
    function hijri_date(string $date = ''): string
    {
        $date = $date ?: date('Y-m-d');
        $timestamp = strtotime($date);
        $day = (int) date('d', $timestamp);
        $month = (int) date('m', $timestamp);
        $year = (int) date('Y', $timestamp);

        $jd = (int) ((1461 * ($year + 4800 + (int)(($month - 14) / 12))) / 4) +
              (int) ((367 * ($month - 2 - 12 * ((int)(($month - 14) / 12)))) / 12) -
              (int) ((3 * (int)(($year + 4900 + (int)(($month - 14) / 12)) / 100)) / 4) +
              $day - 32075;

        $l = $jd - 1948440 + 10632;
        $n = (int) (($l - 1) / 10631);
        $l = $l - 10631 * $n + 354;
        $j = (int) ((10985 - $l) / 5316) * (int) ((50 * $l) / 17719) +
             (int) ($l / 5670) * (int) ((43 * $l) / 15238);
        $l = $l - (int) ((30 - $j) / 15) * (int) ((17719 * $j) / 50) -
             (int) ($j / 16) * (int) ((15238 * $j) / 43) + 29;
        $hm = (int) (($l + 1) / 29.530588);
        $hm = min($hm, 12);
        $hy = 10631 * ($n - 1) + 30 + $j;
        $hd = $l - (int) (29.530588 * ($hm - 1)) + 1;

        $months = [
            'Muharrem', 'Safer', 'Rebiülevvel', 'Rebiülahir',
            'Cemaziyelevvel', 'Cemaziyelahir', 'Recep', 'Şaban',
            'Ramazan', 'Şevval', 'Zilkade', 'Zilhicce'
        ];

        $monthName = $months[$hm - 1] ?? '';
        return "{$hd} {$monthName} {$hy}";
    }
}

if (!function_exists('prayer_times_calc')) {
    function prayer_times_calc(float $lat, float $lng, string $date = ''): array
    {
        $date = $date ?: date('Y-m-d');
        $timestamp = strtotime($date);

        $day = (int) date('d', $timestamp);
        $month = (int) date('m', $timestamp);
        $year = (int) date('Y', $timestamp);

        if ($month <= 2) {
            $year -= 1;
            $month += 12;
        }

        $a = (int) ($year / 100);
        $b = 2 - $a + (int) ($a / 4);
        $jd = (int) (365.25 * ($year + 4716)) + (int) (30.6001 * ($month + 1)) + $day + $b - 1524.5;

        $t = ($jd - 2451545.0) / 36525.0;
        $l0 = 280.46646 + $t * (36000.76983 + 0.0003032 * $t);
        $m = 357.52911 + $t * (35999.05029 - 0.0001537 * $t);
        $mr = deg2rad($m);
        $c = (1.9146 - $t * (0.004817 + 0.000014 * $t)) * sin($mr) +
             (0.019993 - 0.000101 * $t) * sin(2 * $mr) + 0.00029 * sin(3 * $mr);
        $sunLong = $l0 + $c;
        $v = $m + $c;
        $omega = 125.04 - 1934.136 * $t;
        $lambda = $sunLong - 0.00569 - 0.00478 * sin(deg2rad($omega));
        $obliquity = 23.439 - 0.00000036 * $t;
        $ra = rad2deg(atan2(cos(deg2rad($obliquity)) * sin(deg2rad($lambda)), cos(deg2rad($lambda)))) / 15;
        $d = rad2deg(asin(sin(deg2rad($obliquity)) * sin(deg2rad($lambda))));

        $eqt = 4 * ($l0 / 15 - floor($l0 / 15) - ($ra / 15 - floor($ra / 15)));
        $eqt = $eqt - 24 * floor($eqt / 24);
        if ($eqt > 12) $eqt -= 24;

        $t0 = 12 - $eqt - $lng / 15;
        $t0 = $t0 - 24 * floor($t0 / 24);

        $zenith = deg2rad(90.833);
        $latRad = deg2rad($lat);
        $dRad = deg2rad($d);

        $cosHA = (-sin($zenith) - sin($latRad) * sin($dRad)) / (cos($latRad) * cos($dRad));
        $ha = rad2deg(acos($cosHA)) / 15;

        $fajrAngle = 18;
        $ishaAngle = 17;

        $cosHA_fajr = (sin(deg2rad(-$fajrAngle)) - sin($latRad) * sin($dRad)) / (cos($latRad) * cos($dRad));
        $ha_fajr = rad2deg(acos(max(-1, min(1, $cosHA_fajr)))) / 15;

        $cosHA_isha = (sin(deg2rad(-$ishaAngle)) - sin($latRad) * sin($dRad)) / (cos($latRad) * cos($dRad));
        $ha_isha = rad2deg(acos(max(-1, min(1, $cosHA_isha)))) / 15;

        $imsak = $t0 - $ha_fajr;
        $sunrise = $t0 - $ha;
        $dhuhr = $t0 + 0.5 / 15;
        $asr = $t0 + $ha;
        $maghrib = $t0 + $ha;
        $isha = $t0 + $ha_isha;

        $fixTime = function(float $time): string {
            $time = $time - floor($time / 24) * 24;
            $hours = (int) $time;
            $minutes = (int) (($time - $hours) * 60);
            $minutes = (int) round($minutes);
            if ($minutes >= 60) {
                $hours += 1;
                $minutes -= 60;
            }
            return sprintf('%02d:%02d', $hours, $minutes);
        };

        return [
            'date' => $date,
            'fajr' => $fixTime($imsak),
            'sunrise' => $fixTime($sunrise),
            'dhuhr' => $fixTime($dhuhr),
            'asr' => $fixTime($asr),
            'maghrib' => $fixTime($maghrib),
            'isha' => $fixTime($isha),
        ];
    }
}

if (!function_exists('time_diff')) {
    function time_diff(string $time1, string $time2): string
    {
        $t1 = strtotime($time1);
        $t2 = strtotime($time2);
        $diff = abs($t2 - $t1);

        $hours = (int) ($diff / 3600);
        $minutes = (int) (($diff % 3600) / 60);
        $seconds = $diff % 60;

        return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
    }
}

if (!function_exists('generate_uuid')) {
    function generate_uuid(): string
    {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }
}

if (!function_exists('sanitize')) {
    function sanitize(mixed $value): mixed
    {
        if (is_string($value)) {
            return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
        }
        return $value;
    }
}

if (!function_exists('slug')) {
    function slug(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9-]/', '-', $text);
        $text = preg_replace('/-+/', '-', $text);
        return trim($text, '-');
    }
}

if (!function_exists('format_number')) {
    function format_number(int $number): string
    {
        return number_format($number, 0, ',', '.');
    }
}

if (!function_exists('truncate')) {
    function truncate(string $text, int $length = 100): string
    {
        if (strlen($text) <= $length) {
            return $text;
        }
        return substr($text, 0, $length) . '...';
    }
}

if (!function_exists('__')) {
    $translations = [];

    function loadTranslations(string $lang): void
    {
        global $translations;
        $file = ROOT_PATH . "/resources/lang/{$lang}.php";
        if (file_exists($file)) {
            $translations = require $file;
        }
    }

    function getLang(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return $_SESSION['user']['language'] ?? 'tr';
    }

    function __(string $key, array $replace = []): string
    {
        global $translations;
        $lang = getLang();

        if (empty($translations)) {
            loadTranslations($lang);
        }

        if (strpos($key, '.') !== false) {
            $keys = explode('.', $key);
            $value = $translations;
            foreach ($keys as $k) {
                if (is_array($value) && isset($value[$k])) {
                    $value = $value[$k];
                } else {
                    $value = $key;
                    break;
                }
            }
            if (is_array($value)) {
                $value = $key;
            }
        } else {
            $value = $translations[$key] ?? $key;
        }

        if (!empty($replace)) {
            foreach ($replace as $k => $v) {
                $value = str_replace(":{$k}", $v, $value);
            }
        }

        return $value;
    }
}
