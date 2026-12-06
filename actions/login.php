<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/data.php';

// بيرجّع المستخدم لصفحة اللوجين ومعاه رسالة الخطأ (بتتعرض في index.php)
function login_fail(string $message, string $email = ''): void
{
    $_SESSION['login_error'] = $message;
    $_SESSION['login_email'] = $email;
    header('Location: ' . app_url('index.php'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . app_url('index.php'));
    exit;
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role     = $_POST['role'] ?? '';

if ($email === '' || $password === '' || $role === '') {
    login_fail('Please fill in all fields.', $email);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    login_fail('Invalid email address.', $email);
}

if (!in_array($role, ['employee', 'it'], true)) {
    login_fail('Invalid user role.', $email);
}

// Authentication (بيانات الـ session لحد ما نوصل الداتابيز)
$user = find_user_by_email($email);

// رسالة واحدة لكل الحالات عشان منقولش للي بيخمّن إيه الغلط بالظبط
if ($user === null || $user['role'] !== $role || !password_verify($password, $user['password'])) {
    login_fail('Incorrect email, password or role.', $email);
}

// نجح اللوجين
session_regenerate_id(true);

$_SESSION['user'] = [
    'id'          => $user['id'],
    'employee_id' => $user['employee_id'] ?? '',
    'name'        => $user['name'],
    'email'       => $user['email'],
    'department'  => $user['department'],
    'role'        => $user['role'],
];

unset($_SESSION['login_error'], $_SESSION['login_email']);

$home = $user['role'] === 'it' ? 'Pages/itDashboard.php' : 'Pages/empDashboard.html';
header('Location: ' . app_url($home));
exit;
