<?php
require_once '../includes/auth.php';
require_once '../includes/data.php';

// المستخدم الحالي (مستخدم IT تجريبي لحد ما اللوجين يتفعّل)
$me     = $_SESSION['user'] ?? ['name' => 'Ahmed Hassan', 'role' => 'it'];
$isIT   = ($me['role'] === 'it');

// التيكت من الرابط: ticket_details.php?id=102
$ticket = get_ticket($_GET['id'] ?? 0);
if (!$ticket) {
    http_response_code(404);
    exit('Ticket not found');
}

// الموظف يشوف تيكتساته هو بس
if (!$isIT && $ticket['user'] !== $me['name']) {
    http_response_code(403);
    exit('Forbidden');
}

$updates    = get_ticket_updates($ticket);
$statuses   = ['Open', 'In Progress', 'Resolved', 'Closed'];
$assignedTo = $ticket['assigned_to'] ?? 'Not assigned yet';
$priorityClass = 'priority-' . strtolower($ticket['priority']);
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

          <form id="commentForm">
            <label class="comment-label" for="comment">Add Update / Comment</label>
            <textarea id="comment" placeholder="Type your message..." required></textarea>
            <div class="comment-actions"><button class="primary-btn" type="submit">Add Comment</button></div>
          </form>
        </section>

        <aside class="right-column">
          <?php if ($isIT): ?>
          <section class="panel status-panel">
            <h2>Change Status</h2>
            <select id="statusSelect" aria-label="Change ticket status">
              <?php foreach ($statuses as $s): ?>
                <option <?= $s === $ticket['status'] ? 'selected' : '' ?>><?= $s ?></option>
              <?php endforeach; ?>
            </select>
            <button class="primary-btn" id="updateStatus" type="button">Update Status</button>
          </section>
          <?php endif; ?>

          <section class="panel updates-panel">
            <h2>Updates</h2>

            <div class="timeline" id="timeline">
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
const DESCRIPTION = <?= json_encode($ticket['description']) ?>;
const ME_NAME     = <?= json_encode($me['name']) ?>;

const statusSelect = document.getElementById('statusSelect');
const updateBtn    = document.getElementById('updateStatus');
if (updateBtn) {
  updateBtn.addEventListener('click', () => {
    document.getElementById('currentStatus').textContent = statusSelect.value;
    alert('Ticket status updated to: ' + statusSelect.value);
  });
}

document.querySelectorAll('[data-tab]').forEach(button => {
  button.addEventListener('click', () => {
    document.querySelectorAll('[data-tab]').forEach(b => b.classList.remove('active'));
    button.classList.add('active');
    document.getElementById('tabContent').textContent = button.dataset.tab === 'description'
      ? DESCRIPTION
      : 'Recent activity and comments for this ticket are shown in the Updates timeline on the right.';
  });
});

// نفس صيغة الوقت في كل الموقع: YYYY-MM-DD HH:mm
function nowStamp() {
  const d = new Date(), p = n => String(n).padStart(2, '0');
  return d.getFullYear() + '-' + p(d.getMonth() + 1) + '-' + p(d.getDate()) + ' ' + p(d.getHours()) + ':' + p(d.getMinutes());
}

document.getElementById('commentForm').addEventListener('submit', event => {
  event.preventDefault();
  const input = document.getElementById('comment');
  const message = input.value.trim();
  if (!message) return;

  const item = document.createElement('div');
  item.className = 'timeline-item';
  const avatar = document.createElement('span');
  avatar.className = 'timeline-avatar';
  avatar.innerHTML = '<i class="bi bi-person-fill"></i>';
  const body = document.createElement('div');
  const name = document.createElement('strong');
  name.textContent = ME_NAME;
  const paragraph = document.createElement('p');
  paragraph.textContent = message;
  const time = document.createElement('time');
  time.textContent = nowStamp();
  body.append(name, paragraph, time);
  item.append(avatar, body);
  document.getElementById('timeline').prepend(item);
  input.value = '';
});
</script>
</body>
</html>