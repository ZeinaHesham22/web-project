<?php
// السايدبار بتاع الـ IT
// قبل الـ include اكتبي في الصفحة:  $active = 'allTickets.php';
$active = $active ?? '';
$links = [
    ['itDashboard.php', 'bi-house-door-fill',      'Dashboard'],
    ['createUser.php',  'bi-person-plus-fill',     'Create User'],
    ['usersList.html',  'bi-people-fill',          'All Users'],
    ['allTickets.php',  'bi-ticket-detailed-fill', 'All Tickets'],
    ['../actions/logout.php', 'bi-box-arrow-left',  'Logout'],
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