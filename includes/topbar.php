<?php
// الـ topbar: الاسم والدور بييجوا من الـ session
// (لحد ما اللوجين يخلص، بيستخدم مستخدم تجريبي)
$user = $_SESSION['user'] ?? ['name' => 'Ahmed Hassan', 'role' => 'it'];

// الحروف الأولى من الاسم: "Ahmed Hassan" -> "AH"
$initials = '';
foreach (explode(' ', trim($user['name'])) as $part) {
    $initials .= mb_strtoupper(mb_substr($part, 0, 1));
}
$initials = mb_substr($initials, 0, 2);

$roleLabel = $user['role'] === 'it' ? 'IT Support' : 'Employee';
?>
<header class="topbar">
  <div class="user-info">
    <div class="avatar"><?= htmlspecialchars($initials) ?></div>
    <div>
      <div class="user-name"><?= htmlspecialchars($user['name']) ?></div>
      <div class="user-role"><?= $roleLabel ?></div>
    </div>
  </div>
</header>