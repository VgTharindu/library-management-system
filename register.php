<?php
require_once 'includes/auth.php';
$msg = ''; $ok = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();                                      // #4 CSRF
    $full  = trim($_POST['full_name']);
    $user  = trim($_POST['username']);
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    // #5 Password length validation
    if (strlen($pass) < 8) {
        $msg = 'Password must be at least 8 characters.';
    } else {
        $hashed = password_hash($pass, PASSWORD_DEFAULT);
        $code   = generate_member_code($conn);          // #6 collision-safe

        $stmt = $conn->prepare("INSERT INTO users (member_code, full_name, username, email, password, role)
                                VALUES (?,?,?,?,?, 'student')");
        $stmt->bind_param('sssss', $code, $full, $user, $email, $hashed);
        if ($stmt->execute()) {
            $ok  = true;
            $msg = 'Account created! Your member code is <b>' . htmlspecialchars($code) . '</b>. You can now login.';
        } else {
            $msg = 'Error: username or email already exists.';
        }
    }
}
?>
<!DOCTYPE html><html lang="en" data-theme="dark"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Register — LibraVerse</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
 body{min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#00ffff,#007bff,#001f3f);background-size:300% 300%;animation:bg 12s ease infinite;font-family:'Segoe UI',sans-serif;}
 @keyframes bg{0%{background-position:0 50%}50%{background-position:100% 50%}100%{background-position:0 50%}}
 .card-reg{width:420px;background:rgba(255,255,255,.12);backdrop-filter:blur(14px);border:1px solid rgba(255,255,255,.3);border-radius:22px;padding:34px;color:#fff;box-shadow:0 20px 50px rgba(0,0,0,.4);}
 .form-control{background:rgba(255,255,255,.15);border:none;color:#fff;}
 .form-control:focus{background:rgba(255,255,255,.25);color:#fff;box-shadow:0 0 0 3px rgba(0,255,255,.4);}
 .btn-reg{background:linear-gradient(90deg,#00ffff,#007bff);color:#001f3f;font-weight:700;border:none;}
</style></head>
<body>
    <form class="card-reg" method="post">
    <?= csrf_field() ?>
    <h3 class="text-center fw-bold">🎓 Create Student Account</h3>
    <?php if($msg): ?><div class="alert <?= $ok?'alert-success':'alert-danger' ?> py-2"><?= $msg ?></div><?php endif; ?>
    <input name="full_name" class="form-control mb-3" placeholder="Full name" required>
    <input name="username" class="form-control mb-3" placeholder="Username" required>
    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
    <input type="password" name="password" class="form-control mb-1" placeholder="Password (min 8 chars)" required minlength="8">
    <small class="text-white-50 d-block mb-3">At least 8 characters</small>
    <button class="btn btn-reg w-100 py-2">Register</button>
    <p class="text-center mt-3 small">Already have an account? <a href="login.php" class="text-white fw-bold">Login</a></p>
    </form>
</body>
</html>
