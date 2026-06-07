<?php
require_once __DIR__ . '/../config/cek_login.php';
otorisasi(['admin', 'operator', 'user']);
require_once __DIR__ . '/../config/database.php';
/** @var mysqli $conn */
require_once __DIR__ . '/lib.php';

$currentUserId = kaspermod_session_user_id();
$role = $_SESSION['role'] ?? null;
$postId = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;
$comment = trim($_POST['comment'] ?? '');

if ($postId <= 0 || $comment === '') {
    kaspermod_safe_redirect_back('../landingpage.php');
}

$stmt = $conn->prepare('SELECT id FROM kasper_posts WHERE id = ? AND deleted_at IS NULL AND expires_at > NOW() LIMIT 1');
$stmt->bind_param('i', $postId);
$stmt->execute();
$res = $stmt->get_result();
$post = $res ? $res->fetch_assoc() : null;
$stmt->close();
if (!$post) {
    kaspermod_safe_redirect_back('../landingpage.php');
}

$stmt = $conn->prepare('INSERT INTO kasper_post_comments (post_id, user_id, comment, created_at) VALUES (?, ?, ?, NOW())');
$stmt->bind_param('iis', $postId, $currentUserId, $comment);
$stmt->execute();
$stmt->close();

if ($role === 'admin') {
    header('Location: ../admin/kaspermod.php');
} elseif ($role === 'operator') {
    header('Location: ../operator/kaspermod.php');
} else {
    header('Location: ../user/kaspermod.php');
}
exit;
