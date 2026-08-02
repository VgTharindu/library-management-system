<?php
require_once '../includes/auth.php';
require_role('librarian');
refresh_overdue_fines($conn);
$pageTitle = 'Returns'; $msg = '';

// #4 CSRF + #11 use DATEDIFF consistent with refresh_overdue_fines
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['return_id'])) {
    csrf_verify();
    $id = (int)$_POST['return_id'];
    $s  = $conn->query("SELECT fine_per_day FROM settings LIMIT 1");
    $rate = ($s && $s->num_rows) ? (float)$s->fetch_assoc()['fine_per_day'] : 0;
    $row = $conn->query("SELECT * FROM borrowings WHERE id=$id AND status='borrowed'")->fetch_assoc();
    if ($row) {
        // #11 consistent fine calculation using DATEDIFF (same as refresh_overdue_fines)
        $conn->query("UPDATE borrowings
            SET status='returned',
                return_date=CURDATE(),
                fine = GREATEST(0, DATEDIFF(CURDATE(), due_date)) * $rate
            WHERE id=$id");
        $conn->query("UPDATE books SET available_copies = available_copies + 1 WHERE id=" . (int)$row['book_id']);
        $fine = max(0, (strtotime(date('Y-m-d')) - strtotime($row['due_date'])) / 86400) * $rate;
        $msg  = 'Returned. Fine: ' . number_format(max(0,$fine), 2);
    }
}

$loans = $conn->query("SELECT b.*, bk.title, u.full_name, u.member_code
  FROM borrowings b JOIN books bk ON bk.id=b.book_id JOIN users u ON u.id=b.user_id
  WHERE b.status='borrowed' ORDER BY b.due_date");

$menu = [
  ['dashboard.php','speedometer2','Dashboard'],['books.php','book','Cataloging'],
  ['members.php','person-plus','Members'],['borrow.php','arrow-up-right-circle','Issue Book'],
  ['return.php','arrow-down-left-circle','Returns'],['reservations.php','bookmark-star','Reservations'],
  ['reports.php','file-earmark-bar-graph','Reports'],['settings.php','gear','Settings'],
];
include '../includes/header.php'; include '../includes/sidebar.php';
?>
<?php if($msg): ?><div class="alert alert-info"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<table class="table card-soft p-2">
  <thead><tr><th>Book</th><th>Member</th><th>Due</th><th>Overdue?</th><th>Est. Fine</th><th>Action</th></tr></thead>
  <tbody>
  <?php while($l=$loans->fetch_assoc()):
    $late = strtotime($l['due_date']) < strtotime(date('Y-m-d')); ?>
    <tr>
      <td><?= htmlspecialchars($l['title']) ?></td>
      <td><?= htmlspecialchars($l['full_name']) ?> (<?= htmlspecialchars($l['member_code']) ?>)</td>
      <td><?= htmlspecialchars($l['due_date']) ?></td>
      <td><?= $late ? '<span class="text-danger">Yes</span>' : 'No' ?></td>
      <td><?= number_format((float)$l['fine'], 2) ?></td>
      <td>
        <form method="post"><?= csrf_field() ?>
          <input type="hidden" name="return_id" value="<?= $l['id'] ?>">
          <button class="btn btn-sm btn-cyan">Accept Return</button>
        </form>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
<?php include '../includes/footer.php'; ?>
