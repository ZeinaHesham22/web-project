<?php
// طبقة الداتابيز (MySQL). الصفحات والـ actions بتنادي الدوال دي بس،
// وكل الدوال بترجّع نفس الشكل اللي كان بيرجع من بيانات الـ session القديمة.

require_once __DIR__ . '/db.php';

// ---------------------------------------------------------------- Users

// كل المستخدمين (الأقدم الأول)
if (!function_exists('session_users')) {
    function session_users(): array
    {
        return db()->query(
            'SELECT id, employee_id, name, email, department, role, password, created_at
             FROM users ORDER BY id ASC'
        )->fetchAll();
    }
}

if (!function_exists('get_users')) {
    function get_users(): array
    {
        return session_users();
    }
}

if (!function_exists('find_user_by_email')) {
    function find_user_by_email(string $email): ?array
    {
        $stmt = db()->prepare(
            'SELECT id, employee_id, name, email, department, role, password, created_at
             FROM users WHERE email = ? LIMIT 1'
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        return $user === false ? null : $user;
    }
}

// بيدوّر على إيميل أو employee_id مكرر (بيتجاهل يوزر معيّن لو اتبعت $exceptId)
if (!function_exists('user_duplicate_message')) {
    function user_duplicate_message(string $email, string $employeeId, int $exceptId = 0): ?string
    {
        $stmt = db()->prepare('SELECT 1 FROM users WHERE email = ? AND id <> ? LIMIT 1');
        $stmt->execute([$email, $exceptId]);
        if ($stmt->fetchColumn()) {
            return 'Email already exists.';
        }

        $stmt = db()->prepare('SELECT 1 FROM users WHERE employee_id = ? AND id <> ? LIMIT 1');
        $stmt->execute([$employeeId, $exceptId]);
        if ($stmt->fetchColumn()) {
            return 'Employee ID already exists.';
        }

        return null;
    }
}

if (!function_exists('create_user')) {
    function create_user(array $data): array
    {
        $role = strtolower((string) ($data['role'] ?? 'employee'));
        if (!in_array($role, ['employee', 'it'], true)) {
            return ['success' => false, 'message' => 'Please select a valid account role.'];
        }

        $duplicate = user_duplicate_message((string) $data['email'], (string) $data['employee_id']);
        if ($duplicate !== null) {
            return ['success' => false, 'message' => $duplicate];
        }

        try {
            $stmt = db()->prepare(
                'INSERT INTO users (employee_id, name, email, department, role, password, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, CURRENT_DATE)'
            );
            $stmt->execute([
                $data['employee_id'],
                $data['full_name'],
                $data['email'],
                $data['department'],
                $role,
                password_hash((string) $data['password'], PASSWORD_DEFAULT),
            ]);
        } catch (PDOException $e) {
            // لو اتنين ضغطوا في نفس اللحظة والـ UNIQUE اتكسر
            if ($e->getCode() === '23000') {
                return ['success' => false, 'message' => 'Email or Employee ID already exists.'];
            }
            throw $e;
        }

        return ['success' => true, 'message' => 'User created successfully.'];
    }
}

if (!function_exists('update_user')) {
    function update_user(int $id, array $data): array
    {
        $role = strtolower((string) ($data['role'] ?? ''));
        if ($id <= 0 || !in_array($role, ['employee', 'it'], true)) {
            return ['success' => false, 'message' => 'Please select a valid account role.'];
        }

        $pdo = db();

        $stmt = $pdo->prepare('SELECT id, role FROM users WHERE id = ?');
        $stmt->execute([$id]);
        $existing = $stmt->fetch();
        if ($existing === false) {
            return ['success' => false, 'message' => 'User not found.'];
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $currentUserId = (int) ($_SESSION['user']['id'] ?? 0);
        $currentRole = strtolower((string) $existing['role']);

        if ($id === $currentUserId && $role !== $currentRole) {
            return ['success' => false, 'message' => 'You cannot change your own account role.'];
        }

        if ($currentRole === 'it' && $role !== 'it') {
            $itCount = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'it'")->fetchColumn();
            if ($itCount <= 1) {
                return ['success' => false, 'message' => 'At least one IT account must remain.'];
            }
        }

        $duplicate = user_duplicate_message((string) $data['email'], (string) $data['employee_id'], $id);
        if ($duplicate !== null) {
            return ['success' => false, 'message' => $duplicate];
        }

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'UPDATE users SET name = ?, email = ?, employee_id = ?, department = ?, role = ? WHERE id = ?'
            );
            $stmt->execute([
                $data['full_name'],
                $data['email'],
                $data['employee_id'],
                $data['department'],
                $role,
                $id,
            ]);

            // الاسم الظاهر في التيكتس
            $stmt = $pdo->prepare('UPDATE tickets SET requester_name = ? WHERE user_id = ?');
            $stmt->execute([$data['full_name'], $id]);

            $pdo->commit();
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($e->getCode() === '23000') {
                return ['success' => false, 'message' => 'Email or Employee ID already exists.'];
            }
            throw $e;
        }

        // لو اليوزر بيعدّل نفسه نحدّث بياناته في الـ session
        if ($id === $currentUserId) {
            $_SESSION['user']['name'] = (string) $data['full_name'];
            $_SESSION['user']['email'] = (string) $data['email'];
            $_SESSION['user']['employee_id'] = (string) $data['employee_id'];
            $_SESSION['user']['department'] = (string) $data['department'];
        }

        return ['success' => true, 'message' => 'User updated successfully.'];
    }
}

