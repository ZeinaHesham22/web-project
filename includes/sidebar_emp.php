<?php
// السايدبار بتاع الموظف
// قبل الـ include اكتبي في الصفحة:  $active = 'myTickets.php';
$active = $active ?? '';
$links = [
    ['empDashboard.php', 'bi-house-door-fill',      'Dashboard'],
    ['createTicket.php', 'bi-pencil-square',        'Create Ticket'],
    ['myTickets.php',    'bi-ticket-detailed-fill', 'My Tickets'],
    ['logout.php',       'bi-box-arrow-left',       'Logout'],
];
?>
<aside class="sidebar">
  <div class="brand">
    <div class="brand-logo"><i class="bi bi-shield-check"></i></div>
    <span>IT Support System</span>
  </div>

  <nav class="nav flex-column gap-1">
    <?php foreach ($links as [$href, $icon, $label]): ?>
      <a class="nav-link <?= $href === $active ? 'active' : '' ?>" href="<?= $href ?>">
        <i class="bi <?= $icon ?>"></i><span><?= $label ?></span>
      </a>
    <?php endforeach; ?>
  </nav>
</aside>