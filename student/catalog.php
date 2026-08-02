<?php
require_once '../includes/auth.php';
require_role('student');
$pageTitle = 'Book Catalog'; $msg = '';
$uid = (int)$_SESSION['user_id'];

// #10 reserve via POST (PRG pattern prevents browser-back re-submit) + #4 CSRF
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['reserve'])) {
    csrf_verify();
    $bid = (int)$_POST['reserve'];
    $dup = $conn->query("SELECT id FROM reservations WHERE book_id=$bid AND user_id=$uid AND status IN('pending','approved')")->num_rows;
    if ($dup == 0) {
        $stmt = $conn->prepare("INSERT INTO reservations (book_id,user_id) VALUES (?,?)");
        $stmt->bind_param('ii', $bid, $uid); $stmt->execute();
        header('Location: catalog.php?reserved=1');
        exit;
    } else {
        header('Location: catalog.php?dup=1');
        exit;
    }
}
if (isset($_GET['reserved'])) $msg = 'Reservation requested. Wait for librarian approval.';
if (isset($_GET['dup']))      $msg = 'You already have an active reservation for this book.';

// search + filters
$q     = trim($_GET['q'] ?? '');
$cat   = (int)($_GET['cat'] ?? 0);
$avail = $_GET['avail'] ?? '';
$where = []; $params = []; $types = '';
if ($q !== '') { $where[] = "(b.title LIKE ? OR b.author LIKE ? OR b.isbn LIKE ?)"; $like = "%$q%"; array_push($params,$like,$like,$like); $types .= 'sss'; }
if ($cat)       { $where[] = "b.category_id=?"; $params[] = $cat; $types .= 'i'; }
if ($avail==='yes') $where[] = "b.available_copies>0";
if ($avail==='no')  $where[] = "b.available_copies=0";
$sql = "SELECT b.*, c.name cat FROM books b LEFT JOIN categories c ON c.id=b.category_id";
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= ' ORDER BY b.title';
$stmt = $conn->prepare($sql);
if ($types) $stmt->bind_param($types, ...$params);
$stmt->execute(); $books = $stmt->get_result();
$cats = $conn->query("SELECT * FROM categories ORDER BY name");

$menu = [
  ['dashboard.php','speedometer2','Dashboard'],['catalog.php','search','Book Catalog'],
  ['reservations.php','bookmark-star','My Reservations'],['borrowed.php','journal-bookmark','My Borrowed Books'],
  ['settings.php','gear','Settings'],
];
include '../includes/header.php'; include '../includes/sidebar.php';
?>
<?php if($msg): ?><div class="alert alert-info"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<form class="row g-2 mb-4" method="get">
  <div class="col-md-4"><input name="q" value="<?= htmlspecialchars($q) ?>" class="form-control" placeholder="Search title / author / ISBN"></div>
  <div class="col-md-3">
    <select name="cat" class="form-select">
      <option value="0">All categories</option>
      <?php while($c=$cats->fetch_assoc()): ?>
        <option value="<?= $c['id'] ?>" <?= $cat==$c['id']?'selected':'' ?>><?= htmlspecialchars($c['name']) ?></option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="col-md-3">
    <select name="avail" class="form-select">
      <option value="">Any availability</option>
      <option value="yes" <?= $avail=='yes'?'selected':'' ?>>Available</option>
      <option value="no"  <?= $avail=='no'?'selected':'' ?>>Not available</option>
    </select>
  </div>
  <div class="col-md-2"><button class="btn btn-cyan w-100">Search</button></div>
</form>

<div class="row g-3">
  <?php while($b=$books->fetch_assoc()): ?>
    <div class="col-md-3">
      <div class="card-soft h-100">
        <img src="<?= BASE_URL ?>/assets/uploads/<?= htmlspecialchars($b['photo']) ?>" onerror="this.onerror=null;this.src='<?= BASE_URL ?>/assets/img/book.png'" class="book-cover w-100">
        <div class="p-3">
          <h6 class="mb-1"><?= htmlspecialchars($b['title']) ?></h6>
          <small class="d-block">by <?= htmlspecialchars($b['author']) ?></small>
          <small class="d-block">Category: <?= htmlspecialchars($b['cat']) ?></small>
          <small class="d-block">ISBN: <?= htmlspecialchars($b['isbn']) ?> | Pages: <?= (int)$b['page_count'] ?></small>
          <div class="my-2">
            <?= $b['available_copies']>0
              ? '<span class="badge bg-success">Available (' . (int)$b['available_copies'] . ')</span>'
              : '<span class="badge bg-danger">Out of library</span>' ?>
          </div>
          <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="reserve" value="<?= $b['id'] ?>">
            <button class="btn btn-sm btn-cyan w-100"><i class="bi bi-bookmark-plus"></i> Reserve</button>
          </form>
        </div>
      </div>
    </div>
  <?php endwhile; ?>
</div>
<?php include '../includes/footer.php'; ?>
