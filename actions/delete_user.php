<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/data.php';
require_role('it');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . app_url('Pages/usersList.php'));
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Invalid form submission');
}

$id = isset($_POST['id']) && is_string($_POST['id']) ? (int) $_POST['id'] : 0;
$currentUserId = (int) ($_SESSION['user']['id'] ?? 0);

if ($id > 0 && $id !== $currentUserId) {
    $users = session_users();
    $filtered = [];

    foreach ($users as $user) {
        if ((int) ($user['id'] ?? 0) !== $id) {
            $filtered[] = $user;
        }
    }

    $_SESSION['users'] = array_values($filtered);
}

header('Location: ' . app_url('Pages/usersList.php'));
exit;