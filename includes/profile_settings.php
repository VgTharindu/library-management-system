// includes/profile_settings.php
<?php
// Shared settings logic. The including page must define $menu and set $pageTitle.
require_once __DIR__ . '/auth.php';
$u   = current_user();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    if (isset($_POST['save_info'])) {
        $stmt = $conn->prepare("UPDATE users SET full_name=?, email=? WHERE id=?");
        $stmt->bind_param('ssi', $_POST['full_name'], $_POST['email'], $u['id']); $stmt->execute();
        $msg = 'Profile updated.';
    }

    if (isset($_POST['save_pass'])) {
        // #5 password length on change
        if (strlen($_POST['new']) < 8) {
            $msg = 'New password must be at least 8 characters.';
        } elseif (password_verify($_POST['current'], $u['password'])) {
            $h    = password_hash($_POST['new'], PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
            $stmt->bind_param('si', $h, $u['id']); $stmt->execute(); $msg = 'Password reset.';
        } else {
            $msg = 'Current password incorrect.';
        }
    }

    // #1 file upload validation
    if (isset($_POST['save_img']) && !empty($_FILES['img']['name'])) {
        $allowed_ext  = ['jpg','jpeg','png','gif','webp'];
        $allowed_mime = ['image/jpeg','image/png','image/gif','image/webp'];
        $file_ext     = strtolower(pathinfo($_FILES['img']['name'], PATHINFO_EXTENSION));
        $file_mime    = mime_content_type($_FILES['img']['tmp_name']);
        if (!in_array($file_ext, $allowed_ext, true) || !in_array($file_mime, $allowed_mime, true)) {
            $msg = 'Invalid file type. Only JPG, PNG, GIF and WebP images are allowed.';
        } elseif ($_FILES['img']['size'] > 2 * 1024 * 1024) {
            $msg = 'Image must be under 2 MB.';
        } else {
            $img  = time() . '_' . bin2hex(random_bytes(6)) . '.' . $file_ext;
            move_uploaded_file($_FILES['img']['tmp_name'], __DIR__ . '/../assets/uploads/' . $img);
            $stmt = $conn->prepare("UPDATE users SET profile_image=? WHERE id=?");
            $stmt->bind_param('si', $img, $u['id']); $stmt->execute(); $msg = 'Photo updated.';
        }
    }
    $u = current_user();
}
?>
