<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/data.php';
require_role('it');

$userId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if ($userId === false || $userId === null || $userId < 1) {
    http_response_code(404);
    exit('User not found');
}

$editUser = null;
foreach (session_users() as $candidate) {
    if ((int) ($candidate['id'] ?? 0) === $userId) {
        $editUser = $candidate;
        break;
    }
}
if ($editUser === null) {
    http_response_code(404);
    exit('User not found');
}

$flash = $_SESSION['user_edit_form'] ?? null;
unset($_SESSION['user_edit_form']);
$old = is_array($flash['old'] ?? null) ? $flash['old'] : [];
$currentUserId = (int) ($_SESSION['user']['id'] ?? 0);
$isSelf = $currentUserId === $userId;
$roleValue = (string) ($isSelf ? $editUser['role'] : ($old['role'] ?? $editUser['role']));
$csrfToken = csrf_token();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Edit User | IT Support System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
    <link rel="stylesheet" href="../Style/style.css" />
    <link rel="stylesheet" href="../Style/layout.css" />
    <link rel="stylesheet" href="../Style/components.css" />
    <link rel="stylesheet" href="../Style/createUser.css" />
  </head>
  <body>
    <?php $active = 'usersList.php'; include '../includes/sidebar_it.php'; ?>
    <div class="main-content">
      <?php include '../includes/topbar.php'; ?>
      <main class="page-body create-user-page">
        <h1 class="page-title">Edit User</h1>
        <p class="page-subtitle">Update account information and access role.</p>
        <section class="card-box create-user-card" aria-labelledby="edit-user-title">
          <div class="card-head">
            <h2 class="card-title" id="edit-user-title">User Information</h2>
            <p class="card-description">Update the selected account's details.</p>
          </div>
          <form class="create-user-form" action="../actions/update_user.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
            <input type="hidden" name="user_id" value="<?= $userId ?>">
            <div class="form-grid">
              <div class="form-group">
                <label for="full-name">Full Name <span class="required-mark">*</span></label>
                <input class="form-control" type="text" id="full-name" name="full_name" maxlength="100" value="<?= htmlspecialchars((string) ($old['full_name'] ?? $editUser['name'])) ?>" required />
              </div>
              <div class="form-group">
                <label for="email">Work Email <span class="required-mark">*</span></label>
                <input class="form-control" type="email" id="email" name="email" value="<?= htmlspecialchars((string) ($old['email'] ?? $editUser['email'])) ?>" required />
              </div>
              <div class="form-group">
                <label for="employee-id">Employee ID <span class="required-mark">*</span></label>
                <input class="form-control" type="text" id="employee-id" name="employee_id" maxlength="20" value="<?= htmlspecialchars((string) ($old['employee_id'] ?? $editUser['employee_id'])) ?>" required />
              </div>
              <div class="form-group">
                <label for="department">Department <span class="required-mark">*</span></label>
                <?php $departmentValue = (string) ($old['department'] ?? $editUser['department']); ?>
                <select class="form-select" id="department" name="department" required>
                  <?php foreach (['IT', 'HR', 'Finance', 'Marketing', 'Sales', 'Operations', 'Other'] as $department): ?>
                    <option value="<?= htmlspecialchars($department) ?>" <?= $departmentValue === $department ? 'selected' : '' ?>><?= htmlspecialchars($department) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group">
                <label for="role">Account Role <span class="required-mark">*</span></label>
                <select class="form-select" id="role" <?= $isSelf ? 'disabled' : 'name="role"' ?> required>
                  <option value="employee" <?= $roleValue === 'employee' ? 'selected' : '' ?>>Employee</option>
                  <option value="it" <?= $roleValue === 'it' ? 'selected' : '' ?>>IT Support</option>
                </select>
                <?php if ($isSelf): ?>
                  <input type="hidden" name="role" value="<?= htmlspecialchars($roleValue) ?>">
                  <small class="field-hint">You cannot change your own account role.</small>
                <?php else: ?>
                  <small class="field-hint">Choose the access level for this account.</small>
                <?php endif; ?>
              </div>
            </div>
            <div class="form-actions">
              <a href="usersList.php" class="btn-cancel">Cancel</a>
              <button type="submit" class="btn-primary-custom"><i class="bi bi-save"></i> Save Changes</button>
            </div>
            <?php if (is_array($flash)): ?>
              <p class="form-feedback is-visible <?= ($flash['type'] ?? '') === 'error' ? 'is-error' : '' ?>" role="status" aria-live="polite"><?= htmlspecialchars((string) ($flash['message'] ?? '')) ?></p>
            <?php endif; ?>
          </form>
        </section>
      </main>
    </div>
  </body>
</html>
