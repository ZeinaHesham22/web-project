<?php
// بيشغّل الـ session ويحمي الصفحات حسب الدور.
// في أول كل صفحة:  require_once '../includes/auth.php';  require_role('it');   (أو 'employee')
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// بيرجّع مسار من جذر المشروع شغّال من أي فولدر، حتى لو المشروع جوه فولدر فرعي (مثلاً /web-project/).
// مثال:  header('Location: ' . app_url('index.php'));
if (!function_exists('app_url')) {
    function app_url(string $path = ''): string
    {
        $docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
        $appRoot = realpath(__DIR__ . '/..') ?: '';

        $base = '';
        if ($docRoot !== '' && stripos($appRoot, $docRoot) === 0) {
            $base = str_replace('\\', '/', substr($appRoot, strlen($docRoot)));
        }

        return rtrim($base, '/') . '/' . ltrim($path, '/');
    }
}

if (!function_exists('require_role')) {
    function require_role(string $role): void
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . app_url('index.php'));
            exit;
        }
        if ($_SESSION['user']['role'] !== $role) {
            http_response_code(403);
            exit('Forbidden');
        }
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('verify_csrf_token')) {
    function verify_csrf_token($token): bool
    {
        return is_string($token)
            && isset($_SESSION['csrf_token'])
            && is_string($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }
}
