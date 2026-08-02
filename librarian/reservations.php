<?php
require_once '../includes/auth.php';
require_role('librarian');
$pageTitle = 'Reservations'; $msg = '';

// #4 All mutations via POST + CSRF
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_verify();

    if (isset($_POST['approve'])) {
        $conn->query("UPDATE reservations SET status='approved' WHERE id=" . (int)$_POST['approve']);
        $msg = 'Reservation approved.';
    }
    if (isset($_POST['cancel'])) {
        $conn->query("UPDATE reservations SET status='cancelled' WHERE id=" . (int)$_POST['cancel']);
        $msg = 'Reservation cancelled.';
    }
    if (isset($_POST['fulfill'])) {
        $id = (int)$_POST['fulfill'];
        $r  = $conn->query("SELECT * FROM reservations WHERE id=$id")->fetch_assoc();
        if ($r) {
            // #8 atomic decrement
            $conn->query("UPDATE books SET available_copies=available_copies-1 WHERE id=" . (int)$r['book_id'] . " AND available_copies>0");
            if ($conn->affected_rows === 1) {
                $s    = $conn->query("SELECT loan_days FROM settings LIMIT 1");
                $loan = ($s && $s->num_rows) ? (int)$s->fetch_assoc()['loan_days'] : 14;
                $due  = date('Y-m-d', strtotime("+$loan days"));
                $stmt = $conn->prepare("INSERT INTO borrowings (book_id,user_id,issue_date,due_date) VALUES (?,?,CURDATE(),?)");
                $stmt->bind_param('iis', $r['book_id'], $r['user_id'], $due); $stmt->execute();
                $conn->query("UPDATE reservations SET status='fulfilled' WHERE id=$id");
                $msg = 'Reservation fulfilled and book issued.';
            } else {
                $msg = 'Cannot fulfill: book not available.';
            }
        }
    }
}

$res = $conn->query("SELECT r.*, bk.title, u.full_name, u.member_code
  FROM reservations r JOIN books bk ON bk.id=r.book_id JOIN users u ON u.id=r.user_id
  ORDER BY FIELD(r.status,'pending','approved','fulfilled','cancelled'), r.request_date DESC");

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
  <thead><tr><th>Book</th><th>Member</th><th>Requested</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php while($r=$res->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($r['title']) ?></td>
      <td><?= htmlspecialchars($r['full_name']) ?> (<?= htmlspecialchars($r['member_code']) ?>)</td>
      <td><?= htmlspecialchars($r['request_date']) ?></td>
      <td><span class="badge bg-secondary"><?= htmlspecialchars($r['status']) ?></span></td>
      <td>
        <?php if($r['status']==='pending'): ?>
          <form method="post" class="d-inline"><?= csrf_field() ?>
            <input type="hidden" name="approve" value="<?= $r['id'] ?>">
            <button class="btn btn-sm btn-success">Approve</button>
          </form>
          <form method="post" class="d-inline"><?= csrf_field() ?>
            <input type="hidden" name="cancel" value="<?= $r['id'] ?>">
            <button class="btn btn-sm btn-danger">Decline</button>
          </form>
        <?php elseif($r['status']==='approved'): ?>
          <form method="post" class="d-inline"><?= csrf_field() ?>
            <input type="hidden" name="fulfill" value="<?= $r['id'] ?>">
            <button class="btn btn-sm btn-cyan">Fulfill (Issue)</button>
          </form>
          <form method="post" class="d-inline"><?= csrf_field() ?>
            <input type="hidden" name="cancel" value="<?= $r['id'] ?>">
            <button class="btn btn-sm btn-outline-danger">Cancel</button>
          </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
<?php include '../includes/footer.php'; ?>
