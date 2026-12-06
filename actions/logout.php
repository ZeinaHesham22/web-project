<?php
require_once __DIR__ . '/../includes/auth.php';

// بيمسح اللوجين بس. بيانات المستخدمين والتذاكر التجريبية متخزنة في نفس الـ session،
// فلو عايزين نحتفظ بيها بعد الخروج نشيل بس $_SESSION['user'] بدل ما نقفل الـ session كلها.
unset($_SESSION['user']);
session_regenerate_id(true);

header('Location: ' . app_url('Pages/logout.html'));
exit;
