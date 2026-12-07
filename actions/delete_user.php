<?php
require_once DIR . '/../includes/auth.php';
require_role('it');
require_once DIR . '/../includes/data.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    $currentUserId = isset($_SESSION['user']['id']) ? (int) $_SESSION['user']['id'] : 0;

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
}

header('Location: ' . app_url('Pages/usersList.php'));
exit;