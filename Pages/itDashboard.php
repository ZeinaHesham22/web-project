<?php
require_once '../includes/auth.php';
require_once '../includes/data.php';
// require_role('it');   // فعّليها لما اللوجين يشتغل

$tickets = get_tickets();
$counts  = count_by_status($tickets);

// أحدث 5 تيكتس
$recent = array_slice($tickets, 0, 5);

// التيكتس اللي أولويتها High
$high = array_filter($tickets, fn($t) => $t['priority'] === 'High');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>IT Dashboard | IT Support System</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <link rel="stylesheet" href="../Style/style.css">
  <link rel="stylesheet" href="../Style/layout.css">
  <link rel="stylesheet" href="../Style/components.css">
  <link rel="stylesheet" href="../Style/dashboard.css">
</head>
<body>

  <?php $active = 'itDashboard.php'; include '../includes/sidebar_it.php'; ?>

  <div class="main-content">
    <?php include '../includes/topbar.php'; ?>

    <main class="page-body">
      <h1 class="page-title">IT Dashboard</h1>
      <p class="page-subtitle">Overview of your support system</p>

      <!-- Stats -->
      <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
          <div class="card-box stat-card">
            <div class="stat-icon total"><i class="bi bi-ticket-perforated-fill"></i></div>
            <div>
              <div class="stat-label">Total Tickets</div>
              <div class="stat-value"><?= count($tickets) ?></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="card-box stat-card">
            <div class="stat-icon open"><i class="bi bi-envelope-open-fill"></i></div>
            <div>
              <div class="stat-label">Open</div>
              <div class="stat-value"><?= $counts['Open'] ?></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="card-box stat-card">
            <div class="stat-icon inprogress"><i class="bi bi-hourglass-split"></i></div>
            <div>
              <div class="stat-label">In Progress</div>
              <div class="stat-value"><?= $counts['In Progress'] ?></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="card-box stat-card">
            <div class="stat-icon resolved"><i class="bi bi-check-circle-fill"></i></div>
            <div>
              <div class="stat-label">Resolved</div>
              <div class="stat-value"><?= $counts['Resolved'] ?></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Tables -->
      <div class="row g-3">

        <!-- Recent Tickets -->
        <div class="col-xl-7">
          <div class="card-box table-card h-100">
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
                  <?php foreach ($recent as $t): ?>
                  <tr>
                    <td class="ticket-id">#<?= $t['id'] ?></td>
                    <td><?= htmlspecialchars($t['title']) ?></td>
                    <td><span class="badge-priority priority-<?= strtolower($t['priority']) ?>"><?= $t['priority'] ?></span></td>
                    <td><span class="badge-status status-<?= strtolower(str_replace(' ', '', $t['status'])) ?>"><?= $t['status'] ?></span></td>
                    <td><?= $t['created_at'] ?></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- High Priority Tickets -->
        <div class="col-xl-5">
          <div class="card-box table-card h-100 d-flex flex-column">
            <div class="card-head">
              <h2 class="card-title">High Priority Tickets</h2>
            </div>
            <div class="table-responsive flex-grow-1">
              <table class="table table-custom">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Priority</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($high as $t): ?>
                  <tr>
                    <td class="ticket-id">#<?= $t['id'] ?></td>
                    <td><?= htmlspecialchars($t['title']) ?></td>
                    <td><span class="badge-priority priority-high">High</span></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <div class="card-foot">
              <a href="allTickets.php" class="link-primary-custom">View All Tickets <i class="bi bi-arrow-right"></i></a>
            </div>
          </div>
        </div>

      </div>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>