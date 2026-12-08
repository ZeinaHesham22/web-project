<?php
require_once __DIR__ . '/../includes/auth.php';
require_role('employee');
require_once __DIR__ . '/../includes/data.php';

$currentUser = $_SESSION['user'] ?? [];
$userName = (string) ($currentUser['name'] ?? 'Employee');
$userRole = ucfirst((string) ($currentUser['role'] ?? 'employee'));

// استخراج أول حرفين للاسم لعرضهم في الـ Avatar
$nameParts = preg_split('/\s+/', trim($userName)) ?: [];
$initials = '';
foreach (array_slice($nameParts, 0, 2) as $part) {
    if ($part !== '') {
        $initials .= mb_strtoupper(mb_substr($part, 0, 1));
    }
}
if ($initials === '') {
    $initials = 'EM';
}

// تصفية التيكتس الخاصة بالمستخدم المسجل حالياً فقط
$allTickets = get_tickets();
$myTickets = array_values(array_filter($allTickets, function (array $ticket) use ($userName): bool {
    return strcasecmp((string) ($ticket['user'] ?? ''), $userName) === 0;
}));

$counts = count_by_status($myTickets);
$totalCount = count($myTickets);
$openCount = (int) ($counts['Open'] ?? 0);
$inProgressCount = (int) ($counts['In Progress'] ?? 0);
$resolvedCount = (int) ($counts['Resolved'] ?? 0);

// عرض أحدث التيكتس للمستخدم (مثلاً آخر 5)
$recentTickets = array_slice($myTickets, 0, 5);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Employee Dashboard | IT Support System</title>

    <!-- Bootstrap + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

    <!-- المشتركة بالترتيب ده، وملف الصفحة آخر واحد -->
    <link rel="stylesheet" href="../Style/style.css" />
    <link rel="stylesheet" href="../Style/layout.css" />
    <link rel="stylesheet" href="../Style/components.css" />
    <link rel="stylesheet" href="../Style/dashboard.css" />
    <link rel="stylesheet" href="../Style/empDashboard.css" />
  </head>
  <body>
    <!-- ===== SIDEBAR (Employee) ===== -->
    <aside class="sidebar">
      <div class="brand">
        <div class="brand-logo"><i class="bi bi-shield-check"></i></div>
        <span>IT Support System</span>
      </div>

      <nav class="nav flex-column gap-1">
        <a class="nav-link active" href="empDashboard.php"
          ><i class="bi bi-house-door-fill"></i><span>Dashboard</span></a
        >
        <a class="nav-link" href="createTicket.php"
          ><i class="bi bi-pencil-square"></i><span>Create Ticket</span></a
        >
        <a class="nav-link" href="myTickets.php"
          ><i class="bi bi-ticket-detailed-fill"></i><span>My Tickets</span></a
        >
        <a class="nav-link" href="../actions/logout.php"
          ><i class="bi bi-box-arrow-left"></i><span>Logout</span></a
        >
      </nav>
    </aside>

    <!-- ===== MAIN ===== -->
    <div class="main-content">
      <header class="topbar">
        <div class="user-info">
          <div class="avatar"><?= htmlspecialchars($initials) ?></div>
          <div>
            <div class="user-name"><?= htmlspecialchars($userName) ?></div>
            <div class="user-role"><?= htmlspecialchars($userRole) ?></div>
          </div>
        </div>
      </header>

      <main class="page-body">
        <!-- Welcome -->
        <div class="welcome-bar">
          <div>
            <h1 class="page-title">Welcome, <?= htmlspecialchars($userName) ?>!</h1>
            <p class="page-subtitle">Here's what's happening with your support tickets.</p>
          </div>
          <a href="createTicket.php" class="btn-primary-custom btn-new-ticket">
            <i class="bi bi-plus-lg"></i> Create New Ticket
          </a>
        </div>

        <!-- Stats -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-xl-3">
            <div class="card-box stat-card">
              <div class="stat-icon total"><i class="bi bi-ticket-perforated-fill"></i></div>
              <div>
                <div class="stat-label">Total Tickets</div>
                <div class="stat-value"><?= $totalCount ?></div>
              </div>
            </div>
          </div>
          <div class="col-6 col-xl-3">
            <div class="card-box stat-card">
              <div class="stat-icon open"><i class="bi bi-envelope-open-fill"></i></div>
              <div>
                <div class="stat-label">Open</div>
                <div class="stat-value"><?= $openCount ?></div>
              </div>
            </div>
          </div>
          <div class="col-6 col-xl-3">
            <div class="card-box stat-card">
              <div class="stat-icon inprogress"><i class="bi bi-hourglass-split"></i></div>
              <div>
                <div class="stat-label">In Progress</div>
                <div class="stat-value"><?= $inProgressCount ?></div>
              </div>
            </div>
          </div>
          <div class="col-6 col-xl-3">
            <div class="card-box stat-card">
              <div class="stat-icon resolved"><i class="bi bi-check-circle-fill"></i></div>
              <div>
                <div class="stat-label">Resolved</div>
                <div class="stat-value"><?= $resolvedCount ?></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Recent Tickets -->
        <div class="card-box table-card">
          <div class="card-head">
            <h2 class="card-title">Recent Tickets</h2>
          </div>
          <div class="table-responsive">
            <table class="table table-custom">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Title</th>
                  <th>Priority</th>
                  <th>Status</th>
                  <th>Created At</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($recentTickets)): ?>
                  <tr>
                    <td colspan="5" class="text-center py-4">No tickets found for your account yet.</td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($recentTickets as $ticket): ?>
                    <?php
                      $priority = (string) ($ticket['priority'] ?? 'Low');
                      $priorityClass = match (strtolower($priority)) {
                          'high' => 'priority-high',
                          'medium' => 'priority-medium',
                          default => 'priority-low',
                      };

                      $status = (string) ($ticket['status'] ?? 'Open');
                      $statusClass = match (strtolower($status)) {
                          'in progress' => 'status-inprogress',
                          'resolved' => 'status-resolved',
                          default => 'status-open',
                      };
                    ?>
                    <tr>
                      <td class="ticket-id">#<?= htmlspecialchars((string) ($ticket['id'] ?? '')) ?></td>
                      <td><?= htmlspecialchars((string) ($ticket['title'] ?? '')) ?></td>
                      <td><span class="badge-priority <?= $priorityClass ?>"><?= htmlspecialchars($priority) ?></span></td>
                      <td><span class="badge-status <?= $statusClass ?>"><?= htmlspecialchars($status) ?></span></td>
                      <td><?= htmlspecialchars((string) ($ticket['created_at'] ?? '')) ?></td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>