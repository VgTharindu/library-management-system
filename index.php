<?php require_once 'includes/auth.php'; // for BASE_URL + session ?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>LibraVerse — Modern Library</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
<style>
  body{background:#001f3f;color:#e8f1ff;overflow-x:hidden;}
  /* ---- Intro splash ---- */
  #splash{position:fixed;inset:0;background:radial-gradient(circle at 50% 50%,#012a52,#001020);display:flex;flex-direction:column;align-items:center;justify-content:center;z-index:9999;animation:fadeOut 1s ease 3s forwards;}
  #splash h1{font-size:clamp(2.5rem,8vw,6rem);font-weight:800;letter-spacing:3px;background:linear-gradient(90deg,#007bff,#00ffff);-webkit-background-clip:text;background-clip:text;color:transparent;animation:popIn 1.2s ease, glow 2s ease-in-out infinite alternate;}
  #splash p{color:#00ffff;letter-spacing:6px;text-transform:uppercase;animation:popIn 1.6s ease;}
  @keyframes popIn{0%{transform:scale(.4);opacity:0;filter:blur(8px);}100%{transform:scale(1);opacity:1;filter:blur(0);}}
  @keyframes glow{from{filter:drop-shadow(0 0 6px #007bff);}to{filter:drop-shadow(0 0 26px #00ffff);}}
  @keyframes fadeOut{to{opacity:0;visibility:hidden;}}
  /* ---- Hero ---- */
  .hero{min-height:90vh;display:flex;align-items:center;background:linear-gradient(135deg,#001f3f 0%,#012a52 100%);}
  .hero h2{font-size:3rem;font-weight:800;background:linear-gradient(90deg,#007bff,#00ffff);-webkit-background-clip:text;background-clip:text;color:transparent;}
  .glass{background:rgba(255,255,255,.06);border:1px solid rgba(0,255,255,.25);border-radius:20px;backdrop-filter:blur(8px);}
  .neon-btn{background:linear-gradient(90deg,#007bff,#00ffff);color:#001f3f;font-weight:700;border:none;border-radius:30px;padding:12px 34px;box-shadow:0 0 18px rgba(0,255,255,.5);}
  .feature-img{border-radius:18px;box-shadow:0 10px 40px rgba(0,0,0,.5);}
  .section{padding:70px 0;}
</style>
</head>
<body>

<!-- ===== Animated splash with system name ===== -->
<div id="splash">
  <h1>📚 LibraVerse</h1>
  <p>Modern Library System</p>
</div>

<!-- ===== Navbar ===== -->
<nav class="navbar navbar-expand-lg navbar-dark px-4" style="background:#001734;">
  <a class="navbar-brand fw-bold" href="#"><i class="bi bi-book-half text-info"></i> LibraVerse</a>
  <div class="ms-auto">
    <a href="#about" class="btn btn-link text-info">About</a>
    <a href="<?= BASE_URL ?>/login.php" class="neon-btn">Login</a>
  </div>
</nav>

<!-- ===== Hero / Introduction ===== -->
<section class="hero">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <h2>Discover, Borrow &amp; Manage Books Effortlessly</h2>
        <p class="lead mt-3">A modern library management platform for students, librarians and admins — with real-time stock, reservations, fines and beautiful dashboards.</p>
        <a href="<?= BASE_URL ?>/login.php" class="neon-btn mt-3"><i class="bi bi-box-arrow-in-right"></i> Get Started</a>
        <a href="<?= BASE_URL ?>/register.php" class="btn btn-outline-info rounded-pill mt-3 ms-2">Create Student Account</a>
      </div>
      <div class="col-lg-6 text-center">
        <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=800" class="img-fluid feature-img" alt="library">
      </div>
    </div>
  </div>
</section>

<!-- ===== Images gallery ===== -->
<section class="section">
  <div class="container text-center">
    <h3 class="mb-5 text-info">Inside Our Library</h3>
    <div class="row g-4">
      <div class="col-md-4"><img class="img-fluid feature-img" src="https://images.unsplash.com/photo-1521587760476-6c12a4b040da?w=600"></div>
      <div class="col-md-4"><img class="img-fluid feature-img" src="https://images.unsplash.com/photo-1495446815901-a7297e633e8d?w=600"></div>
      <div class="col-md-4"><img class="img-fluid feature-img" src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=600"></div>
    </div>
  </div>
</section>

<!-- ===== About ===== -->
<section id="about" class="section">
  <div class="container">
    <div class="glass p-5">
      <h3 class="text-info">About LibraVerse</h3>
      <p class="mt-3">LibraVerse digitizes the full library workflow — user registration with unique member codes, cataloging, borrowing with due dates, returns with automatic overdue fines, reservations, and printable reports. Three roles (Admin, Librarian, Student) each get a tailored, secure portal.</p>
      <div class="row text-center mt-4">
        <div class="col-md-3"><i class="bi bi-shield-lock fs-1 text-info"></i><p>Secure Roles</p></div>
        <div class="col-md-3"><i class="bi bi-arrow-repeat fs-1 text-info"></i><p>Real-time Stock</p></div>
        <div class="col-md-3"><i class="bi bi-bookmark-check fs-1 text-info"></i><p>Reservations</p></div>
        <div class="col-md-3"><i class="bi bi-printer fs-1 text-info"></i><p>Printable Reports</p></div>
      </div>
    </div>
  </div>
</section>

<!-- ===== Login CTA ===== -->
<section class="section text-center">
  <div class="container">
    <h3>Ready to begin?</h3>
    <a href="<?= BASE_URL ?>/login.php" class="neon-btn mt-3">Login to your portal</a>
  </div>
</section>

<footer class="text-center py-4" style="background:#001734;">© <?= date('Y') ?> LibraVerse — Modern Library Management System</footer>
</body>
</html>