<?php
require_once '../includes/auth.php';
require_role('librarian');
refresh_overdue_fines($conn);
$pageTitle = 'Reports';

$type  = $_GET['type']  ?? 'overdue';
$range = $_GET['range'] ?? 'all';
$start = $_GET['start'] ?? '';
$end   = $_GET['end']   ?? '';

$cond = '1';
if ($range==='daily')   $cond = "issue_date = CURDATE()";
if ($range==='monthly') $cond = "MONTH(issue_date)=MONTH(CURDATE()) AND YEAR(issue_date)=YEAR(CURDATE())";
if ($range==='custom' && $start && $end)
    $cond = "issue_date BETWEEN '" . $conn->real_escape_string($start) . "' AND '" . $conn->real_escape_string($end) . "'";

// #12 fix: correct librarian menu
$menu = [
  ['dashboard.php','speedometer2','Dashboard'],['books.php','book','Cataloging'],
  ['members.php','person-plus','Members'],['borrow.php','arrow-up-right-circle','Issue Book'],
  ['return.php','arrow-down-left-circle','Returns'],['reservations.php','bookmark-star','Reservations'],
  ['reports.php','file-earmark-bar-graph','Reports'],['settings.php','gear','Settings'],
];
include '../includes/header.php'; include '../includes/sidebar.php';
?>
<form class="row g-2 mb-3 no-print">
  <div class="col-md-3">
    <select name="type" class="form-select">
      <option value="overdue" <?= $type=='overdue'?'selected':'' ?>>Overdue list</option>
      <option value="loans"   <?= $type=='loans'?'selected':'' ?>>All loans</option>
      <option value="active"  <?= $type=='active'?'selected':'' ?>>Active users</option>
    </select>
  </div>
  <div class="col-md-2">
    <select name="range" class="form-select">
      <option value="all"     <?= $range=='all'?'selected':'' ?>>All time</option>
      <option value="daily"   <?= $range=='daily'?'selected':'' ?>>Daily</option>
      <option value="monthly" <?= $range=='monthly'?'selected':'' ?>>Monthly</option>
      <option value="custom"  <?= $range=='custom'?'selected':'' ?>>Custom</option>
    </select>
  </div>
  <div class="col-md-2"><input type="date" name="start" value="<?= htmlspecialchars($start) ?>" class="form-control"></div>
  <div class="col-md-2"><input type="date" name="end"   value="<?= htmlspecialchars($end) ?>"   class="form-control"></div>
  <div class="col-md-3">
    <button class="btn btn-cyan">Filter</button>
    <button type="button" onclick="window.print()" class="btn btn-outline-primary"><i class="bi bi-printer"></i> Print / PDF</button>
  </div>
</form>

<h5 id="reportTitle">Report: <?= htmlspecialchars(ucfirst($type)) ?> (<?= htmlspecialchars($range) ?>)</h5>

<?php
// #2 #15 all output htmlspecialchars'd
if ($type==='active') {
    $q = $conn->query("SELECT u.full_name,u.member_code,u.role,COUNT(b.id) loans
                       FROM users u LEFT JOIN borrowings b ON b.user_id=u.id
                       WHERE u.status='active' GROUP BY u.id ORDER BY loans DESC");
    echo '<table class="table card-soft p-2"><thead><tr><th>Member</th><th>Code</th><th>Role</th><th>Total Loans</th></tr></thead><tbody>';
    while ($r = $q->fetch_assoc()) {
        echo '<tr>'
           . '<td>' . htmlspecialchars($r['full_name'])   . '</td>'
           . '<td>' . htmlspecialchars($r['member_code']) . '</td>'
           . '<td>' . htmlspecialchars($r['role'])        . '</td>'
           . '<td>' . (int)$r['loans']                   . '</td>'
           . '</tr>';
    }
    echo '</tbody></table>';
} else {
    $statusCond = $type==='overdue' ? "AND b.status='borrowed' AND b.due_date<CURDATE()" : '';
    $q = $conn->query("SELECT b.*, bk.title, u.full_name, u.member_code
                       FROM borrowings b
                       JOIN books bk ON bk.id=b.book_id
                       JOIN users u  ON u.id=b.user_id
                       WHERE $cond $statusCond ORDER BY b.due_date");
    echo '<table class="table card-soft p-2"><thead><tr><th>Book</th><th>Member</th><th>Code</th><th>Issued</th><th>Due</th><th>Returned</th><th>Status</th><th>Fine</th></tr></thead><tbody>';
    while ($r = $q->fetch_assoc()) {
        echo '<tr>'
           . '<td>' . htmlspecialchars($r['title'])       . '</td>'
           . '<td>' . htmlspecialchars($r['full_name'])   . '</td>'
           . '<td>' . htmlspecialchars($r['member_code']) . '</td>'
           . '<td>' . htmlspecialchars($r['issue_date'])  . '</td>'
           . '<td>' . htmlspecialchars($r['due_date'])    . '</td>'
           . '<td>' . ($r['return_date'] ? htmlspecialchars($r['return_date']) : '-') . '</td>'
           . '<td>' . htmlspecialchars($r['status'])      . '</td>'
           . '<td>' . number_format((float)$r['fine'], 2) . '</td>'
           . '</tr>';
    }
    echo '</tbody></table>';
}
include '../includes/footer.php';
?>
