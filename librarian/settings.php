<?php
require_once '../includes/auth.php';
require_role('librarian');
$pageTitle = 'Settings';
include '../includes/profile_settings.php';
// #12 fix: correct librarian menu (was using admin menu)
$menu = [
  ['dashboard.php','speedometer2','Dashboard'],['books.php','book','Cataloging'],
  ['members.php','person-plus','Members'],['borrow.php','arrow-up-right-circle','Issue Book'],
  ['return.php','arrow-down-left-circle','Returns'],['reservations.php','bookmark-star','Reservations'],
  ['reports.php','file-earmark-bar-graph','Reports'],['settings.php','gear','Settings'],
];
include '../includes/header.php'; include '../includes/sidebar.php';
?>
<?php if($msg): ?><div class="alert alert-info"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<div class="row g-4">
  <div class="col-md-4">
    <div class="card-soft p-3 text-center">
      <img src="<?= BASE_URL ?>/assets/uploads/<?= htmlspecialchars($u['profile_image']) ?>" onerror="this.onerror=null;this.src='<?= BASE_URL ?>/assets/img/default.png'" class="profile-img mb-3">
      <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="file" name="img" class="form-control mb-2" accept="image/jpeg,image/png,image/gif,image/webp" required>
        <button name="save_img" class="btn btn-cyan w-100">Update Photo</button>
      </form>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card-soft p-3"><h6>Edit Information</h6>
      <form method="post">
        <?= csrf_field() ?>
        <input name="full_name" class="form-control mb-2" value="<?= htmlspecialchars($u['full_name']) ?>">
        <input name="email" class="form-control mb-2" value="<?= htmlspecialchars($u['email']) ?>">
        <button name="save_info" class="btn btn-cyan w-100">Save</button>
      </form>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card-soft p-3"><h6>Reset Password</h6>
      <form method="post">
        <?= csrf_field() ?>
        <input type="password" name="current" class="form-control mb-2" placeholder="Current password" required>
        <input type="password" name="new" class="form-control mb-2" placeholder="New password (min 8)" required minlength="8">
        <button name="save_pass" class="btn btn-cyan w-100">Reset</button>
      </form>
    </div>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
