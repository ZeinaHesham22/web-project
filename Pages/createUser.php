<?php
require_once '../includes/auth.php';
require_once '../includes/data.php';
require_role('it');

// الرسالة والقيم القديمة من actions/create_user.php (بتظهر مرة واحدة)
$flash = $_SESSION['user_form'] ?? null;
unset($_SESSION['user_form']);
$old = $flash['old'] ?? [];
$csrfToken = csrf_token();

function old_value(array $old, string $key): string
{
    return htmlspecialchars($old[$key] ?? '');
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Create User | IT Support System</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="../Style/style.css" />
    <link rel="stylesheet" href="../Style/layout.css" />
    <link rel="stylesheet" href="../Style/components.css" />
    <link rel="stylesheet" href="../Style/createUser.css" />
  </head>
  <body>
    <?php $active = 'createUser.php'; include '../includes/sidebar_it.php'; ?>
    <div class="main-content">
      <?php include '../includes/topbar.php'; ?>
      <main class="page-body create-user-page">
        <h1 class="page-title">Create User</h1>
        <p class="page-subtitle">
          Add a new user account to your support system
        </p>
        <section
          class="card-box create-user-card"
          aria-labelledby="user-info-title"
        >
          <div class="card-head">
            <h2 class="card-title" id="user-info-title">
              User Information
            </h2>
            <p class="card-description">
              Enter the user's details below. Fields marked
              <span class="required-mark">*</span> are required.
            </p>
          </div>
          <form
    class="create-user-form"
    id="create-user-form"
    action="../actions/create_user.php"
    method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
            <div class="form-grid">
              <div class="form-group">
                <label for="full-name"
                  >Full Name <span class="required-mark">*</span></label
                ><input
                  class="form-control"
                  type="text"
                  id="full-name"
                  name="full_name"
                  placeholder="Enter user's full name"
                  value="<?= old_value($old, 'full_name') ?>"
                  autocomplete="name"
                  required
                />
              </div>
              <div class="form-group">
                <label for="email"
                  >Work Email <span class="required-mark">*</span></label
                ><input
                  class="form-control"
                  type="email"
                  id="email"
                  name="email"
                  placeholder="employee@company.com"
                  value="<?= old_value($old, 'email') ?>"
                  autocomplete="email"
                  required
                />
              </div>
              <div class="form-group">
                <label for="employee-id"
                  >Employee ID <span class="required-mark">*</span></label
                ><input
                  class="form-control"
                  type="text"
                  id="employee-id"
                  name="employee_id"
                  placeholder="e.g. EMP-1024"
                  value="<?= old_value($old, 'employee_id') ?>"
                  required
                />
              </div>
              <div class="form-group">
                <label for="department"
                  >Department <span class="required-mark">*</span></label
                ><select
                  class="form-select"
                  id="department"
                  name="department"
                  required
                >
                  <option value="" disabled <?= empty($old['department']) ? 'selected' : '' ?>>Select department</option>
                  <option value="IT" <?= ($old['department'] ?? '') === 'IT' ? 'selected' : '' ?>>IT</option>
                  <option value="HR" <?= ($old['department'] ?? '') === 'HR' ? 'selected' : '' ?>>Human Resources</option>
                  <option value="Finance" <?= ($old['department'] ?? '') === 'Finance' ? 'selected' : '' ?>>Finance</option>
                  <option value="Marketing" <?= ($old['department'] ?? '') === 'Marketing' ? 'selected' : '' ?>>Marketing</option>
                  <option value="Sales" <?= ($old['department'] ?? '') === 'Sales' ? 'selected' : '' ?>>Sales</option>
                  <option value="Operations" <?= ($old['department'] ?? '') === 'Operations' ? 'selected' : '' ?>>Operations</option>
                  <option value="Other" <?= ($old['department'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>
                </select>
              </div>
              <div class="form-group">
                <label for="role">Account Role <span class="required-mark">*</span></label>
                <select class="form-select" id="role" name="role" required>
                  <option value="employee" <?= ($old['role'] ?? 'employee') === 'employee' ? 'selected' : '' ?>>Employee</option>
                  <option value="it" <?= ($old['role'] ?? '') === 'it' ? 'selected' : '' ?>>IT Support</option>
                </select>
                <small class="field-hint">Choose the access level for this account.</small>
              </div>
              <div class="form-group">
                <label for="password"
                  >Temporary Password
                  <span class="required-mark">*</span></label
                ><input
                  class="form-control"
                  type="password"
                  id="password"
                  name="password"
                  placeholder="Create a temporary password"
                  autocomplete="new-password"
                  minlength="8"
                  required
                /><small class="field-hint">Use at least 8 characters.</small>
              </div>
              <div class="form-group">
                <label for="confirm-password"
                  >Confirm Password <span class="required-mark">*</span></label
                ><input
                  class="form-control"
                  type="password"
                  id="confirm-password"
                  name="confirm_password"
                  placeholder="Re-enter the password"
                  autocomplete="new-password"
                  minlength="8"
                  required
                />
              </div>
            </div>
            <div class="form-actions">
              <a href="itDashboard.php" class="btn-cancel">Cancel</a
              ><button type="submit" class="btn-primary-custom">
                <i class="bi bi-person-plus-fill"></i> Create Account
              </button>
            </div>
            <p
              class="form-feedback<?= $flash ? ' is-visible is-' . htmlspecialchars($flash['type']) : '' ?>"
              id="form-feedback"
              role="status"
              aria-live="polite"
            ><?= $flash ? htmlspecialchars($flash['message']) : '' ?></p>
          </form>
        </section>
      </main>
    </div>
   <script src="../JavaScript/createUser.js"></script>
  </body>
</html>
