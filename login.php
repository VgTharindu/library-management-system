<?php
require_once 'includes/auth.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();                                      // #4 CSRF check
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && $user['status'] === 'active' && password_verify($password, $user['password'])) {
        session_regenerate_id(true);                    // #16 session fixation fix
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role']    = $user['role'];
        $_SESSION['name']    = $user['full_name'];
        $map = ['admin'=>'admin','librarian'=>'librarian','student'=>'student'];
        header('Location: ' . BASE_URL . '/' . $map[$user['role']] . '/dashboard.php');
        exit;
    } else {
        $error = 'Invalid credentials or account disabled.';
    }
}
?>
<!DOCTYPE html><html lang="en" data-theme="dark"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login — LibraVerse</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
 body{min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#001f3f,#007bff,#00ffff);background-size:300% 300%;animation:bg 12s ease infinite;font-family:'Segoe UI',sans-serif;}
 @keyframes bg{0%{background-position:0 50%}50%{background-position:100% 50%}100%{background-position:0 50%}}
 .login-card{width:380px;background:rgba(255,255,255,.12);backdrop-filter:blur(14px);border:1px solid rgba(255,255,255,.3);border-radius:22px;padding:38px;color:#fff;box-shadow:0 20px 50px rgba(0,0,0,.4);}
 .login-card h3{font-weight:800;text-align:center;}
 .form-control{background:rgba(255,255,255,.15);border:none;color:#fff;}
 .form-control::placeholder{color:#e0e0e0;}
 .form-control:focus{background:rgba(255,255,255,.25);color:#fff;box-shadow:0 0 0 3px rgba(0,255,255,.4);}
 .btn-login{background:linear-gradient(90deg,#007bff,#00ffff);color:#001f3f;font-weight:700;border:none;}
</style></head><body>
<form class="login-card" method="post">
  <?= csrf_field() ?>
  <h3>📚 Welcome Back</h3>
  <p class="text-center small mb-4">Login to your LibraVerse portal</p>
  <?php if(isset($_GET['logged_out'])): ?><div class="alert alert-success py-2">You have been logged out.</div><?php endif; ?>
  <?php if($error): ?><div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <div class="mb-3"><i class="bi bi-person"></i> Username
    <input name="username" class="form-control mt-1" placeholder="Enter username" required></div>
  <div class="mb-4"><i class="bi bi-lock"></i> Password
    <input type="password" name="password" class="form-control mt-1" placeholder="Enter password" required></div>
  <button class="btn btn-login w-100 py-2">Login</button>
  <p class="text-center mt-3 small">New student? <a href="register.php" class="text-white fw-bold">Create account</a></p>
  <p class="text-center small"><a href="index.php" class="text-white-50">← Back to home</a></p>
</form></body></html>
