<?php
require_once __DIR__ . '/../config/cek_login.php';
otorisasi(['admin', 'operator', 'user']);
require_once __DIR__ . '/../config/database.php';
/** @var mysqli $conn */
require_once __DIR__ . '/lib.php';

$currentUserId = kaspermod_session_user_id();
$role = $_SESSION['role'] ?? null;

$postId = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;
$reaction = $_POST['reaction'] ?? '';
$accept = $_SERVER['HTTP_ACCEPT'] ?? '';
$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
    || (isset($_POST['ajax']) && $_POST['ajax'] === '1')
    || (stripos($accept, 'application/json') !== false);

if (!in_array($reaction, ['like', 'dislike'], true) || $postId <= 0) {
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(400);
        echo json_encode(['ok' => false, 'message' => 'Invalid request']);
        exit;
    }
    kaspermod_safe_redirect_back('../landingpage.php');
}

// Ensure post exists and not expired/deleted
$stmt = $conn->prepare('SELECT id FROM kasper_posts WHERE id = ? AND deleted_at IS NULL AND expires_at > NOW() LIMIT 1');
$stmt->bind_param('i', $postId);
$stmt->execute();
$res = $stmt->get_result();
$post = $res ? $res->fetch_assoc() : null;
$stmt->close();
if (!$post) {
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(404);
        echo json_encode(['ok' => false, 'message' => 'Post not found / expired']);
        exit;
    }
    kaspermod_safe_redirect_back('../landingpage.php');
}

// Toggle or switch reaction
$stmt = $conn->prepare('SELECT reaction FROM kasper_post_reactions WHERE post_id = ? AND user_id = ? LIMIT 1');
$stmt->bind_param('ii', $postId, $currentUserId);
$stmt->execute();
$res = $stmt->get_result();
$existing = $res ? $res->fetch_assoc() : null;
$stmt->close();

if ($existing && $existing['reaction'] === $reaction) {
    $stmt = $conn->prepare('DELETE FROM kasper_post_reactions WHERE post_id = ? AND user_id = ?');
    $stmt->bind_param('ii', $postId, $currentUserId);
    $stmt->execute();
    $stmt->close();
} elseif ($existing) {
    $stmt = $conn->prepare('UPDATE kasper_post_reactions SET reaction = ?, created_at = NOW() WHERE post_id = ? AND user_id = ?');
    $stmt->bind_param('sii', $reaction, $postId, $currentUserId);
    $stmt->execute();
    $stmt->close();
} else {
    $stmt = $conn->prepare('INSERT INTO kasper_post_reactions (post_id, user_id, reaction, created_at) VALUES (?, ?, ?, NOW())');
    $stmt->bind_param('iis', $postId, $currentUserId, $reaction);
    $stmt->execute();
    $stmt->close();
}

if ($isAjax) {
    // Get updated counts
    $stmt = $conn->prepare("SELECT
            SUM(CASE WHEN reaction='like' THEN 1 ELSE 0 END) AS like_count,
            SUM(CASE WHEN reaction='dislike' THEN 1 ELSE 0 END) AS dislike_count
        FROM kasper_post_reactions
        WHERE post_id = ?");
    $stmt->bind_param('i', $postId);
    $stmt->execute();
    $res = $stmt->get_result();
    $counts = $res ? $res->fetch_assoc() : ['like_count' => 0, 'dislike_count' => 0];
    $stmt->close();

    $stmt = $conn->prepare('SELECT reaction FROM kasper_post_reactions WHERE post_id = ? AND user_id = ? LIMIT 1');
    $stmt->bind_param('ii', $postId, $currentUserId);
    $stmt->execute();
    $res = $stmt->get_result();
    $mine = $res ? $res->fetch_assoc() : null;
    $stmt->close();

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'ok' => true,
        'post_id' => $postId,
        'like_count' => (int)($counts['like_count'] ?? 0),
        'dislike_count' => (int)($counts['dislike_count'] ?? 0),
        'my_reaction' => $mine['reaction'] ?? null,
    ]);
    exit;
}

// Redirect based on role page
if ($role === 'admin') {
    header('Location: ../admin/kaspermod.php');
} elseif ($role === 'operator') {
    header('Location: ../operator/kaspermod.php');
} else {
    header('Location: ../user/kaspermod.php');
}
exit;
