<?php
require_once '../includes/auth.php';

if (!isset($_SESSION['user'])) {
    header('Location: ' . app_url('index.php'));
    exit;
}
$isIt = $_SESSION['user']['role'] === 'it';
$ticketOwner = 'Youssef Ibrahim';
if (!$isIt && strcasecmp($ticketOwner, $_SESSION['user']['name']) !== 0) {
    http_response_code(403);
    exit('Forbidden');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ticket Details | IT Support System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../Style/style.css"><link rel="stylesheet" href="../Style/layout.css"><link rel="stylesheet" href="../Style/components.css"><link rel="stylesheet" href="../Style/ticket_details100.css">
  
</head>
<body>
<div class="app">
 <?php
    $active = $isIt ? 'allTickets.php' : 'myTickets.php';
    include $isIt ? '../includes/sidebar_it.php' : '../includes/sidebar_emp.php';
  ?>

  <main class="main-content">
    
    <?php include '../includes/topbar.php'; ?>
    
    <section class="content">
      <div class="ticket-heading">
        <h1>Ticket #100 - Software installation</h1>
        <span class="status-pill" id="currentStatus">Resolved</span>
      </div>

      <div class="ticket-grid">
        <section class="panel details-panel">
          <div class="details-list">
            <span class="field-label">Created By : </span><span class="field-value">Youssef Ibrahim (Finance)</span>
            <span class="field-label">Assigned To : </span><span class="field-value">Omar Ibrahim (IT)</span>
            <span class="field-label">Category : </span><span class="field-value">Software</span>
            <span class="field-label">Priority : </span><span class="field-value priority">Low</span>
            <span class="field-label">Created At : </span><span class="field-value">2025-04-17 02:20</span>
          </div>

          <div class="tabs">
            <button class="active" type="button" data-tab="description">Description</button>
            <button type="button" data-tab="updates">Updates</button>
          </div>
          <div class="description" id="tabContent">
            We need to install new software on the computer. The required application is not installed, preventing the employee from completing their work.
          </div>

          <form id="commentForm">
            <label class="comment-label" for="comment">Add Update / Comment</label>
            <textarea id="comment" placeholder="Type your message..." required></textarea>
            <div class="comment-actions"><button class="primary-btn" type="submit">Add Comment</button></div>
          </form>
        </section>

        <aside class="right-column">
          <?php if ($isIt): ?>
          <section class="panel status-panel">
            <h2>Change Status</h2>
            <select id="statusSelect" aria-label="Change ticket status">
              <option>Open</option>
              <option>In Progress</option>
              <option selected >Resolved</option>
              <option>Closed</option>
            </select>
            <button class="primary-btn" id="updateStatus" type="button">Update Status</button>
          </section>
          <?php endif; ?>

          <section class="panel updates-panel">
  <h2>Updates</h2>

  <div class="timeline" id="timeline">

    <div class="timeline-item">
      <span class="timeline-avatar">
        <i class="bi bi-person-fill"></i>
      </span>
      <div>
        <strong>Youssef Ibrahim</strong>
        <p>Created the ticket</p>
        <time>2025-04-17 02:20</time>
      </div>
    </div>

    <div class="timeline-item">
      <span class="timeline-avatar">
        <i class="bi bi-person-fill"></i>
      </span>
      <div>
        <strong>Omar Ibrahim</strong>
        <p>Changed status to "Resolved"</p>
        <time>2025-04-17 03:15</time>
      </div>
    </div>

    <div class="timeline-item">
      <span class="timeline-avatar">
        <i class="bi bi-person-fill"></i>
      </span>
      <div>
        <strong>Omar Ibrahim</strong>
        <p>Added a comment</p>
        <time>2025-04-18 12:00</time>
        <p>Working on the issue now.</p>
      </div>
    </div>

  </div>
</section>
        </aside>
      </div>
    </section>
  </main>
</div>
  <script>
const statusSelect = document.getElementById('statusSelect');
const updateBtn = document.getElementById('updateStatus');
if (statusSelect && updateBtn) {   // مش موجودين عند الموظف
  updateBtn.addEventListener('click', () => {
    document.getElementById('currentStatus').textContent = statusSelect.value;
    alert('Ticket status updated to: ' + statusSelect.value);
  });
}
const descriptionText = document.getElementById('tabContent').textContent.trim();
document.querySelectorAll('[data-tab]').forEach(button => {
  button.addEventListener('click', () => {
    document.querySelectorAll('[data-tab]').forEach(b => b.classList.remove('active'));
    button.classList.add('active');
    const content = document.getElementById('tabContent');
    content.textContent = button.dataset.tab === 'description'
      ? descriptionText
      : 'Recent activity and comments for this ticket are shown in the Updates timeline on the right.';
  });
});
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
  name.textContent = <?= json_encode($_SESSION['user']['name']) ?>;
  const paragraph = document.createElement('p');
  paragraph.textContent = message;
  const time = document.createElement('time');
  time.textContent = new Date().toLocaleString();
  body.append(name, paragraph, time);
  item.append(avatar, body);
  document.getElementById('timeline').prepend(item);
  input.value = '';
});
</script>
</body>
</html>
