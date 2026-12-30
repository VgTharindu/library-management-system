// includes/sidebar.php
<?php
// $menu is defined by each portal page before including this file.
// Example: $menu = [['dashboard.php','speedometer2','Dashboard'], ...];
$roleBadge = ['admin'=>'Admin','librarian'=>'Librarian','student'=>'Student'][$u['role']];
?>
<aside class="sidebar" id="sidebar">
  <div class="sidebar-top">
    <button class="toggle-btn" id="sidebarToggle" title="Toggle menu">
      <i class="bi bi-list"></i>
    </button>
  </div>

  <!-- Profile box -->
  <div class="profile-box text-center">
    <img src="<?= BASE_URL ?>/assets/uploads/<?= htmlspecialchars($u['profile_image']) ?>"
         onerror="this.onerror=null;this.src='<?= BASE_URL ?>/assets/img/default.png'" class="profile-img" alt="profile">
    <div class="profile-name"><?= htmlspecialchars($u['full_name']) ?></div>
    <span class="role-badge"><?= $roleBadge ?></span>
  </div>

  <!-- Menu -->
  <ul class="menu">
    <?php foreach ($menu as $m): ?>
      <li>
        <a href="<?= $m[0] ?>" class="<?= basename($_SERVER['PHP_SELF'])==$m[0] ? 'active':'' ?>">
          <i class="bi bi-<?= $m[1] ?>"></i><span class="label"><?= $m[2] ?></span>
        </a>
      </li>
    <?php endforeach; ?>
    <li>
      <a href="<?= BASE_URL ?>/logout.php"><i class="bi bi-box-arrow-right"></i><span class="label">Logout</span></a>
    </li>
  </ul>
</aside>

<main class="content">
  <header class="topbar">
    <h5 class="m-0"><?= isset($pageTitle) ? $pageTitle : '' ?></h5>
    <button class="theme-btn" id="themeToggle" title="Switch theme">
      <i class="bi bi-moon-stars"></i>
    </button>
  </header>
  <div class="page-body">