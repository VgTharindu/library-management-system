// admin/dashboard.php
<?php
require_once '../includes/auth.php';
require_role('admin');
refresh_overdue_fines($conn);
$pageTitle = 'Admin Dashboard';

$users   = $conn->query("SELECT COUNT(*) c FROM users")->fetch_assoc()['c'];
$libs    = $conn->query("SELECT COUNT(*) c FROM users WHERE role='librarian'")->fetch_assoc()['c'];
$students= $conn->query("SELECT COUNT(*) c FROM users WHERE role='student'")->fetch_assoc()['c'];
$books   = $conn->query("SELECT COUNT(*) c FROM books")->fetch_assoc()['c'];
$borrowed= $conn->query("SELECT COUNT(*) c FROM borrowings WHERE status='borrowed'")->fetch_assoc()['c'];
$overdue = $conn->query("SELECT COUNT(*) c FROM borrowings WHERE status='borrowed' AND due_date<CURDATE()")->fetch_assoc()['c'];
$todayIssue = $conn->query("SELECT COUNT(*) c FROM borrowings WHERE issue_date=CURDATE()")->fetch_assoc()['c'];
$todayRet   = $conn->query("SELECT COUNT(*) c FROM borrowings WHERE return_date=CURDATE()")->fetch_assoc()['c'];

$menu = [
  ['dashboard.php','speedometer2','Dashboard'],
  ['users.php','people','User Management'],
  ['books.php','book','Books & Categories'],
  ['reports.php','file-earmark-bar-graph','Reports'],
  ['settings.php','gear','Settings'],
];
include '../includes/header.php';
include '../includes/sidebar.php';
?>
<div class="row g-4">
  <div class="col-md-3"><div class="stat-card"><div>Total Users</div><div class="num"><?= $users ?></div></div></div>
  <div class="col-md-3"><div class="stat-card"><div>Librarians</div><div class="num"><?= $libs ?></div></div></div>
  <div class="col-md-3"><div class="stat-card"><div>Students</div><div class="num"><?= $students ?></div></div></div>
  <div class="col-md-3"><div class="stat-card"><div>Total Books</div><div class="num"><?= $books ?></div></div></div>
</div>

<h5 class="mt-4">Today's Analytical Summary</h5>
<div class="row g-4">
  <div class="col-md-3"><div class="stat-card"><div>Currently Borrowed</div><div class="num"><?= $borrowed ?></div></div></div>
  <div class="col-md-3"><div class="stat-card" style="border-color:#dc3545"><div>Overdue</div><div class="num text-danger"><?= $overdue ?></div></div></div>
  <div class="col-md-3"><div class="stat-card"><div>Issued Today</div><div class="num"><?= $todayIssue ?></div></div></div>
  <div class="col-md-3"><div class="stat-card"><div>Returned Today</div><div class="num"><?= $todayRet ?></div></div></div>
</div>
<?php include '../includes/footer.php'; ?>