// librarian/members.php
<?php
require_once '../includes/auth.php';
require_role('librarian');
$pageTitle = 'Members'; $msg = '';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_verify();

    if (isset($_POST['add_member'])) {
        // #5 password length
        if (strlen($_POST['password']) < 8) {
            $msg = 'Password must be at least 8 characters.';
        } else {
            $code = generate_member_code($conn);      // #6 collision-safe
            $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (member_code,full_name,username,email,password,role) VALUES (?,?,?,?,?, 'student')");
            $stmt->bind_param('sssss', $code, $_POST['full_name'], $_POST['username'], $_POST['email'], $pass);
            $msg  = $stmt->execute() ? "Member added with code $code." : 'Error: duplicate username/email.';
        }
    }
    if (isset($_POST['update_member'])) {
        $id   = (int)$_POST['id'];
        $stmt = $conn->prepare("UPDATE users SET full_name=?, email=? WHERE id=? AND role='student'");
        $stmt->bind_param('ssi', $_POST['full_name'], $_POST['email'], $id); $stmt->execute();
        $msg  = 'Member updated.';
    }
}

$members = $conn->query("SELECT * FROM users WHERE role='student' ORDER BY full_name");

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
  <h6>Register New Member</h6>
  <form method="post" class="row g-2">
    <?= csrf_field() ?>
    <div class="col-md-3"><input name="full_name" class="form-control" placeholder="Full name" required></div>
    <div class="col-md-3"><input name="username" class="form-control" placeholder="Username" required></div>
    <div class="col-md-3"><input name="email" type="email" class="form-control" placeholder="Email"></div>
    <div class="col-md-2"><input name="password" class="form-control" placeholder="Password (min 8)" required minlength="8"></div>
    <div class="col-md-1"><button name="add_member" class="btn btn-cyan w-100">Add</button></div>
  </form>
</div>

<!-- #17 HTML structure fix: form wraps entire row, not split across <td> elements -->
<table class="table card-soft p-2">
  <thead><tr><th>Code</th><th>Name</th><th>Username</th><th>Email</th><th>Update</th></tr></thead>
  <tbody>
  <?php while($m=$members->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($m['member_code']) ?></td>
      <td colspan="3">
        <form method="post" class="row g-1">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= $m['id'] ?>">
          <div class="col-4"><input name="full_name" class="form-control form-control-sm" value="<?= htmlspecialchars($m['full_name']) ?>"></div>
          <div class="col-3"><span class="form-control-plaintext form-control-sm ps-1"><?= htmlspecialchars($m['username']) ?></span></div>
          <div class="col-4"><input name="email" class="form-control form-control-sm" value="<?= htmlspecialchars($m['email']) ?>"></div>
          <div class="col-1 d-none"></div>
      </td>
      <td>
          <button name="update_member" class="btn btn-sm btn-outline-info">Save</button>
        </form>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
<?php include '../includes/footer.php'; ?>
