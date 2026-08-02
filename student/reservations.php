<?php
require_once '../includes/auth.php';
require_role('student');
$pageTitle = 'My Reservations';
$uid = (int)$_SESSION['user_id'];

// #4 cancel via POST + CSRF
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['cancel'])) {
    csrf_verify();
    $id = (int)$_POST['cancel'];
    $conn->query("UPDATE reservations SET status='cancelled' WHERE id=$id AND user_id=$uid AND status='pending'");
    header('Location: reservations.php'); exit;
}

$res = $conn->query("SELECT r.*, bk.title FROM reservations r JOIN books bk ON bk.id=r.book_id
                     WHERE r.user_id=$uid ORDER BY r.request_date DESC");

$menu = [
  ['dashboard.php','speedometer2','Dashboard'],['catalog.php','search','Book Catalog'],
  ['reservations.php','bookmark-star','My Reservations'],['borrowed.php','journal-bookmark','My Borrowed Books'],
  ['settings.php','gear','Settings'],
];
include '../includes/header.php'; include '../includes/sidebar.php';
?>
<table class="table card-soft p-2">
  <thead><tr><th>Book</th><th>Requested</th><th>Status</th><th></th></tr></thead>
  <tbody>
  <?php while($r=$res->fetch_assoc()):
    $color = ['pending'=>'secondary','approved'=>'primary','fulfilled'=>'success','cancelled'=>'danger'][$r['status']] ?? 'secondary'; ?>
    <tr>
      <td><?= htmlspecialchars($r['title']) ?></td>
      <td><?= htmlspecialchars($r['request_date']) ?></td>
      <td><span class="badge bg-<?= $color ?>"><?= htmlspecialchars($r['status']) ?></span></td>
      <td><?php if($r['status']==='pending'): ?>
        <form method="post"><?= csrf_field() ?>
          <input type="hidden" name="cancel" value="<?= $r['id'] ?>">
          <button class="btn btn-sm btn-outline-danger">Cancel</button>
        </form>
      <?php endif; ?></td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
<?php include '../includes/footer.php'; ?>
