// librarian/borrow.php
<?php
require_once '../includes/auth.php';
require_role('librarian');
$pageTitle = 'Issue Book'; $msg = '';

// #8 atomic stock decrement — no separate SELECT needed
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['issue'])) {
    csrf_verify();
    $book_id = (int)$_POST['book_id'];
    $user_id = (int)$_POST['user_id'];
    $s       = $conn->query("SELECT loan_days FROM settings LIMIT 1");
    $loan    = ($s && $s->num_rows) ? (int)$s->fetch_assoc()['loan_days'] : 14;
    $due     = trim($_POST['due_date']) ?: date('Y-m-d', strtotime("+$loan days"));

    // Atomic decrement: only succeeds if copies > 0
    $conn->query("UPDATE books SET available_copies = available_copies - 1 WHERE id=$book_id AND available_copies > 0");
    if ($conn->affected_rows === 1) {
        $stmt = $conn->prepare("INSERT INTO borrowings (book_id,user_id,issue_date,due_date) VALUES (?,?,CURDATE(),?)");
        $stmt->bind_param('iis', $book_id, $user_id, $due); $stmt->execute();
        $msg = 'Book issued. Due ' . htmlspecialchars($due);
    } else {
        $msg = 'Cannot issue: book not available (out of library).';
    }
}

$books = $conn->query("SELECT id,title,available_copies FROM books ORDER BY title");
$users = $conn->query("SELECT id,full_name,member_code FROM users WHERE role='student' AND status='active' ORDER BY full_name");
$loans = $conn->query("SELECT b.*, bk.title, u.full_name FROM borrowings b JOIN books bk ON bk.id=b.book_id JOIN users u ON u.id=b.user_id WHERE b.status='borrowed' ORDER BY b.issue_date DESC");

$menu = [
  ['dashboard.php','speedometer2','Dashboard'],['books.php','book','Cataloging'],
  ['members.php','person-plus','Members'],['borrow.php','arrow-up-right-circle','Issue Book'],
  ['return.php','arrow-down-left-circle','Returns'],['reservations.php','bookmark-star','Reservations'],
  ['reports.php','file-earmark-bar-graph','Reports'],['settings.php','gear','Settings'],
];
include '../includes/header.php'; include '../includes/sidebar.php';
?>
<?php if($msg): ?><div class="alert alert-info"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<div class="card-soft p-3 mb-3">
  <h6>Issue a Book</h6>
  <form method="post" class="row g-2">
    <?= csrf_field() ?>
    <div class="col-md-4">
      <select name="book_id" class="form-select" required>
        <option value="">Select book</option>
        <?php while($b=$books->fetch_assoc()): ?>
          <option value="<?= $b['id'] ?>" <?= $b['available_copies']<1?'disabled':'' ?>>
            <?= htmlspecialchars($b['title']) ?> (<?= (int)$b['available_copies'] ?> left)
          </option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-4">
      <select name="user_id" class="form-select" required>
        <option value="">Select member</option>
        <?php while($u2=$users->fetch_assoc()): ?>
          <option value="<?= $u2['id'] ?>"><?= htmlspecialchars($u2['full_name']) ?> (<?= htmlspecialchars($u2['member_code']) ?>)</option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-2"><input type="date" name="due_date" class="form-control" title="Due date (optional)"></div>
    <div class="col-md-2"><button name="issue" class="btn btn-cyan w-100">Issue</button></div>
  </form>
</div>
<h6>Currently Borrowed</h6>
<table class="table card-soft p-2">
  <thead><tr><th>Book</th><th>Member</th><th>Issued</th><th>Due</th></tr></thead>
  <tbody>
  <?php while($l=$loans->fetch_assoc()): ?>
    <tr><td><?= htmlspecialchars($l['title']) ?></td><td><?= htmlspecialchars($l['full_name']) ?></td><td><?= htmlspecialchars($l['issue_date']) ?></td><td><?= htmlspecialchars($l['due_date']) ?></td></tr>
  <?php endwhile; ?>
  </tbody>
</table>
<?php include '../includes/footer.php'; ?>
