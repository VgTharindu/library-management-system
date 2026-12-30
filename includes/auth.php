// includes/auth.php
<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/db.php';

// ── CSRF helpers ─────────────────────────────────────────────────────────────
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token()) . '">';
}
function csrf_verify() {
    if (!isset($_POST['csrf_token']) || !hash_equals(csrf_token(), $_POST['csrf_token'])) {
        http_response_code(403);
        die('CSRF token mismatch. Please go back and try again.');
    }
}

// ── Unique member-code generator ──────────────────────────────────────────────
function generate_member_code($conn) {
    do {
        $code = 'MEM-' . str_pad((string)random_int(1, 99999), 5, '0', STR_PAD_LEFT);
        $r = $conn->query("SELECT id FROM users WHERE member_code='$code' LIMIT 1");
    } while ($r && $r->num_rows > 0);
    return $code;
}

// ── Auth guards ───────────────────────────────────────────────────────────────
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

function require_role($roles) {
    require_login();
    $roles = (array)$roles;
    $role  = $_SESSION['role'];
    if (in_array($role, $roles)) return;
    if ($role === 'admin' && in_array('librarian', $roles)) return;
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}

function current_user() {
    global $conn;
    if (!isset($_SESSION['user_id'])) return null;
    $id  = (int)$_SESSION['user_id'];
    $res = $conn->query("SELECT * FROM users WHERE id = $id");
    return $res ? $res->fetch_assoc() : null;
}

// ── Fine refresh ──────────────────────────────────────────────────────────────
function refresh_overdue_fines($conn) {
    $s = $conn->query("SELECT fine_per_day FROM settings LIMIT 1");
    if (!$s || $s->num_rows === 0) return;   // #9 fix: guard empty settings
    $rate = (float)$s->fetch_assoc()['fine_per_day'];
    $conn->query("UPDATE borrowings
        SET fine = GREATEST(0, DATEDIFF(CURDATE(), due_date)) * $rate
        WHERE status = 'borrowed' AND due_date < CURDATE()");
}
