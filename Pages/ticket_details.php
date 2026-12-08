<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/data.php';

if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
    header('Location: ' . app_url('index.php'));
    exit;
}

$me = $_SESSION['user'];
$role = $me['role'] ?? '';
if (!in_array($role, ['it', 'employee'], true)) {
    http_response_code(403);
    exit('Forbidden');
}
$isIT = $role === 'it';

$ticketId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if ($ticketId === false || $ticketId === null || $ticketId < 1) {
    http_response_code(404);
    exit('Ticket not found');
}

$ticket = get_ticket($ticketId);
if (!$ticket) {
    http_response_code(404);
    exit('Ticket not found');
}

$userName = (string) ($me['name'] ?? '');
if (!$isIT && ($userName === '' || (string) $ticket['user'] !== $userName)) {
    http_response_code(403);
    exit('Forbidden');
}

$statuses   = ['Open', 'In Progress', 'Resolved', 'Closed'];
$assignedTo = $ticket['assigned_to'] ?? 'Not assigned yet';
$priorityClass = 'priority-' . strtolower($ticket['priority']);

$csrfToken = csrf_token();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = $_POST['csrf_token'] ?? null;
    if (!verify_csrf_token($submittedToken)) {
        http_response_code(403);
        exit('Invalid request token');
    }

    $action = $_POST['action'] ?? '';
    if (!is_string($action)) {
        http_response_code(400);
        exit('Invalid request');
    }

    if ($action === 'update_status') {
        if (!$isIT) {
            http_response_code(403);
            exit('Forbidden');
        }

        $newStatus = $_POST['status'] ?? '';
        if (!is_string($newStatus) || !in_array($newStatus, $statuses, true)) {
            http_response_code(400);
            exit('Invalid ticket status');
        }
        if (!update_ticket_status($ticketId, $newStatus, $userName)) {
            http_response_code(404);
            exit('Ticket not found');
        }
    } elseif ($action === 'add_update') {
        $comment = $_POST['comment'] ?? '';
        if (!is_string($comment)) {
            http_response_code(400);
            exit('Invalid update');
        }
        $comment = trim($comment);
        if ($comment === '' || strlen($comment) > 4000) {
            http_response_code(400);
            exit('Update must be between 1 and 4000 characters');
        }
        if (!add_ticket_update($ticketId, $userName, $comment)) {
            http_response_code(404);
            exit('Ticket not found');
        }
    } else {
        http_response_code(400);
        exit('Invalid request');
    }

    header('Location: ticket_details.php?id=' . $ticketId);
    exit;
}

$updates = get_ticket_updates($ticketId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ticket #<?= (int) $ticket['id'] ?> | IT Support System</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <link rel="stylesheet" href="../Style/style.css">
  <link rel="stylesheet" href="../Style/layout.css">
  <link rel="stylesheet" href="../Style/components.css">
  <link rel="stylesheet" href="../Style/ticketDetails.css">
</head>
<body>

  <?php
  if ($isIT) {
      $active = 'allTickets.php';
      include '../includes/sidebar_it.php';
  } else {
      $active = 'myTickets.php';
      include '../includes/sidebar_emp.php';
  }
  ?>

  <div class="main-content">
    <?php include '../includes/topbar.php'; ?>

    <main class="page-body">
      <div class="ticket-heading">
        <h1>Ticket #<?= (int) $ticket['id'] ?> - <?= htmlspecialchars($ticket['title']) ?></h1>
        <span class="status-pill" id="currentStatus"><?= htmlspecialchars($ticket['status']) ?></span>
      </div>

      <div class="ticket-grid">
        <section class="panel details-panel">
          <div class="details-list">
            <span class="field-label">Created By :</span><span class="field-value"><?= htmlspecialchars($ticket['user']) ?></span>
            <span class="field-label">Assigned To :</span><span class="field-value"><?= htmlspecialchars($assignedTo) ?></span>
            <span class="field-label">Category :</span><span class="field-value"><?= htmlspecialchars($ticket['category']) ?></span>
            <span class="field-label">Priority :</span><span class="field-value priority"><?= htmlspecialchars($ticket['priority']) ?></span>
            <span class="field-label">Created At :</span><span class="field-value"><?= htmlspecialchars($ticket['created_at']) ?></span>
          </div>

          <div class="tabs">
            <button class="active" type="button" data-tab="description">Description</button>
            <button type="button" data-tab="updates">Updates</button>
          </div>
          <div class="description" id="tabContent"><?= htmlspecialchars($ticket['description']) ?></div>

          <form id="commentForm" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
            <input type="hidden" name="action" value="add_update">
            <label class="comment-label" for="comment">Add Update / Comment</label>
            <textarea id="comment" name="comment" placeholder="Type your message..." maxlength="4000" required></textarea>
            <div class="comment-actions"><button class="primary-btn" type="submit">Add Comment</button></div>
          </form>
        </section>

        <aside class="right-column">
          <?php if ($isIT): ?>
          <section class="panel status-panel">
            <h2>Change Status</h2>
            <form method="POST">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
              <input type="hidden" name="action" value="update_status">
              <select id="statusSelect" name="status" aria-label="Change ticket status">
                <?php foreach ($statuses as $s): ?>
                  <option value="<?= htmlspecialchars($s) ?>" <?= $s === $ticket['status'] ? 'selected' : '' ?>><?= htmlspecialchars($s) ?></option>
                <?php endforeach; ?>
              </select>
              <button class="primary-btn" id="updateStatus" type="submit">Update Status</button>
            </form>
          </section>
          <?php endif; ?>

          <section class="panel updates-panel">
            <h2>Updates</h2>

            <div class="timeline" id="timeline">
              <?php if (!$updates): ?>
              <p class="text-muted">No updates yet.</p>
              <?php endif; ?>
              <?php foreach (array_reverse($updates) as $u): ?>
              <div class="timeline-item">
                <span class="timeline-avatar"><i class="bi bi-person-fill"></i></span>
                <div>
                  <strong><?= htmlspecialchars($u['by']) ?></strong>
                  <p><?= htmlspecialchars($u['text']) ?></p>
                  <time><?= htmlspecialchars($u['time']) ?></time>
                  <?php if ($u['note'] !== ''): ?><p><?= htmlspecialchars($u['note']) ?></p><?php endif; ?>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </section>
        </aside>
      </div>
    </main>
  </div>

<script>
const DESCRIPTION = <?= json_encode($ticket['description'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

document.querySelectorAll('[data-tab]').forEach(button => {
  button.addEventListener('click', () => {
    document.querySelectorAll('[data-tab]').forEach(b => b.classList.remove('active'));
    button.classList.add('active');
    document.getElementById('tabContent').textContent = button.dataset.tab === 'description'
      ? DESCRIPTION
      : 'Recent activity and comments for this ticket are shown in the Updates timeline on the right.';
  });
});

</script>
</body>
</html>