<?php
require_once __DIR__ . '/../config/cek_login.php';
otorisasi(['admin', 'operator', 'user']);
require_once __DIR__ . '/../config/database.php';
/** @var mysqli $conn */
require_once __DIR__ . '/lib.php';

$role = $_SESSION['role'] ?? null;
$currentUserId = kaspermod_session_user_id();
$postId = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;

if ($postId <= 0) {
    kaspermod_safe_redirect_back('../landingpage.php');
}

$stmt = $conn->prepare('SELECT id, user_id FROM kasper_posts WHERE id = ? AND deleted_at IS NULL LIMIT 1');
$stmt->bind_param('i', $postId);
$stmt->execute();
$res = $stmt->get_result();
$post = $res ? $res->fetch_assoc() : null;
$stmt->close();

if (!$post || !kaspermod_can_delete_post($role, $currentUserId, $post['user_id'])) {
    kaspermod_safe_redirect_back('../landingpage.php');
}

$stmt = $conn->prepare('UPDATE kasper_posts SET deleted_at = NOW() WHERE id = ?');
$stmt->bind_param('i', $postId);
$stmt->execute();
$stmt->close();

// Redirect based on role page
if ($role === 'admin') {
    header('Location: ../admin/kaspermod.php?status=deleted');
} elseif ($role === 'operator') {
    header('Location: ../operator/kaspermod.php?status=deleted');
} else {
    header('Location: ../user/kaspermod.php?status=deleted');
}
exit;
