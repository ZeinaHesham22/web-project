<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/data.php';
require_role('it');

$statusInput = $_GET['status'] ?? '';
$status = is_string($statusInput) ? trim($statusInput) : '';
$tickets = get_tickets();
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

    <?php $active = 'allTickets.php'; include '../includes/sidebar_it.php'; ?>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <?php include '../includes/topbar.php'; ?>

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
                        <option value="Closed">Closed</option>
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
                            <?php foreach ($tickets as $ticket): ?>
                                <?php
                                    $ticketId = (int) $ticket['id'];
                                    $priority = (string) $ticket['priority'];
                                    $statusLabel = (string) $ticket['status'];
                                    $priorityClass = strtolower(str_replace(' ', '-', $priority));
                                    $statusClass = strtolower(str_replace(' ', '-', $statusLabel));
                                ?>
                                <tr>
                                    <td>#<?= $ticketId ?></td>
                                    <td><?= htmlspecialchars((string) $ticket['title']) ?></td>
                                    <td><?= htmlspecialchars((string) $ticket['user']) ?></td>
                                    <td><?= htmlspecialchars((string) $ticket['category']) ?></td>
                                    <td><span class="ticket-badge <?= htmlspecialchars($priorityClass) ?>"><?= htmlspecialchars($priority) ?></span></td>
                                    <td><span class="ticket-badge <?= htmlspecialchars($statusClass) ?>"><?= htmlspecialchars($statusLabel) ?></span></td>
                                    <td><?= htmlspecialchars((string) $ticket['created_at']) ?></td>
                                    <td><a href="ticket_details.php?id=<?= $ticketId ?>" class="btn-view">View</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>

                </div>

                <div id="noResults" class="no-results" style="<?= $tickets ? 'display: none;' : 'display: block;' ?>">
                    <?= $tickets ? 'No matching tickets found.' : 'No tickets found.' ?>
                </div>

            </div>

        </main>

    </div>

    <!-- JavaScript -->
    <script src="../JavaScript/allTickets.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const getStatus = <?= json_encode($status, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    const statusSelect = document.getElementById("statusFilter");
    if (getStatus && statusSelect) {
        const matchedOption = Array.from(statusSelect.options).find(
            option => option.value.toLowerCase() === getStatus.toLowerCase()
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
