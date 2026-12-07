<?php
require_once '../includes/auth.php';

if (isset($_SESSION['user'])) {
    header('Location: ' . app_url('actions/logout.php'));
    exit;
}
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Logout | IT Support System</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../Style/logout.css">
</head>
<body>
  <main class="logout-page">
    <section class="logout-stage">
      <div class="logout-card">
        <div class="success-icon">
          <i class="bi bi-check-lg"></i>
        </div>
        <h2>You have been logged out</h2>
        <p>Thank you for using IT Support System</p>
        <a class="primary-btn" href="<?= htmlspecialchars(app_url('index.php')) ?>">Login Again</a>
      </div>
    </section>
  </main>
</body>
</html>
