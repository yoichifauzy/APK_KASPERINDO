<?php
require_once __DIR__ . '/../config/cek_login.php';
otorisasi(['admin', 'operator', 'user']);
require_once __DIR__ . '/../config/database.php';
/** @var mysqli $conn */
require_once __DIR__ . '/lib.php';

$role = $_SESSION['role'] ?? null;
if (!kaspermod_is_user_role($role)) {
    // Only role user can create posts
    kaspermod_safe_redirect_back('../user/dashboard_user.php');
}

$currentUserId = kaspermod_session_user_id();
$content = trim($_POST['content'] ?? '');

try {
    $imageName = null;
    if (!empty($_FILES['image'])) {
        $imageName = kaspermod_handle_image_upload($_FILES['image']);
    }

    if ($content === '' && !$imageName) {
        throw new RuntimeException('Postingan tidak boleh kosong. Isi teks atau upload gambar.');
    }

    $stmt = $conn->prepare('INSERT INTO kasper_posts (user_id, content, image_path, created_at, expires_at) VALUES (?, ?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 24 HOUR))');
    $stmt->bind_param('iss', $currentUserId, $content, $imageName);
    $stmt->execute();
    $stmt->close();
} catch (Throwable $e) {
    // Avoid leaking details; store message in querystring.
    $msg = urlencode($e->getMessage());
    header('Location: ../user/kaspermod.php?status=error&message=' . $msg);
    exit;
}

header('Location: ../user/kaspermod.php?status=success');
exit;
