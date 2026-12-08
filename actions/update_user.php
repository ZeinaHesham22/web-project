<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/data.php';
require_role('it');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . app_url('Pages/usersList.php'));
    exit;
}

$rawId = $_POST['user_id'] ?? null;
$userId = is_string($rawId) ? filter_var($rawId, FILTER_VALIDATE_INT) : false;
if ($userId === false || $userId === null || $userId < 1) {
    http_response_code(400);
    exit('Invalid user ID');
}

$userExists = false;
foreach (session_users() as $user) {
    if ((int) ($user['id'] ?? 0) === $userId) {
        $userExists = true;
        break;
    }
}
if (!$userExists) {
    http_response_code(404);
    exit('User not found');
}

$back = app_url('Pages/editUser.php?id=' . $userId);
$redirectWithMessage = static function (string $type, string $message, array $old) use ($back): void {
    $_SESSION['user_edit_form'] = ['type' => $type, 'message' => $message, 'old' => $old];
    header('Location: ' . $back);
    exit;
};

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    $redirectWithMessage('error', 'Invalid form submission. Please try again.', []);
}

$data = [
    'full_name' => is_string($_POST['full_name'] ?? null) ? trim($_POST['full_name']) : '',
    'email' => is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '',
    'employee_id' => is_string($_POST['employee_id'] ?? null) ? trim($_POST['employee_id']) : '',
    'department' => is_string($_POST['department'] ?? null) ? $_POST['department'] : '',
    'role' => is_string($_POST['role'] ?? null) ? $_POST['role'] : '',
];
$departments = ['IT', 'HR', 'Finance', 'Marketing', 'Sales', 'Operations', 'Other'];

if ($data['full_name'] === '' || mb_strlen($data['full_name']) > 100) {
    $redirectWithMessage('error', 'Please enter a valid full name.', $data);
}
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $redirectWithMessage('error', 'Please enter a valid work email.', $data);
}
if (!preg_match('/^[A-Za-z0-9_-]{2,20}$/', $data['employee_id'])) {
    $redirectWithMessage('error', 'Employee ID must be 2-20 characters (letters, numbers, - or _).', $data);
}
if (!in_array($data['department'], $departments, true)) {
    $redirectWithMessage('error', 'Please select a department.', $data);
}
if (!in_array($data['role'], ['employee', 'it'], true)) {
    $redirectWithMessage('error', 'Please select a valid account role.', $data);
}

$result = update_user($userId, $data);
$redirectWithMessage(
    $result['success'] ? 'success' : 'error',
    $result['message'],
    $result['success'] ? [] : $data
);
