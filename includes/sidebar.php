<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/icons.php';
$u = currentUser();
$initials = implode('', array_map(fn($w) => strtoupper($w[0]), array_slice(explode(' ', $u['name'] ?? 'User'), 0, 2)));
$nav = [
  ['label' => 'Overview', 'type' => 'section'],
  ['href' => page_url('dashboard.php'), 'icon' => 'dashboard', 'label' => 'Dashboard'],
  ['label' => 'Academics', 'type' => 'section'],
  ['href' => page_url('modules/academics.php'),   'icon' => 'briefcase',  'label' => 'Academics & Courses'],
  ['href' => page_url('modules/admissions.php'),  'icon' => 'target',     'label' => 'Admissions'],
  ['label' => 'Administration', 'type' => 'section'],
  ['href' => page_url('modules/faculty.php'),     'icon' => 'users',      'label' => 'Faculty & Staff'],
  ['href' => page_url('modules/fees.php'),        'icon' => 'dollar',     'label' => 'Fees & Finance'],
  ['href' => page_url('modules/library.php'),     'icon' => 'package',    'label' => 'Library & Assets', 'badge' => '3'],
  ['label' => 'Analytics', 'type' => 'section'],
  ['href' => page_url('modules/reports.php'),     'icon' => 'bar-chart',  'label' => 'Reports'],
  ['label' => 'System', 'type' => 'section'],
  ['href' => page_url('modules/settings.php'),    'icon' => 'settings',   'label' => 'Settings'],
  ['href' => page_url('logout.php'),              'icon' => 'logout',     'label' => 'Sign Out'],
];
?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <div class="logo-mark"><?= icon('book-open', 16) ?></div>
    <div class="logo-name">Edu<span>Core</span></div>
  </div>

  <nav class="sidebar-nav">
    <?php foreach ($nav as $item): ?>
      <?php if (isset($item['type']) && $item['type'] === 'section'): ?>
        <div class="nav-section"><?= htmlspecialchars($item['label']) ?></div>
      <?php else: ?>
        <a href="<?= htmlspecialchars($item['href']) ?>" class="nav-link">
          <?= icon($item['icon'], 16) ?>
          <span><?= htmlspecialchars($item['label']) ?></span>
          <?php if (!empty($item['badge'])): ?>
            <span class="nav-badge"><?= htmlspecialchars($item['badge']) ?></span>
          <?php endif; ?>
        </a>
      <?php endif; ?>
    <?php endforeach; ?>
  </nav>

  <div class="sidebar-footer">
    <div class="user-pill">
      <div class="avatar av-sm"><?= htmlspecialchars($initials) ?></div>
      <div class="user-info">
        <div class="user-name"><?= htmlspecialchars($u['name'] ?? 'User') ?></div>
        <div class="user-role"><?= htmlspecialchars($u['role'] ?? 'Member') ?></div>
      </div>
      <?= icon('more-h', 14) ?>
    </div>
  </div>
</aside>
