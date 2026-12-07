<?php
// بيانات تجريبية بدل الداتابيز. الصفحات تنادي الدوال دي بس،
// ولما نوصل SQL بنغير اللي جوه الدوال من غير ما نلمس الصفحات.

if (!function_exists('get_users')) {
    function get_users(): array
    {
        return [
            ['id' => 1, 'name' => 'Ahmed Hassan', 'email' => 'ahmed@company.com', 'department' => 'IT',        'role' => 'it',       'password' => '1234', 'created_at' => '2025-04-10'],
            ['id' => 2, 'name' => 'Sara Mohamed', 'email' => 'sara@company.com',  'department' => 'HR',        'role' => 'employee', 'password' => '1234', 'created_at' => '2025-04-11'],
            ['id' => 3, 'name' => 'Ali Rabie',    'email' => 'ali@company.com',   'department' => 'Finance',   'role' => 'employee', 'password' => '1234', 'created_at' => '2025-04-12'],
            ['id' => 4, 'name' => 'Fatma Ali',    'email' => 'fatma@company.com', 'department' => 'Marketing', 'role' => 'employee', 'password' => '1234', 'created_at' => '2025-04-13'],
            ['id' => 5, 'name' => 'Omar Khaled',  'email' => 'omar@company.com',  'department' => 'Sales',     'role' => 'employee', 'password' => '1234', 'created_at' => '2025-04-14'],
        ];
    }
}

if (!function_exists('get_tickets')) {
    function get_tickets(): array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['tickets']) || !is_array($_SESSION['tickets'])) {
            $_SESSION['tickets'] = [
                ['id' => 103, 'title' => 'Email issue', 'user' => 'Sara Mohamed', 'category' => 'Software', 'priority' => 'High', 'status' => 'Open', 'description' => 'Cannot send or receive emails.'],
                ['id' => 102, 'title' => 'Network issue', 'user' => 'Ahmed Ali', 'category' => 'Network', 'priority' => 'Medium', 'status' => 'In Progress', 'description' => 'VPN drops frequently.'],
                ['id' => 101, 'title' => 'Printer not working', 'user' => 'Sara Mohamed', 'category' => 'Hardware', 'priority' => 'Low', 'status' => 'Resolved', 'description' => 'Floor 2 printer offline.'],
                ['id' => 100, 'title' => 'Software installation', 'user' => 'Youssef Ibrahim', 'category' => 'Software', 'priority' => 'Medium', 'status' => 'Open', 'description' => 'Need office tools installed.'],
                ['id' => 99, 'title' => 'Email not syncing', 'user' => 'Ali Rabie', 'category' => 'Software', 'priority' => 'Low', 'status' => 'Resolved', 'description' => 'Mobile mail sync delayed.'],
                ['id' => 98, 'title' => 'Laptop is slow', 'user' => 'Fatma Ali', 'category' => 'Hardware', 'priority' => 'High', 'status' => 'In Progress', 'description' => 'High CPU usage on startup.'],
            ];
        }

        return $_SESSION['tickets'];
    }
}

if (!function_exists('get_ticket')) {
    function get_ticket($id): ?array
    {
        foreach (get_tickets() as $t) {
            if ((int) $t['id'] === (int) $id) {
                return $t;
            }
        }
        return null;
    }
}

// عدّاد التيكتس حسب الحالة (للداشبورد): ['Open' => 2, 'In Progress' => 3, ...]
if (!function_exists('count_by_status')) {
    function count_by_status(array $tickets): array
    {
        $counts = ['Open' => 0, 'In Progress' => 0, 'Resolved' => 0];
        foreach ($tickets as $t) {
            $counts[$t['status']] = ($counts[$t['status']] ?? 0) + 1;
        }
        return $counts;
    }
}
if (!function_exists('add_ticket')) {
    function add_ticket(array $ticket): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['tickets']) || !is_array($_SESSION['tickets'])) {
            $_SESSION['tickets'] = get_tickets();
        }

        if (!isset($ticket['id'])) {
            $maxId = 100;
            foreach ($_SESSION['tickets'] as $existingTicket) {
                if (isset($existingTicket['id']) && (int) $existingTicket['id'] > $maxId) {
                    $maxId = (int) $existingTicket['id'];
                }
            }
            $ticket['id'] = $maxId + 1;
        }

        $_SESSION['tickets'][] = $ticket;
    }
}