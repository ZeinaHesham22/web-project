<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/data.php';
require_role('employee');
$userName = (string) $_SESSION['user']['name'];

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
    <?php $active = 'createTicket.php'; include '../includes/sidebar_emp.php'; ?>

   
    <div class="main-content">
      <?php include '../includes/topbar.php'; ?>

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
