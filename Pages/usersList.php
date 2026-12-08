<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/data.php';
require_role('it');

$users = session_users();
$currentUser = $_SESSION['user'];
$csrfToken = csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Users List | IT Support System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
    <link rel="stylesheet" href="../Style/style.css" />
    <link rel="stylesheet" href="../Style/layout.css" />
    <link rel="stylesheet" href="../Style/components.css" />
    <link rel="stylesheet" href="../Style/dashboard.css" />
    <link rel="stylesheet" href="../Style/usersList.css" />
  </head>
  <body>
    <?php $active = 'usersList.php'; include '../includes/sidebar_it.php'; ?>
    <div class="main-content">
      <?php include '../includes/topbar.php'; ?>
      <main class="page-body">
        <h1 class="page-title">Users Management</h1>
        <p class="page-subtitle">View and manage all users in the system</p>

        <div class="card-box table-card">
          <div class="card-head users-head">
            <h2 class="card-title">All Users</h2>
            <span class="count-pill"><?= count($users) ?> users</span>
          </div>
          <div class="table-responsive">
            <table class="table table-custom users-table">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Department</th>
                  <th>Role</th>
                  <th>Created At</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
<?php if (empty($users)): ?>
                <tr>
                  <td colspan="7" class="text-center">No users found.</td>
                </tr>
                <?php else: ?>
                  <?php foreach ($users as $user): ?>
                    <?php
                      $name = (string) ($user['name'] ?? '');
                      $parts = preg_split('/\s+/', trim($name)) ?: [];
                      $initials = '';
                      foreach (array_slice($parts, 0, 2) as $part) {
                          if ($part !== '') {
                              $initials .= mb_strtoupper(mb_substr($part, 0, 1));
                          }
                      }
                      if ($initials === '') {
                          $initials = 'U';
                      }

                      $role = strtolower((string) ($user['role'] ?? 'employee'));
                      $roleClass = $role === 'it' ? 'role-it' : 'role-employee';
                      $userId = (int) ($user['id'] ?? 0);
                      $isSelf = isset($currentUser['id']) && (int) $currentUser['id'] === $userId;
                    ?>
                    <tr>
                      <td class="ticket-id"><?= $userId ?></td>
                      <td>
                        <div class="user-cell">
                          <span class="avatar"><?= htmlspecialchars($initials) ?></span>
                          <span class="name"><?= htmlspecialchars($name) ?></span>
                        </div>
                      </td>
                      <td class="col-email"><?= htmlspecialchars((string) ($user['email'] ?? '')) ?></td>
                      <td><span class="dept-pill"><?= htmlspecialchars((string) ($user['department'] ?? '')) ?></span></td>
                      <td><span class="role-pill <?= $roleClass ?>"><?= htmlspecialchars($role) ?></span></td>
                      <td><?= htmlspecialchars((string) ($user['created_at'] ?? '')) ?></td>
                      <td>
                        <div class="row-actions">
                          <a href="editUser.php?id=<?= $userId ?>" class="icon-btn edit" title="Edit"><i class="bi bi-pencil-square"></i></a>
                          <?php if (!$isSelf): ?>
                            <form action="../actions/delete_user.php" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
                              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                              <input type="hidden" name="id" value="<?= $userId ?>">
                              <button type="submit" class="icon-btn delete border-0 bg-transparent" title="Delete">
                                <i class="bi bi-trash3"></i>
                              </button>
                            </form>
                          <?php endif; ?>
                        </div>
                      </td>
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
    <script src="../JavaScript/userlist.js"></script>
  </body>
</html>