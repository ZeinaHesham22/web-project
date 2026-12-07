<?php
require_once __DIR__ . '/../includes/data.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $priority = trim($_POST['priority'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title !== '' && $category !== '' && $priority !== '' && $description !== '') {
        $categoryMap = [
            'hardware' => 'Hardware',
            'software' => 'Software',
            'network' => 'Network',
        ];
        $priorityMap = [
            'low' => 'Low',
            'medium' => 'Medium',
            'high' => 'High',
        ];

        $userName = 'Bavly Adel';
        if (isset($_SESSION['user']) && is_array($_SESSION['user']) && !empty($_SESSION['user']['name'])) {
            $userName = (string) $_SESSION['user']['name'];
        } elseif (isset($_SESSION['user_name']) && is_string($_SESSION['user_name']) && $_SESSION['user_name'] !== '') {
            $userName = $_SESSION['user_name'];
        }

        add_ticket([
            'title' => $title,
            'user' => $userName,
            'category' => $categoryMap[strtolower($category)] ?? ucfirst($category),
            'priority' => $priorityMap[strtolower($priority)] ?? ucfirst($priority),
            'description' => $description,
            'status' => 'Open',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        header('Location: myTickets.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Create Ticket | IT Support System</title>

   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

 
    <link rel="stylesheet" href="../Style/style.css" />
    <link rel="stylesheet" href="../Style/layout.css" />
    <link rel="stylesheet" href="../Style/components.css" />
    <link rel="stylesheet" href="../Style/createTickets.css" />
    
  </head>
  <body>
   
    <aside class="sidebar">
      <div class="brand">
        <div class="brand-logo"><i class="bi bi-shield-check"></i></div>
        <span>IT Support System</span>
      </div>

      <nav class="nav flex-column gap-1">
        <a class="nav-link" href="empDashboard.html"
          ><i class="bi bi-house-door-fill"></i><span>Dashboard</span></a
        >
        <a class="nav-link active" href="createTicket.html"
          ><i class="bi bi-pencil-square"></i><span>Create Ticket</span></a
        >
        <a class="nav-link" href="myTickets.html"
          ><i class="bi bi-ticket-detailed-fill"></i><span>My Tickets</span></a
        >
        <a class="nav-link" href="logout.html"
          ><i class="bi bi-box-arrow-left"></i><span>Logout</span></a
        >
      </nav>
    </aside>

   
    <div class="main-content">
      <header class="topbar">S
        <div class="user-info">
          <div class="avatar">BA</div>
          <div>
            <div class="user-name">Bavly Adel</div>
            <div class="user-role">Employee</div>
          </div>
        </div>
      </header>

      <main class="page-body">
        <div class="card-box ticket-card">
          <h2>Create New Ticket</h2>
          <p class="subtitle">
            Describe your issue and we'll help you as soon as possible.
          </p>

          <form action="" method="POST">
            <div class="field">
              <label>Title</label>
              <input type="text" name="title" placeholder="Enter ticket title" required />
            </div>

            <div class="form-row">
              <div class="field">
                <label>Category</label>
                <select name="category" required>
                  <option value="" disabled selected>Select category</option>
                  <option value="hardware">Hardware</option>
                  <option value="software">Software</option>
                  <option value="network">Network</option>
                </select>
              </div>
              <div class="field">
                <label>Priority</label>
                <select name="priority" required>
                  <option value="" disabled selected>Select priority</option>
                  <option value="low">Low</option>
                  <option value="medium">Medium</option>
                  <option value="high">High</option>
                </select>
              </div>
            </div>

            <div class="field">
              <label>Description</label>
              <textarea name="description"
                placeholder="Describe your issue in detail..."
                required
              ></textarea>
            </div>

            <button type="submit" class="btn">Submit Ticket</button>
          </form>
        </div>
      </main>
    </div>
    <script src="../JavaScript/create-ticket.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
