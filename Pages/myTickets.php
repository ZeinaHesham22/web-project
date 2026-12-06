<?php
$status = isset($_GET['status']) ? trim($_GET['status']) : '';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My Tickets | IT Support System</title>

    <!-- Bootstrap + Icons -->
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
    <style>
      .table-card {
        padding: 0;
        overflow: hidden;
      }
      .filters-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 16px;
      }
      .filters-bar .form-select,
      .filters-bar .form-control {
        width: auto;
        min-width: 165px;
      }
      .filters-bar .search-box {
        flex-grow: 1;
        min-width: 220px;
      }
    </style>
  </head>
  <body>
    <!-- ===== SIDEBAR (Employee) ===== -->
    <aside class="sidebar">
      <div class="brand">
        <div class="brand-logo"><i class="bi bi-shield-check"></i></div>
        <span>IT Support System</span>
      </div>

      <nav class="nav flex-column gap-1">
        <a class="nav-link" href="empDashboard.html"
          ><i class="bi bi-house-door-fill"></i><span>Dashboard</span></a
        >
        <a class="nav-link" href="createTicket.html"
          ><i class="bi bi-pencil-square"></i><span>Create Ticket</span></a
        >
        <a class="nav-link active" href="myTickets.html"
          ><i class="bi bi-ticket-detailed-fill"></i><span>My Tickets</span></a
        >
        <a class="nav-link" href="logout.html"
          ><i class="bi bi-box-arrow-left"></i><span>Logout</span></a
        >
      </nav>
    </aside>

    <!-- ===== MAIN ===== -->
    <div class="main-content">
      <header class="topbar">
        <div class="user-info">
          <div class="avatar">SM</div>
          <div>
            <div class="user-name">Sara Mohamed</div>
            <div class="user-role">Employee</div>
          </div>
        </div>
      </header>

      <main class="page-body">
        <h1 class="page-title">My Tickets</h1>
        <p class="page-subtitle">Track the status of your support requests.</p>

        <div class="filters-bar">
          <select id="categoryFilter" class="form-select">
            <option value="all">All Categories</option>
            <option value="Software">Software</option>
            <option value="Hardware">Hardware</option>
            <option value="Network">Network</option>
          </select>

          <select id="priorityFilter" class="form-select">
            <option value="all">All Priorities</option>
            <option value="High">High</option>
            <option value="Medium">Medium</option>
            <option value="Low">Low</option>
          </select>

          <select id="statusFilter" class="form-select">
            <option value="all">All Statuses</option>
            <option value="Open">Open</option>
            <option value="In Progress">In Progress</option>
            <option value="Resolved">Resolved</option>
          </select>

          <input
            type="text"
            id="searchInput"
            class="form-control search-box"
            placeholder="Search tickets..."
          />
        </div>

        <div class="card-box table-card">
          <div class="table-responsive">
            <table class="table table-custom" id="ticketsTable">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Title</th>
                  <th>Category</th>
                  <th>Priority</th>
                  <th>Status</th>
                  <th>Created At</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="ticket-id">#103</td>
                  <td>Email issue</td>
                  <td>Software</td>
                  <td>
                    <span class="badge-priority priority-medium">Medium</span>
                  </td>
                  <td><span class="badge-status status-open">Open</span></td>
                  <td>2025-04-19 10:15</td>
                  <td>
                    <a href="ticket_details103.html" class="btn-outline-custom"
                      >View</a
                    >
                  </td>
                </tr>
                <tr>
                  <td class="ticket-id">#102</td>
                  <td>Network issue</td>
                  <td>Network</td>
                  <td>
                    <span class="badge-priority priority-high">High</span>
                  </td>
                  <td>
                    <span class="badge-status status-inprogress"
                      >In Progress</span
                    >
                  </td>
                  <td>2025-04-20 10:30</td>
                  <td>
                    <a href="ticket_details102.html" class="btn-outline-custom"
                      >View</a
                    >
                  </td>
                </tr>
                <tr>
                  <td class="ticket-id">#101</td>
                  <td>Printer not working</td>
                  <td>Hardware</td>
                  <td>
                    <span class="badge-priority priority-medium">Medium</span>
                  </td>
                  <td>
                    <span class="badge-status status-inprogress"
                      >In Progress</span
                    >
                  </td>
                  <td>2025-04-18 4:40</td>
                  <td>
                    <a href="ticket_details101.html" class="btn-outline-custom"
                      >View</a
                    >
                  </td>
                </tr>
                <tr>
                  <td class="ticket-id">#100</td>
                  <td>Software installation</td>
                  <td>Software</td>
                  <td><span class="badge-priority priority-low">Low</span></td>
                  <td>
                    <span class="badge-status status-resolved">Resolved</span>
                  </td>
                  <td>2025-04-17 02:20</td>
                  <td>
                    <a href="ticket_details100.html" class="btn-outline-custom"
                      >View</a
                    >
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div id="noResults" class="text-center text-muted py-4" style="display: none;">
            No matching tickets found.
          </div>
        </div>
      </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      const categoryFilter = document.getElementById("categoryFilter");
      const priorityFilter = document.getElementById("priorityFilter");
      const statusFilter = document.getElementById("statusFilter");
      const searchInput = document.getElementById("searchInput");
      const rows = document.querySelectorAll("#ticketsTable tbody tr");
      const noResults = document.getElementById("noResults");

      function filterTickets() {
        const selectedCategory = categoryFilter.value.toLowerCase();
        const selectedPriority = priorityFilter.value.toLowerCase();
        const selectedStatus = statusFilter.value.toLowerCase();
        const searchQuery = searchInput.value.trim().toLowerCase();

        let visibleCount = 0;

        rows.forEach((row) => {
          const categoryText = row.cells[2].textContent.trim().toLowerCase();
          const priorityText = row.cells[3].textContent.trim().toLowerCase();
          const statusText = row.cells[4].textContent.trim().toLowerCase();
          const rowText = row.textContent.toLowerCase();

          const matchesCategory =
            selectedCategory === "all" || categoryText === selectedCategory;
          const matchesPriority =
            selectedPriority === "all" || priorityText === selectedPriority;
          const matchesStatus =
            selectedStatus === "all" || statusText === selectedStatus;
          const matchesSearch =
            searchQuery === "" || rowText.includes(searchQuery);

          if (
            matchesCategory &&
            matchesPriority &&
            matchesStatus &&
            matchesSearch
          ) {
            row.style.display = "";
            visibleCount++;
          } else {
            row.style.display = "none";
          }
        });

        noResults.style.display = visibleCount === 0 ? "block" : "none";
      }

      categoryFilter.addEventListener("change", filterTickets);
      priorityFilter.addEventListener("change", filterTickets);
      statusFilter.addEventListener("change", filterTickets);
      searchInput.addEventListener("input", filterTickets);
    </script>
    <script>
  document.addEventListener("DOMContentLoaded", () => {
    const getStatus = <?php echo json_encode($status); ?>;
    const statusSelect = document.getElementById("statusFilter");

    if (getStatus && statusSelect) {
      const matchedOption = Array.from(statusSelect.options).find(
        opt => opt.value.toLowerCase() === getStatus.toLowerCase()
      );

      if (matchedOption) {
        statusSelect.value = matchedOption.value;
        statusSelect.dispatchEvent(new Event("change"));
      }
    }
  });
</script>
  </body>
</html>