// librarian/dashboard.php
<?php
require_once '../includes/auth.php';
require_role('librarian');
refresh_overdue_fines($conn);
$pageTitle='Librarian Dashboard';

$books    = $conn->query("SELECT COUNT(*) c FROM books")->fetch_assoc()['c'];
$members  = $conn->query("SELECT COUNT(*) c FROM users WHERE role='student'")->fetch_assoc()['c'];
$borrowed = $conn->query("SELECT COUNT(*) c FROM borrowings WHERE status='borrowed'")->fetch_assoc()['c'];
$overdue  = $conn->query("SELECT COUNT(*) c FROM borrowings WHERE status='borrowed' AND due_date<CURDATE()")->fetch_assoc()['c'];
$pending  = $conn->query("SELECT COUNT(*) c FROM reservations WHERE status='pending'")->fetch_assoc()['c'];
$issToday = $conn->query("SELECT COUNT(*) c FROM borrowings WHERE issue_date=CURDATE()")->fetch_assoc()['c'];

$menu = [
  ['dashboard.php','speedometer2','Dashboard'],
  ['books.php','book','Cataloging'],
  ['members.php','person-plus','Members'],
  ['borrow.php','arrow-up-right-circle','Issue Book'],
  ['return.php','arrow-down-left-circle','Returns'],
  ['reservations.php','bookmark-star','Reservations'],
  ['reports.php','file-earmark-bar-graph','Reports'],
  ['settings.php','gear','Settings'],
];
include '../includes/header.php'; include '../includes/sidebar.php';
?>
<div class="row g-4">
  <div class="col-md-3"><div class="stat-card"><div>Books</div><div class="num"><?= $books ?></div></div></div>
  <div class="col-md-3"><div class="stat-card"><div>Members</div><div class="num"><?= $members ?></div></div></div>
  <div class="col-md-3"><div class="stat-card"><div>Borrowed Now</div><div class="num"><?= $borrowed ?></div></div></div>
  <div class="col-md-3"><div class="stat-card" style="border-color:#dc3545"><div>Overdue</div><div class="num text-danger"><?= $overdue ?></div></div></div>
  <div class="col-md-3"><div class="stat-card"><div>Pending Reservations</div><div class="num"><?= $pending ?></div></div></div>
  <div class="col-md-3"><div class="stat-card"><div>Issued Today</div><div class="num"><?= $issToday ?></div></div></div>
</div>
<?php include '../includes/footer.php'; ?>