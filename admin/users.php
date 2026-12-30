// admin/users.php
<?php
require_once '../includes/auth.php';
require_role('admin');
$pageTitle = 'User Management';
$msg = '';

// --- actions (all POST with CSRF) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    if (isset($_POST['add'])) {
        // #5 password length
        if (strlen($_POST['password']) < 8) {
            $msg = 'Password must be at least 8 characters.';
        } else {
            $code = generate_member_code($conn);      // #6 collision-safe
            $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (member_code,full_name,username,email,password,role) VALUES (?,?,?,?,?,?)");
            $stmt->bind_param('ssssss', $code, $_POST['full_name'], $_POST['username'], $_POST['email'], $pass, $_POST['role']);
            $msg = $stmt->execute() ? 'User created.' : 'Error: duplicate username/email.';
        }
    }
    if (isset($_POST['promote'])) {
        $id = (int)$_POST['promote'];
        $conn->query("UPDATE users SET role='librarian' WHERE id=$id AND role='student'");
        $msg = 'User promoted to Librarian.';
    }
    if (isset($_POST['toggle'])) {
        $id = (int)$_POST['toggle'];
        $conn->query("UPDATE users SET status = IF(status='active','disabled','active') WHERE id=$id");
        $msg = 'User status updated.';
    }
}

$rows = $conn->query("SELECT * FROM users ORDER BY FIELD(role,'admin','librarian','student'), id");

$menu = [
  ['dashboard.php','speedometer2','Dashboard'],['users.php','people','User Management'],
  ['books.php','book','Books & Categories'],['reports.php','file-earmark-bar-graph','Reports'],
  ['settings.php','gear','Settings'],
];
include '../includes/header.php'; include '../includes/sidebar.php';
?>
<?php if($msg): ?><div class="alert alert-info"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

<div class="card-soft p-3 mb-4">
  <h6>Add User</h6>
  <form method="post" class="row g-2">
    <?= csrf_field() ?>
    <div class="col-md-3"><input name="full_name" class="form-control" placeholder="Full name" required></div>
    <div class="col-md-2"><input name="username" class="form-control" placeholder="Username" required></div>
    <div class="col-md-3"><input name="email" type="email" class="form-control" placeholder="Email"></div>
    <div class="col-md-2"><input name="password" class="form-control" placeholder="Password (min 8)" required minlength="8"></div>
    <div class="col-md-1">
      <select name="role" class="form-select"><option value="student">Student</option><option value="librarian">Librarian</option></select>
    </div>
    <div class="col-md-1"><button name="add" class="btn btn-cyan w-100">Add</button></div>
  </form>
</div>

<table class="table card-soft p-2">
  <thead><tr><th>Code</th><th>Name</th><th>Username</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php while($r=$rows->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($r['member_code']) ?></td>
      <td><?= htmlspecialchars($r['full_name']) ?></td>
      <td><?= htmlspecialchars($r['username']) ?></td>
      <td><span class="badge bg-primary"><?= htmlspecialchars($r['role']) ?></span></td>
      <td><?= $r['status']==='active' ? '<span class="text-success">Active</span>' : '<span class="text-danger">Disabled</span>' ?></td>
      <td>
        <?php if($r['role']==='student'): ?>
          <form method="post" class="d-inline"><?= csrf_field() ?>
            <input type="hidden" name="promote" value="<?= $r['id'] ?>">
            <button class="btn btn-sm btn-outline-info">Make Librarian</button>
          </form>
        <?php endif; ?>
        <?php if($r['role']!=='admin'): ?>
          <form method="post" class="d-inline"><?= csrf_field() ?>
            <input type="hidden" name="toggle" value="<?= $r['id'] ?>">
            <button class="btn btn-sm btn-outline-warning" onclick="return confirm('Change status?')"><?= $r['status']==='active'?'Disable':'Enable' ?></button>
          </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
<?php include '../includes/footer.php'; ?>
