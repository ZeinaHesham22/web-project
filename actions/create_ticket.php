<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/data.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../Pages/createTicket.php');
    exit;
}

$title = trim($_POST['title'] ?? '');
$rawCategory = strtolower(trim($_POST['category'] ?? ''));
$rawPriority = strtolower(trim($_POST['priority'] ?? ''));
$description = trim($_POST['description'] ?? '');

$categoryMap = [
    'hardware' => 'Hardware',
    'software' => 'Software',
    'network'  => 'Network',
];

$priorityMap = [
    'low'    => 'Low',
    'medium' => 'Medium',
    'high'   => 'High',
];

$category = $categoryMap[$rawCategory] ?? '';
$priority = $priorityMap[$rawPriority] ?? '';

if ($title === '' || $category === '' || $priority === '' || $description === '') {
    $_SESSION['ticket_error'] = 'من فضلك املأ جميع الحقول المطلوبة.';
    header('Location: ../Pages/createTicket.php');
    exit;
}

$tickets = get_tickets();

$maxId = 0;
foreach ($tickets as $ticket) {
    if (isset($ticket['id']) && (int)$ticket['id'] > $maxId) {
        $maxId = (int)$ticket['id'];
    }
}

$currentUser = $_SESSION['user']['name'] ?? 'Bavly adel';

$newTicket = [
    'id' => $maxId + 1,
    'title' => $title,
    'user' => $currentUser,
    'category' => $category,
    'priority' => $priority,
    'status' => 'Open',
    'description' => $description,
];

array_unshift($_SESSION['tickets'], $newTicket);
$_SESSION['ticket_success'] = 'تم إنشاء التيكت بنجاح.';

header('Location: ../Pages/myTickets.php');
exit;