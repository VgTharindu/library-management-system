// librarian/books.php
<?php
require_once '../includes/auth.php';
require_role('librarian');
$pageTitle = 'Books & Categories';
$msg = '';

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add_cat'])) {
    csrf_verify();
    $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->bind_param('s', $_POST['cat_name']); $stmt->execute(); $msg = 'Category added.';
}
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['del_cat'])) {
    csrf_verify();
    $conn->query("DELETE FROM categories WHERE id=" . (int)$_POST['del_cat']); $msg = 'Category deleted.';
}
// add book
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add_book'])) {
    csrf_verify();
    $photo = 'book.png';
    if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $allowed_ext = ['jpg','jpeg','png','gif','webp'];
        $file_ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

        if (!in_array($file_ext, $allowed_ext, true)) {
            $msg = 'Invalid file type. Only JPG, PNG, GIF and WebP allowed.';
        } elseif ($_FILES['photo']['size'] > 2 * 1024 * 1024) {
            $msg = 'Image must be under 2 MB.';
        } else {
            // Verify it's really an image (safer than mime_content_type, no fileinfo dependency)
            $imgInfo = @getimagesize($_FILES['photo']['tmp_name']);
            if ($imgInfo === false) {
                $msg = 'Uploaded file is not a valid image.';
            } else {
                $newName  = time() . '_' . bin2hex(random_bytes(6)) . '.' . $file_ext;
                $destDir  = __DIR__ . '/../assets/uploads/';
                if (!is_dir($destDir)) { mkdir($destDir, 0775, true); }
                $destPath = $destDir . $newName;

                if (move_uploaded_file($_FILES['photo']['tmp_name'], $destPath)) {
                   $photo = $newName;
                } else {
                    $msg = 'Failed to save uploaded image. Check folder permissions on assets/uploads.';
                }
            }
        }
    }
    if ($msg === '') {
        $stmt = $conn->prepare("INSERT INTO books (title,author,isbn,category_id,photo,page_count,total_copies,available_copies) VALUES (?,?,?,?,?,?,?,?)");
        $cat = (int)$_POST['category_id']; $pc = (int)$_POST['page_count']; $cnt = (int)$_POST['count'];
        $stmt->bind_param('sssisiii', $_POST['title'], $_POST['author'], $_POST['isbn'], $cat, $photo, $pc, $cnt, $cnt);
        $stmt->execute(); $msg = 'Book added.';
    }
}
// #7 delete guard
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['del_book'])) {
    csrf_verify();
    $bid    = (int)$_POST['del_book'];
    $active = $conn->query("SELECT COUNT(*) c FROM borrowings WHERE book_id=$bid AND status='borrowed'")->fetch_assoc()['c'];
    if ($active > 0) {
        $msg = 'Cannot delete: this book has ' . $active . ' active loan(s). Return them first.';
    } else {
        $conn->query("DELETE FROM books WHERE id=$bid"); $msg = 'Book deleted.';
    }
}

$cats   = $conn->query("SELECT * FROM categories ORDER BY name");
$filter = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$where  = $filter ? "WHERE b.category_id=$filter" : '';
$books  = $conn->query("SELECT b.*, c.name cat FROM books b LEFT JOIN categories c ON c.id=b.category_id $where ORDER BY b.title");

$menu = [
  ['dashboard.php','speedometer2','Dashboard'],['books.php','book','Cataloging'],
  ['members.php','person-plus','Members'],['borrow.php','arrow-up-right-circle','Issue Book'],
  ['return.php','arrow-down-left-circle','Returns'],['reservations.php','bookmark-star','Reservations'],
  ['reports.php','file-earmark-bar-graph','Reports'],['settings.php','gear','Settings'],
];
include '../includes/header.php'; include '../includes/sidebar.php';
?>
<?php if($msg): ?><div class="alert alert-info"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

<div class="row">
  <div class="col-md-3">
    <div class="card-soft p-3">
      <h6>Categories</h6>
      <form method="post" class="d-flex gap-2 mb-3">
        <?= csrf_field() ?>
        <input name="cat_name" class="form-control form-control-sm" placeholder="New category" required>
        <button name="add_cat" class="btn btn-sm btn-cyan">+</button>
      </form>
      <a href="books.php" class="d-block mb-1 <?= !$filter?'fw-bold text-info':'' ?>">All books</a>
      <?php while($c=$cats->fetch_assoc()): ?>
        <div class="d-flex justify-content-between align-items-center mb-1">
          <a href="?cat=<?= $c['id'] ?>" class="<?= $filter==$c['id']?'fw-bold text-info':'' ?>"><?= htmlspecialchars($c['name']) ?></a>
          <form method="post" class="d-inline"><?= csrf_field() ?>
            <input type="hidden" name="del_cat" value="<?= $c['id'] ?>">
            <button class="btn btn-sm btn-link text-danger p-0" onclick="return confirm('Delete category?')">&times;</button>
          </form>
        </div>
      <?php endwhile; ?>
    </div>
  </div>

  <div class="col-md-9">
    <div class="card-soft p-3 mb-3">
      <h6>Add Book</h6>
      <form method="post" enctype="multipart/form-data" class="row g-2">
        <?= csrf_field() ?>
        <div class="col-md-4"><input name="title" class="form-control" placeholder="Title" required></div>
        <div class="col-md-4"><input name="author" class="form-control" placeholder="Writer / Author"></div>
        <div class="col-md-4"><input name="isbn" class="form-control" placeholder="ISBN"></div>
        <div class="col-md-4">
          <select name="category_id" class="form-select" required>
            <option value="">Category</option>
            <?php $cc=$conn->query("SELECT * FROM categories"); while($x=$cc->fetch_assoc()): ?>
              <option value="<?= $x['id'] ?>"><?= htmlspecialchars($x['name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-2"><input name="count" type="number" min="1" class="form-control" placeholder="Count" required></div>
        <div class="col-md-2"><input name="page_count" type="number" class="form-control" placeholder="Pages"></div>
        <div class="col-md-4"><input name="photo" type="file" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp"></div>
        <div class="col-12"><button name="add_book" class="btn btn-cyan">Add Book</button></div>
      </form>
    </div>
    <div class="row g-3">
      <?php while($b=$books->fetch_assoc()): ?>
        <div class="col-md-4">
          <div class="card-soft h-100">
            <img src="<?= BASE_URL ?>/assets/uploads/<?= htmlspecialchars($b['photo']) ?>" onerror="this.onerror=null;this.src='<?= BASE_URL ?>/assets/img/book.png'" class="book-cover w-100">
            <div class="p-3">
              <h6><?= htmlspecialchars($b['title']) ?></h6>
              <small>by <?= htmlspecialchars($b['author']) ?></small><br>
              <small>Category: <?= htmlspecialchars($b['cat']) ?> | ISBN: <?= htmlspecialchars($b['isbn']) ?></small><br>
              <small>Pages: <?= (int)$b['page_count'] ?> | Stock: <b><?= (int)$b['available_copies'] ?></b>/<?= (int)$b['total_copies'] ?></small>
              <div class="mt-2">
                <?= $b['available_copies']>0 ? '<span class="badge bg-success">Available</span>' : '<span class="badge bg-danger">Out of library</span>' ?>
                <form method="post" class="d-inline float-end"><?= csrf_field() ?>
                  <input type="hidden" name="del_book" value="<?= $b['id'] ?>">
                  <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete book?')">Delete</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