if (!function_exists('delete_user')) {
    function delete_user(int $id): bool
    {
        if ($id <= 0) {
            return false;
        }
        $stmt = db()->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }
}

// --------------------------------------------------------------- Tickets

// كل التيكتس (الأحدث الأول). الحقل 'user' هو اسم صاحب التيكت.
if (!function_exists('get_tickets')) {
    function get_tickets(): array
    {
        return db()->query(
            "SELECT t.id, t.title, t.user_id,
                    COALESCE(u.name, t.requester_name) AS user,
                    t.category, t.priority, t.status, t.description,
                    DATE_FORMAT(t.created_at, '%Y-%m-%d %H:%i') AS created_at
             FROM tickets t
             LEFT JOIN users u ON u.id = t.user_id
             ORDER BY t.id DESC"
        )->fetchAll();
    }
}

if (!function_exists('get_ticket')) {
    function get_ticket($id): ?array
    {
        $stmt = db()->prepare(
            "SELECT t.id, t.title, t.user_id,
                    COALESCE(u.name, t.requester_name) AS user,
                    t.category, t.priority, t.status, t.description,
                    DATE_FORMAT(t.created_at, '%Y-%m-%d %H:%i') AS created_at
             FROM tickets t
             LEFT JOIN users u ON u.id = t.user_id
             WHERE t.id = ?"
        );
        $stmt->execute([(int) $id]);
        $ticket = $stmt->fetch();
        return $ticket === false ? null : $ticket;
    }
}

if (!function_exists('get_ticket_updates')) {
    function get_ticket_updates(int $ticketId): array
    {
        $stmt = db()->prepare(
            "SELECT by_name AS `by`, text, note,
                    DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') AS `time`
             FROM ticket_updates WHERE ticket_id = ? ORDER BY id ASC"
        );
        $stmt->execute([$ticketId]);
        return $stmt->fetchAll();
    }
}

if (!function_exists('add_ticket_update')) {
    function add_ticket_update(int $ticketId, string $by, string $text): bool
    {
        if ($ticketId <= 0 || trim($by) === '' || trim($text) === '' || get_ticket($ticketId) === null) {
            return false;
        }

        $stmt = db()->prepare('INSERT INTO ticket_updates (ticket_id, by_name, text) VALUES (?, ?, ?)');
        $stmt->execute([$ticketId, $by, $text]);
        return true;
    }
}

if (!function_exists('update_ticket_status')) {
    function update_ticket_status(int $ticketId, string $status, string $by): bool
    {
        $statuses = ['Open', 'In Progress', 'Resolved', 'Closed'];
        if (!in_array($status, $statuses, true) || trim($by) === '') {
            return false;
        }

        $ticket = get_ticket($ticketId);
        if ($ticket === null) {
            return false;
        }

        $previousStatus = (string) $ticket['status'];
        if ($previousStatus === $status) {
            return true;
        }

        $pdo = db();
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare('UPDATE tickets SET status = ? WHERE id = ?');
            $stmt->execute([$status, $ticketId]);

            $stmt = $pdo->prepare('INSERT INTO ticket_updates (ticket_id, by_name, text) VALUES (?, ?, ?)');
            $stmt->execute([$ticketId, $by, 'Status changed from ' . $previousStatus . ' to ' . $status . '.']);

            $pdo->commit();
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }

        return true;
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

// بيضيف تيكت جديد. المطلوب: title, user (اسم صاحب التيكت), category, priority, description
if (!function_exists('add_ticket')) {
    function add_ticket(array $ticket): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $userName = (string) ($ticket['user'] ?? '');

        // نجيب id صاحب التيكت: من الـ session لو هو نفسه، وإلا بالاسم
        $userId = null;
        $sessionUser = $_SESSION['user'] ?? null;
        if (is_array($sessionUser) && (string) ($sessionUser['name'] ?? '') === $userName) {
            $userId = (int) $sessionUser['id'];
        } else {
            $stmt = db()->prepare('SELECT id FROM users WHERE name = ? LIMIT 1');
            $stmt->execute([$userName]);
            $found = $stmt->fetchColumn();
            $userId = $found === false ? null : (int) $found;
        }

        $stmt = db()->prepare(
            'INSERT INTO tickets (title, user_id, requester_name, category, priority, status, description)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            (string) $ticket['title'],
            $userId,
            $userName,
            (string) $ticket['category'],
            (string) $ticket['priority'],
            (string) ($ticket['status'] ?? 'Open'),
            (string) $ticket['description'],
        ]);
    }
}
