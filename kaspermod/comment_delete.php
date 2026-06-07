<?php
require_once __DIR__ . '/../config/cek_login.php';
otorisasi(['admin', 'operator', 'user']);
require_once __DIR__ . '/../config/database.php';
/** @var mysqli $conn */
require_once __DIR__ . '/lib.php';

$role = $_SESSION['role'] ?? null;
$currentUserId = kaspermod_session_user_id();
$commentId = isset($_POST['comment_id']) ? (int)$_POST['comment_id'] : 0;

if ($commentId <= 0) {
    kaspermod_safe_redirect_back('../landingpage.php');
}

$stmt = $conn->prepare('SELECT c.id, c.user_id, c.post_id FROM kasper_post_comments c WHERE c.id = ? AND c.deleted_at IS NULL LIMIT 1');
$stmt->bind_param('i', $commentId);
$stmt->execute();
$res = $stmt->get_result();
$c = $res ? $res->fetch_assoc() : null;
$stmt->close();

if (!$c) {
    kaspermod_safe_redirect_back('../landingpage.php');
}

$canDelete = kaspermod_is_admin_or_operator($role) || ((int)$c['user_id'] === $currentUserId);
if (!$canDelete) {
    kaspermod_safe_redirect_back('../landingpage.php');
}

$stmt = $conn->prepare('UPDATE kasper_post_comments SET deleted_at = NOW() WHERE id = ?');
$stmt->bind_param('i', $commentId);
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
