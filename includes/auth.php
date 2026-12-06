<?php
// بيشغّل الـ session ويحمي الصفحات حسب الدور.
// في أول كل صفحة:  require_once '../includes/auth.php';  require_role('it');   (أو 'employee')
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('require_role')) {
    function require_role(string $role): void
    {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php');
            exit;
        }
        if ($_SESSION['user']['role'] !== $role) {
            http_response_code(403);
            exit('Forbidden');
        }
    }
}