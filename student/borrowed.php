<?php
require_once '../includes/auth.php';
require_role('student');
refresh_overdue_fines($conn);
$pageTitle='My Borrowed Books';
$uid=$_SESSION['user_id'];

$loans=$conn->query("SELECT b.*, bk.title FROM borrowings b JOIN books bk ON bk.id=b.book_id
                     WHERE b.user_id=$uid ORDER BY b.status, b.due_date");

$menu = [
  ['dashboard.php','speedometer2','Dashboard'],['catalog.php','search','Book Catalog'],
  ['reservations.php','bookmark-star','My Reservations'],['borrowed.php','journal-bookmark','My Borrowed Books'],
  ['settings.php','gear','Settings'],
];
include '../includes/header.php'; include '../includes/sidebar.php';
?>
<table class="table card-soft p-2">
  <thead><tr><th>Book</th><th>Issued</th><th>Due</th><th>Returned</th><th>Status</th><th>Fine</th></tr></thead>
  <tbody>
  <?php while($l=$loans->fetch_assoc()):
    $overdue = $l['status']==='borrowed' && strtotime($l['due_date'])<strtotime(date('Y-m-d')); ?>
    <tr class="<?= $overdue?'table-danger':'' ?>">
      <td><?= htmlspecialchars($l['title']) ?></td>
      <td><?= $l['issue_date'] ?></td>
      <td><?= $l['due_date'] ?> <?= $overdue?'<span class="badge bg-danger">Overdue</span>':'' ?></td>
      <td><?= $l['return_date'] ?: '-' ?></td>
      <td><span class="badge bg-<?= $l['status']==='returned'?'success':'primary' ?>"><?= $l['status'] ?></span></td>
      <td><?= $l['fine'] ?></td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
<?php include '../includes/footer.php'; ?>