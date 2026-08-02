<?php
require_once 'includes/auth.php';
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time()-42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();
// #18 fix: flash message shown on login page via query string (safe, no content)
header('Location: ' . BASE_URL . '/login.php?logged_out=1');
exit;
