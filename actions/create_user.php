<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/data.php';

// الـ IT بس هما اللي يقدروا يعملوا يوزر
require_role('it');

$back = app_url('Pages/createUser.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $back);
    exit;
}

// بيحفظ الرسالة + القيم القديمة (من غير الباسورد) وبيرجّع للفورم
function user_form_redirect(string $type, string $message, array $old, string $back): void
{
    unset($old['password'], $old['confirm_password']);
    $_SESSION['user_form'] = ['type' => $type, 'message' => $message, 'old' => $old];
    header('Location: ' . $back);
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    user_form_redirect('error', 'Invalid form submission. Please try again.', [], $back);
}

$data = [
    'full_name'        => trim($_POST['full_name'] ?? ''),
    'email'            => trim($_POST['email'] ?? ''),
    'employee_id'      => trim($_POST['employee_id'] ?? ''),
    'department'       => $_POST['department'] ?? '',
    'role'             => is_string($_POST['role'] ?? null) ? $_POST['role'] : '',
    'password'         => $_POST['password'] ?? '',
    'confirm_password' => $_POST['confirm_password'] ?? '',
];

$departments = ['IT', 'HR', 'Finance', 'Marketing', 'Sales', 'Operations', 'Other'];

if ($data['full_name'] === '' || mb_strlen($data['full_name']) > 100) {
    user_form_redirect('error', 'Please enter a valid full name.', $data, $back);
}

if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    user_form_redirect('error', 'Please enter a valid work email.', $data, $back);
}

if (!preg_match('/^[A-Za-z0-9_-]{2,20}$/', $data['employee_id'])) {
    user_form_redirect('error', 'Employee ID must be 2-20 characters (letters, numbers, - or _).', $data, $back);
}

if (!in_array($data['department'], $departments, true)) {
    user_form_redirect('error', 'Please select a department.', $data, $back);
}

if (!in_array($data['role'], ['employee', 'it'], true)) {
    user_form_redirect('error', 'Please select a valid account role.', $data, $back);
}

if (strlen($data['password']) < 8) {
    user_form_redirect('error', 'Password must contain at least 8 characters.', $data, $back);
}

if ($data['password'] !== $data['confirm_password']) {
    user_form_redirect('error', 'Passwords do not match.', $data, $back);
}

$result = create_user($data);

if ($result['success']) {
    user_form_redirect('success', 'User "' . $data['full_name'] . '" created successfully.', [], $back);
}

user_form_redirect('error', $result['message'], $data, $back);
