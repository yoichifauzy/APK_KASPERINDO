<?php
require_once '../config/cek_login.php';
otorisasi(['user']);

header('Content-Type: application/json; charset=utf-8');

include '../config/database.php';
/** @var mysqli $conn */
function json_out($payload, $code = 200)
{
    http_response_code($code);
    echo json_encode($payload);
    exit;
}

if (!isset($conn) || !@mysqli_ping($conn)) {
    json_out(['ok' => false, 'error' => 'DB connection unavailable'], 500);
}

$tableReady = false;
$chk = $conn->prepare("SELECT COUNT(*) AS cnt FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name IN ('storyprog_stories','storyprog_views')");
if ($chk) {
    $chk->execute();
    $rowChk = $chk->get_result()->fetch_assoc();
    $tableReady = ((int)($rowChk['cnt'] ?? 0) >= 2);
    $chk->close();
}
if (!$tableReady) {
    json_out([
        'ok' => false,
        'needs_migration' => true,
        'error' => 'StoryProg belum aktif. Jalankan migrasi db_migrations/20260211_create_storyprog_tables.sql'
    ], 503);
}

$currentUserId = (int)($_SESSION['id_user'] ?? 0);
$storyId = (int)($_POST['story_id'] ?? 0);

if ($currentUserId <= 0 || $storyId <= 0) {
    json_out(['ok' => false, 'error' => 'Invalid params'], 400);
}

// Validate story exists and still active
$stmtCheck = $conn->prepare("SELECT id FROM storyprog_stories WHERE id = ? AND deleted_at IS NULL AND expires_at > NOW() LIMIT 1");
if (!$stmtCheck) {
    json_out(['ok' => false, 'error' => 'Prepare failed'], 500);
}
$stmtCheck->bind_param('i', $storyId);
$stmtCheck->execute();
$stmtCheck->store_result();
$exists = $stmtCheck->num_rows > 0;
$stmtCheck->close();

if (!$exists) {
    json_out(['ok' => false, 'error' => 'Story not found/expired'], 404);
}

// Insert or update view
$stmt = $conn->prepare("INSERT INTO storyprog_views (story_id, viewer_id, viewed_at) VALUES (?, ?, NOW()) ON DUPLICATE KEY UPDATE viewed_at = NOW()");
if (!$stmt) {
    json_out(['ok' => false, 'error' => 'Prepare failed'], 500);
}
$stmt->bind_param('ii', $storyId, $currentUserId);
$ok = $stmt->execute();
$stmt->close();

json_out(['ok' => (bool)$ok]);
