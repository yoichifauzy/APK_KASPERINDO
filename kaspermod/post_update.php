<?php
require_once __DIR__ . '/../config/cek_login.php';
otorisasi(['admin', 'operator', 'user']);
require_once __DIR__ . '/../config/database.php';
/** @var mysqli $conn */
require_once __DIR__ . '/lib.php';

$role = $_SESSION['role'] ?? null;
if (!kaspermod_is_user_role($role)) {
    kaspermod_safe_redirect_back('../user/dashboard_user.php');
}

$currentUserId = kaspermod_session_user_id();
$postId = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;
$content = trim($_POST['content'] ?? '');

if ($postId <= 0) {
    kaspermod_safe_redirect_back('../user/kaspermod.php');
}

$stmt = $conn->prepare('SELECT id, user_id, image_path FROM kasper_posts WHERE id = ? AND deleted_at IS NULL LIMIT 1');
$stmt->bind_param('i', $postId);
$stmt->execute();
$res = $stmt->get_result();
$post = $res ? $res->fetch_assoc() : null;
$stmt->close();

if (!$post || !kaspermod_can_edit_post($role, $currentUserId, $post['user_id'])) {
    header('Location: ../user/kaspermod.php?status=error&message=' . urlencode('Tidak punya izin edit postingan.'));
    exit;
}

try {
    $imageName = $post['image_path'];
    if (!empty($_FILES['image']) && !empty($_FILES['image']['tmp_name'])) {
        $imageName = kaspermod_handle_image_upload($_FILES['image']);
    }

    if ($content === '' && !$imageName) {
        throw new RuntimeException('Postingan tidak boleh kosong.');
    }

    $stmt = $conn->prepare('UPDATE kasper_posts SET content = ?, image_path = ?, updated_at = NOW() WHERE id = ?');
    $stmt->bind_param('ssi', $content, $imageName, $postId);
    $stmt->execute();
    $stmt->close();
} catch (Throwable $e) {
    header('Location: ../user/kaspermod.php?status=error&message=' . urlencode($e->getMessage()));
    exit;
}

header('Location: ../user/kaspermod.php?status=success');
exit;
