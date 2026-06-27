<?php
require_once __DIR__ . '/../includes/icons.php';
$title = defined('PAGE_TITLE') ? PAGE_TITLE : 'EduCore';
$crumb = defined('PAGE_BREADCRUMB') ? PAGE_BREADCRUMB : null;
?>
<header class="topbar">
  <button class="menu-toggle" id="menuToggle" aria-label="Open menu"><?= icon('menu', 18) ?></button>

  <div class="topbar-title">
    <?= htmlspecialchars($title) ?>
    <?php if ($crumb): ?><span class="topbar-breadcrumb">/ <?= htmlspecialchars($crumb) ?></span><?php endif; ?>
  </div>

  <!-- Desktop: inline search -->
  <div class="topbar-search">
    <?= icon('search', 14) ?>
    <input type="text" placeholder="Search…" aria-label="Search">
  </div>

  <!-- Desktop: action buttons -->
  <div class="topbar-actions flex gap-6">
    <button class="topbar-btn" title="Notifications" onclick="showToast('No new notifications','info')">
      <?= icon('bell', 16) ?>
      <span class="notif-dot"></span>
    </button>
    <button class="topbar-btn" title="Help" onclick="showToast('Documentation coming soon','info')"><?= icon('info', 16) ?></button>
  </div>

  <!-- Mobile only: 3-dot more button -->
  <button class="mob-more-btn" id="mobileMoreBtn" aria-label="More options" aria-expanded="false" aria-controls="mobileMorePanel">
    <?= icon('more-h', 18) ?>
  </button>
</header>

<!-- Mobile more panel — slides down from topbar, mobile only -->
<div class="mob-more-panel" id="mobileMorePanel" role="region" aria-label="Search and notifications">
  <div class="mob-more-search-wrap">
    <div class="mob-more-search-inner">
      <?= icon('search', 15) ?>
      <input id="mobilePanelSearch" type="text" placeholder="Search anything…" aria-label="Search">
    </div>
  </div>
  <div class="mob-more-btns">
    <button class="topbar-btn mob-panel-btn" title="Notifications" onclick="showToast('No new notifications','info');closeMobilePanel()">
      <?= icon('bell', 18) ?>
      <span class="notif-dot"></span>
      <span class="mob-panel-label">Notifications</span>
    </button>
    <button class="topbar-btn mob-panel-btn" title="Help" onclick="showToast('Documentation coming soon','info');closeMobilePanel()"><?= icon('info', 18) ?><span class="mob-panel-label">Help</span></button>
  </div>
</div>
