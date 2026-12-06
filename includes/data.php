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
        return [
            ['id' => 103, 'title' => 'Email issue',          'user' => 'Sara Mohamed',    'category' => 'Software', 'priority' => 'Medium', 'status' => 'Open',        'created_at' => '2025-04-19 10:15'],
            ['id' => 102, 'title' => 'Network issue',        'user' => 'Ahmed Ali',       'category' => 'Network',  'priority' => 'High',   'status' => 'In Progress', 'created_at' => '2025-04-20 10:30'],
            ['id' => 101, 'title' => 'Printer not working',  'user' => 'Sara Mohamed',    'category' => 'Hardware', 'priority' => 'Medium', 'status' => 'In Progress', 'created_at' => '2025-04-18 16:40'],
            ['id' => 100, 'title' => 'Software installation','user' => 'Youssef Ibrahim', 'category' => 'Software', 'priority' => 'Low',    'status' => 'Resolved',    'created_at' => '2025-04-17 02:20'],
            ['id' => 99,  'title' => 'Email not syncing',    'user' => 'Ali Rabie',       'category' => 'Software', 'priority' => 'Medium', 'status' => 'Open',        'created_at' => '2025-04-19 14:22'],
            ['id' => 98,  'title' => 'Laptop is slow',       'user' => 'Fatma Ali',       'category' => 'Hardware', 'priority' => 'High',   'status' => 'In Progress', 'created_at' => '2025-04-19 11:05'],
        ];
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