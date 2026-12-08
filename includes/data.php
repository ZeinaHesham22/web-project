<?php
// بيانات تجريبية بدل الداتابيز. الصفحات تنادي الدوال دي بس،
// ولما نوصل SQL بنغير اللي جوه الدوال من غير ما نلمس الصفحات.

if (!function_exists('get_users')) {
    function get_users(): array
    {
        // بيانات تجريبية (الباسورد هنا plain)، وبتتعمل لها hash أول ما تتحط في الـ session - شوفي session_users()
        return [
            ['id' => 1, 'employee_id' => 'EMP-1001', 'name' => 'Ahmed Hassan', 'email' => 'ahmed@company.com', 'department' => 'IT',        'role' => 'it',       'password' => '1234', 'created_at' => '2025-04-10'],
            ['id' => 2, 'employee_id' => 'EMP-1002', 'name' => 'Sara Mohamed', 'email' => 'sara@company.com',  'department' => 'HR',        'role' => 'employee', 'password' => '1234', 'created_at' => '2025-04-11'],
            ['id' => 3, 'employee_id' => 'EMP-1003', 'name' => 'Ali Rabie',    'email' => 'ali@company.com',   'department' => 'Finance',   'role' => 'employee', 'password' => '1234', 'created_at' => '2025-04-12'],
            ['id' => 4, 'employee_id' => 'EMP-1004', 'name' => 'Fatma Ali',    'email' => 'fatma@company.com', 'department' => 'Marketing', 'role' => 'employee', 'password' => '1234', 'created_at' => '2025-04-13'],
            ['id' => 5, 'employee_id' => 'EMP-1005', 'name' => 'Omar Khaled',  'email' => 'omar@company.com',  'department' => 'Sales',     'role' => 'employee', 'password' => '1234', 'created_at' => '2025-04-14'],
        ];
    }
}

// كل المستخدمين (التجريبيين + اللي اتعملوا من Create User). متخزنين في الـ session لحد ما نوصل الداتابيز.
if (!function_exists('session_users')) {
    function session_users(): array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['users']) || !is_array($_SESSION['users'])) {
            $_SESSION['users'] = array_map(function (array $u): array {
                $u['password'] = password_hash($u['password'], PASSWORD_DEFAULT);
                return $u;
            }, get_users());
        }

        return $_SESSION['users'];
    }
}

if (!function_exists('find_user_by_email')) {
    function find_user_by_email(string $email): ?array
    {
        foreach (session_users() as $user) {
            if (strcasecmp($user['email'], $email) === 0) {
                return $user;
            }
        }
        return null;
    }
}

if (!function_exists('create_user')) {
    function create_user(array $data): array
    {
        $users = session_users();

        foreach ($users as $user) {
            if (strcasecmp($user['email'], $data['email']) === 0) {
                return ['success' => false, 'message' => 'Email already exists.'];
            }

            if (strcasecmp($user['employee_id'] ?? '', $data['employee_id']) === 0) {
                return ['success' => false, 'message' => 'Employee ID already exists.'];
            }
        }

        $maxId = 0;
        foreach ($users as $user) {
            $maxId = max($maxId, (int) $user['id']);
        }

        $_SESSION['users'][] = [
            'id'          => $maxId + 1,
            'employee_id' => $data['employee_id'],
            'name'        => $data['full_name'],
            'email'       => $data['email'],
            'department'  => $data['department'],
            'role'        => 'employee',
            'password'    => password_hash($data['password'], PASSWORD_DEFAULT),
            'created_at'  => date('Y-m-d'),
        ];

        return ['success' => true, 'message' => 'User created successfully.'];
    }
}

if (!function_exists('get_tickets')) {
    function get_tickets(): array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // 'tickets_v2' (مش 'tickets') عشان الـ session القديمة اللي من غير created_at تتجاهل لوحدها
        if (!isset($_SESSION['tickets_v2']) || !is_array($_SESSION['tickets_v2'])) {
            $_SESSION['tickets_v2'] = [
                ['id' => 103, 'title' => 'Email issue',           'user' => 'Sara Mohamed',    'category' => 'Software', 'priority' => 'High',   'status' => 'Open',        'description' => 'Cannot send or receive emails.',  'created_at' => '2025-04-19 10:15'],
                ['id' => 102, 'title' => 'Network issue',         'user' => 'Ahmed Ali',       'category' => 'Network',  'priority' => 'Medium', 'status' => 'In Progress', 'description' => 'VPN drops frequently.',         'created_at' => '2025-04-20 10:30'],
                ['id' => 101, 'title' => 'Printer not working',   'user' => 'Sara Mohamed',    'category' => 'Hardware', 'priority' => 'Low',    'status' => 'Resolved',    'description' => 'Floor 2 printer offline.',       'created_at' => '2025-04-18 16:40'],
                ['id' => 100, 'title' => 'Software installation', 'user' => 'Youssef Ibrahim', 'category' => 'Software', 'priority' => 'Medium', 'status' => 'Open',        'description' => 'Need office tools installed.',   'created_at' => '2025-04-17 02:20'],
                ['id' => 99,  'title' => 'Email not syncing',     'user' => 'Ali Rabie',       'category' => 'Software', 'priority' => 'Low',    'status' => 'Resolved',    'description' => 'Mobile mail sync delayed.',      'created_at' => '2025-04-19 14:22'],
                ['id' => 98,  'title' => 'Laptop is slow',        'user' => 'Fatma Ali',       'category' => 'Hardware', 'priority' => 'High',   'status' => 'In Progress', 'description' => 'High CPU usage on startup.',     'created_at' => '2025-04-19 11:05'],
            ];
        }

        $ticketIds = [];
        foreach ($_SESSION['tickets_v2'] as $ticket) {
            if (is_array($ticket) && isset($ticket['id'])) {
                $ticketIds[(int) $ticket['id']] = true;
            }
        }

        if (isset($_SESSION['tickets']) && is_array($_SESSION['tickets'])) {
            foreach ($_SESSION['tickets'] as $legacyTicket) {
                if (
                    !is_array($legacyTicket)
                    || !isset(
                        $legacyTicket['id'],
                        $legacyTicket['title'],
                        $legacyTicket['user'],
                        $legacyTicket['category'],
                        $legacyTicket['priority'],
                        $legacyTicket['status'],
                        $legacyTicket['description'],
                        $legacyTicket['created_at']
                    )
                ) {
                    continue;
                }

                $legacyId = (int) $legacyTicket['id'];
                if ($legacyId <= 0 || isset($ticketIds[$legacyId])) {
                    continue;
                }

                $_SESSION['tickets_v2'][] = $legacyTicket;
                $ticketIds[$legacyId] = true;
            }
        }

        return $_SESSION['tickets_v2'];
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

        $tickets = get_tickets();

        if (!isset($ticket['id'])) {
            $maxId = 100;
            foreach ($tickets as $existingTicket) {
                if (isset($existingTicket['id']) && (int) $existingTicket['id'] > $maxId) {
                    $maxId = (int) $existingTicket['id'];
                }
            }
            $ticket['id'] = $maxId + 1;
        }

        $tickets[] = $ticket;
        $_SESSION['tickets_v2'] = $tickets;
    }
}