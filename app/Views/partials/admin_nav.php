<?php
$counts          = $adminNav ?? hfvi_admin_nav_counts();
$navMessageCount = (int) ($counts['messageCount'] ?? 0);
$navUnreadCount  = (int) ($counts['unreadMessagesCount'] ?? 0);
$navCommentCount = (int) ($counts['commentCount'] ?? 0);
$navReportCount  = (int) ($counts['launcherReportCount'] ?? 0);

$navCommunityCount = $navCommentCount + $navReportCount;
$currentTab        = $activeAdminTab ?? 'launchers';

$navItems = [
    ['id' => 'launchers', 'label' => 'Launchers', 'href' => '/admin/launchers', 'icon' => 'fa-solid fa-rocket', 'count' => null, 'unread' => 0],
    ['id' => 'home', 'label' => 'Homepage CTA', 'href' => '/admin/home-settings', 'icon' => 'fa-solid fa-download', 'count' => null, 'unread' => 0],
    ['id' => 'messages', 'label' => 'Contact Messages', 'href' => '/admin/messages', 'icon' => 'fa-solid fa-envelope', 'count' => $navMessageCount, 'unread' => $navUnreadCount],
    ['id' => 'community', 'label' => 'Comments & Reports', 'href' => '/admin/launcher-comments', 'icon' => 'fa-solid fa-comments', 'count' => $navCommunityCount, 'unread' => 0],
    ['id' => 'ads', 'label' => 'Ads Settings', 'href' => '/admin/ads', 'icon' => 'fa-solid fa-rectangle-ad', 'count' => null, 'unread' => 0],
];

$activeItem = $navItems[0];
foreach ($navItems as $item) {
    if ($item['id'] === $currentTab) {
        $activeItem = $item;
        break;
    }
}
?>

<style>
  /* Fail-safe Critical Navigation Styles (Immune to browser/STB cache) */
  @media (min-width: 769px) {
    .admin-nav-mobile { display: none !important; }
    .admin-nav-desktop { display: flex !important; }
  }
  @media (max-width: 768px) {
    .admin-nav-desktop { display: none !important; }
    .admin-nav-mobile { display: block !important; }
  }
  .admin-nav-dropdown-menu { display: none !important; }
  .admin-nav-dropdown.is-open .admin-nav-dropdown-menu { display: flex !important; flex-direction: column !important; }
</style>

<!-- Admin Subnavigation: Desktop Tabs (>= 769px) -->
<div class="admin-nav-tabs admin-nav-desktop" role="tablist" aria-label="Admin Sections Desktop">
  <?php foreach ($navItems as $item): ?>
    <a href="<?= esc($item['href']) ?>" class="admin-tab <?= $currentTab === $item['id'] ? 'active' : '' ?>" role="tab" aria-selected="<?= $currentTab === $item['id'] ? 'true' : 'false' ?>">
      <i class="<?= esc($item['icon']) ?>"></i> <?= esc($item['label']) ?> <?= $item['count'] !== null ? '(' . (int) $item['count'] . ')' : '' ?>
      <?php if ($item['unread'] > 0): ?>
        <span class="admin-tab-badge-new">
          <?= (int) $item['unread'] ?> new
        </span>
      <?php endif; ?>
    </a>
  <?php endforeach; ?>
  <a href="/admin/logout" class="admin-tab admin-tab-logout" title="Sign out of administration session">
    <i class="fa-solid fa-right-from-bracket"></i> Logout
  </a>
</div>

<!-- Admin Subnavigation: Compact Mobile Dropdown (< 769px) -->
<div class="admin-nav-mobile" aria-label="Admin Sections Mobile">
  <div class="admin-nav-dropdown" id="adminNavDropdown">
    <button type="button" class="admin-nav-dropdown-trigger" id="adminNavTrigger" aria-expanded="false" aria-haspopup="listbox" aria-label="Current Section: <?= esc($activeItem['label']) ?>">
      <div class="admin-nav-trigger-left">
        <i class="<?= esc($activeItem['icon']) ?> admin-nav-trigger-icon"></i>
        <span class="admin-nav-trigger-label"><?= esc($activeItem['label']) ?></span>
        <?php if ($activeItem['count'] !== null): ?>
          <span class="admin-nav-badge"><?= (int) $activeItem['count'] ?></span>
        <?php endif; ?>
        <?php if ($activeItem['unread'] > 0): ?>
          <span class="admin-tab-badge-new"><?= (int) $activeItem['unread'] ?> new</span>
        <?php endif; ?>
      </div>
      <div class="admin-nav-trigger-right">
        <i class="fa-solid fa-chevron-down admin-nav-chevron"></i>
      </div>
    </button>

    <div class="admin-nav-dropdown-menu" id="adminNavMenu" role="listbox">
      <?php foreach ($navItems as $item): ?>
        <a href="<?= esc($item['href']) ?>" class="admin-nav-dropdown-item <?= $currentTab === $item['id'] ? 'active' : '' ?>" role="option" aria-selected="<?= $currentTab === $item['id'] ? 'true' : 'false' ?>">
          <div class="admin-nav-item-content">
            <i class="<?= esc($item['icon']) ?> admin-nav-item-icon"></i>
            <span class="admin-nav-item-title"><?= esc($item['label']) ?></span>
          </div>
          <div class="admin-nav-item-badges">
            <?php if ($item['count'] !== null): ?>
              <span class="admin-nav-badge"><?= (int) $item['count'] ?></span>
            <?php endif; ?>
            <?php if ($item['unread'] > 0): ?>
              <span class="admin-tab-badge-new"><?= (int) $item['unread'] ?> new</span>
            <?php endif; ?>
            <?php if ($currentTab === $item['id']): ?>
              <i class="fa-solid fa-check admin-nav-item-check" aria-hidden="true"></i>
            <?php endif; ?>
          </div>
        </a>
      <?php endforeach; ?>
      <div style="border-top: 1px solid var(--line); margin: 6px 0;"></div>
      <a href="/admin/logout" class="admin-nav-dropdown-item" style="color: var(--danger);">
        <div class="admin-nav-item-content">
          <i class="fa-solid fa-right-from-bracket admin-nav-item-icon" style="color: var(--danger);"></i>
          <span class="admin-nav-item-title">Sign Out</span>
        </div>
      </a>
    </div>
  </div>
</div>

<script>
  (() => {
    const trigger = document.getElementById('adminNavTrigger');
    const dropdown = document.getElementById('adminNavDropdown');
    const menu = document.getElementById('adminNavMenu');
    if (trigger && dropdown && menu) {
      function toggleMenu(open) {
        const isOpen = open !== undefined ? open : !dropdown.classList.contains('is-open');
        dropdown.classList.toggle('is-open', isOpen);
        trigger.setAttribute('aria-expanded', String(isOpen));
      }

      trigger.addEventListener('click', (e) => {
        e.stopPropagation();
        toggleMenu();
      });

      document.addEventListener('click', (e) => {
        if (!dropdown.contains(e.target)) {
          toggleMenu(false);
        }
      });

      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && dropdown.classList.contains('is-open')) {
          toggleMenu(false);
          trigger.focus();
        }
      });
    }
  })();
</script>
