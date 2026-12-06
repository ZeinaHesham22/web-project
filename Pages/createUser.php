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
    <aside class="sidebar">
      <div class="brand">
        <div class="brand-logo"><i class="bi bi-shield-check"></i></div>
        <span>IT Support System</span>
      </div>
      <nav class="nav flex-column gap-1">
        <a class="nav-link" href="itDashboard.html"
          ><i class="bi bi-house-door-fill"></i><span>Dashboard</span></a
        >
        <a class="nav-link active" href="createUser.html" aria-current="page"
          ><i class="bi bi-person-plus-fill"></i><span>Create User</span></a
        >
        <a class="nav-link" href="usersList.html"
          ><i class="bi bi-people-fill"></i><span>All Users</span></a
        >
        <a class="nav-link" href="allTickets.html"
          ><i class="bi bi-ticket-detailed-fill"></i><span>All Tickets</span></a
        >
        <a class="nav-link" href="logout.html"
          ><i class="bi bi-box-arrow-left"></i><span>Logout</span></a
        >
      </nav>
    </aside>
    <div class="main-content">
      <header class="topbar">
        <div class="user-info">
          <div class="avatar">MS</div>
          <div>
            <div class="user-name">Mohamed Soliman</div>
            <div class="user-role">IT Support</div>
          </div>
        </div>
      </header>
      <main class="page-body create-user-page">
        <h1 class="page-title">Create User</h1>
        <p class="page-subtitle">
          Add a new employee account to your support system
        </p>
        <section
          class="card-box create-user-card"
          aria-labelledby="employee-info-title"
        >
          <div class="card-head">
            <h2 class="card-title" id="employee-info-title">
              Employee Information
            </h2>
            <p class="card-description">
              Enter the employee's details below. Fields marked
              <span class="required-mark">*</span> are required.
            </p>
          </div>
          <form
    class="create-user-form"
    id="create-user-form"
    action="../actions/create_user.php"
    method="POST">
            <div class="form-grid">
              <div class="form-group">
                <label for="full-name"
                  >Full Name <span class="required-mark">*</span></label
                ><input
                  class="form-control"
                  type="text"
                  id="full-name"
                  name="full_name"
                  placeholder="Enter employee's full name"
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
                  <option value="" selected disabled>Select department</option>
                  <option value="IT">IT</option>
                  <option value="HR">Human Resources</option>
                  <option value="Finance">Finance</option>
                  <option value="Sales">Sales</option>
                  <option value="Operations">Operations</option>
                  <option value="Other">Other</option>
                </select>
              </div>
              <div class="form-group">
                <label for="role">Account Role</label
                ><input
                  class="form-control"
                  type="text"
                  id="role"
                  name="role"
                  value="Employee"
                  readonly
                /><small class="field-hint"
                  >Only IT staff can create accounts.</small
                >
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
              <a href="itDashboard.html" class="btn-cancel">Cancel</a
              ><button type="submit" class="btn-primary-custom">
                <i class="bi bi-person-plus-fill"></i> Create Account
              </button>
            </div>
            <p
              class="form-feedback"
              id="form-feedback"
              role="status"
              aria-live="polite"
            ></p>
          </form>
        </section>
      </main>
    </div>
   <script src="JavaScript/createUser.js"></script>
  </body>
</html>
