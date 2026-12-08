<?php
$status = isset($_GET['status']) ? trim($_GET['status']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Tickets | IT Support System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Shared CSS -->
    <link rel="stylesheet" href="../Style/style.css">
    <link rel="stylesheet" href="../Style/layout.css">
    <link rel="stylesheet" href="../Style/components.css">
    <link rel="stylesheet" href="../Style/dashboard.css">

    <!-- Page CSS -->
    <link rel="stylesheet" href="../Style/allTickets.css">
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-logo">
                <i class="bi bi-shield-check"></i>
            </div>
            <span>IT Support System</span>
        </div>

        <nav class="nav flex-column gap-1">
            <a class="nav-link" href="itDashboard.php">
                <i class="bi bi-house-door-fill"></i>
                <span>Dashboard</span>
            </a>

            <a class="nav-link" href="createUser.php">
                <i class="bi bi-person-plus-fill"></i>
                <span>Create User</span>
            </a>

            <a class="nav-link" href="usersList.php">
                <i class="bi bi-people-fill"></i>
                <span>All Users</span>
            </a>

            <a class="nav-link active" href="allTickets.php">
                <i class="bi bi-ticket-detailed-fill"></i>
                <span>All Tickets</span>
            </a>

            <a class="nav-link" href="logout.php">
                <i class="bi bi-box-arrow-left"></i>
                <span>Logout</span>
            </a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <header class="topbar">
            <div class="user-info">
                <div class="avatar">AH</div>
                <div>
                    <div class="user-name">Ahmed Hassan</div>
                    <div class="user-role">IT Support</div>
                </div>
            </div>
        </header>

        <main class="page-body">

            <h1 class="page-title">All Tickets</h1>
            <p class="page-subtitle">Manage and track all support tickets.</p>

            <div class="tickets-container">

                <!-- FILTERS -->
                <div class="filters">

                    <select id="categoryFilter" class="form-select">
                        <option value="all">All Categories</option>
                        <option value="Software">Software</option>
                        <option value="Hardware">Hardware</option>
                        <option value="Network">Network</option>
                    </select>

                    <select id="priorityFilter">
                        <option value="all">All Priorities</option>
                        <option value="High">High</option>
                        <option value="Medium">Medium</option>
                        <option value="Low">Low</option>
                    </select>

                    <select id="statusFilter">
                        <option value="all">All Statuses</option>
                        <option value="Open">Open</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Resolved">Resolved</option>
                    </select>

                    <input type="text" id="searchInput" placeholder="Search tickets...">

                </div>

                <!-- TABLE -->
                <div class="table-wrap">

                    <table id="ticketsTable">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>User</th>
                                <th>Category</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>#103</td>
                                <td>Email issue</td>
                                <td>Sara Mohamed</td>
                                <td>Software</td>
                                <td><span class="ticket-badge medium">Medium</span></td>
                                <td><span class="ticket-badge open">Open</span></td>
                                <td>2025-04-19 10:15</td>
                                <td><a href="ticket_details.php?id=103" class="btn-view">View</a></td>
                            </tr>

                            <tr>
                                <td>#102</td>
                                <td>Network issue</td>
                                <td>Ahmed Ali</td>
                                <td>Network</td>
                                <td><span class="ticket-badge high">High</span></td>
                                <td><span class="ticket-badge in-progress">In Progress</span></td>
                                <td>2025-04-20 10:30</td>
                                <td><a href="ticket_details.php?id=102" class="btn-view">View</a></td>
                            </tr>

                            <tr>
                                <td>#101</td>
                                <td>Printer not working</td>
                                <td>Sara Mohamed</td>
                                <td>Hardware</td>
                                <td><span class="ticket-badge medium">Medium</span></td>
                                <td><span class="ticket-badge in-progress">In Progress</span></td>
                                <td>2025-04-18 16:40</td>
                                <td><a href="ticket_details.php?id=101" class="btn-view">View</a></td>
                            </tr>

                            <tr>
                                <td>#100</td>
                                <td>Software installation</td>
                                <td>Youssef Ibrahim</td>
                                <td>Software</td>
                                <td><span class="ticket-badge low">Low</span></td>
                                <td><span class="ticket-badge resolved">Resolved</span></td>
                                <td>2025-04-17 02:20</td>
                                <td><a href="ticket_details.php?id=100" class="btn-view">View</a></td>
                            </tr>

                        </tbody>

                    </table>

                </div>

                <div id="noResults" class="no-results">
                    No matching tickets found.
                </div>

            </div>

        </main>

    </div>

    <!-- JavaScript -->
    <script src="../JavaScript/allTickets.js"></script>
<script>document.addEventListener("DOMContentLoaded", () => { const getStatus = <?php echo json_encode($status); ?>; const statusSelect = document.getElementById("statusFilter"); if (getStatus && statusSelect) { const matchedOption = Array.from(statusSelect.options).find(opt => opt.value.toLowerCase() === getStatus.toLowerCase()); if (matchedOption) { statusSelect.value = matchedOption.value; statusSelect.dispatchEvent(new Event("change")); } } });</script>
</body>
</html>
