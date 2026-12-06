<?php

// ========================================
// 1. Enable Error Reporting (Development)
// ========================================

ini_set('display_errors', 1);
error_reporting(E_ALL);


// ========================================
// 2. Check Request Method
// ========================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location:index.html");
    exit;
}


// ========================================
// 3. Get Form Data
// ========================================

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$role = $_POST["role"] ?? "";


// ========================================
// 4. Validate Empty Fields
// ========================================

if ($email === "" || $password === "" || $role === "") {
    exit("Please fill in all fields.");
}


// ========================================
// 5. Validate Email
// ========================================

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Invalid email address.");
}


// ========================================
// 6. Validate Role
// ========================================

if (!in_array($role, ["employee", "it"], true)) {
    exit("Invalid user role.");
}


// ========================================
// 7. Authentication
// ========================================

// Database authentication will be added later.

echo "Input validation successful!";

?>