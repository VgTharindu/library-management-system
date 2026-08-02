<?php
require_once '../includes/auth.php';
require_role('student');
refresh_overdue_fines($conn);
$pageTitle='My Dashboard';
$uid=$_SESSION['user_id'];

$borrowed=$conn->query("SELECT COUNT(*) c FROM borrowings WHERE user_id=$uid AND status='borrowed'")->fetch_assoc()['c'];
$overdue =$conn->query("SELECT COUNT(*) c FROM borrowings WHERE user_id=$uid AND status='borrowed' AND due_date<CURDATE()")->fetch_assoc()['c'];
$fines   =$conn->query("SELECT COALESCE(SUM(fine),0) s FROM borrowings WHERE user_id=$uid")->fetch_assoc()['s'];
$resv    =$conn->query("SELECT COUNT(*) c FROM reservations WHERE user_id=$uid AND status IN('pending','approved')")->fetch_assoc()['c'];

$menu = [
  ['dashboard.php','speedometer2','Dashboard'],
  ['catalog.php','search','Book Catalog'],
  ['reservations.php','bookmark-star','My Reservations'],
  ['borrowed.php','journal-bookmark','My Borrowed Books'],
  ['settings.php','gear','Settings'],
];
include '../includes/header.php'; include '../includes/sidebar.php';
?>
<div class="row g-4">
  <div class="col-md-3"><div class="stat-card"><div>Borrowed</div><div class="num"><?= $borrowed ?></div></div></div>
  <div class="col-md-3"><div class="stat-card" style="border-color:#dc3545"><div>Overdue</div><div class="num text-danger"><?= $overdue ?></div></div></div>
  <div class="col-md-3"><div class="stat-card"><div>Total Fines</div><div class="num"><?= $fines ?></div></div></div>
  <div class="col-md-3"><div class="stat-card"><div>Active Reservations</div><div class="num"><?= $resv ?></div></div></div>
</div>
<div class="mt-4 d-flex gap-2">
  <a href="catalog.php" class="btn btn-cyan"><i class="bi bi-search"></i> Search Books</a>
  <a href="borrowed.php" class="btn btn-outline-primary"><i class="bi bi-journal-bookmark"></i> My Loans</a>
  <a href="reservations.php" class="btn btn-outline-primary"><i class="bi bi-bookmark-star"></i> My Reservations</a>
</div>
<?php include '../includes/footer.php'; ?>