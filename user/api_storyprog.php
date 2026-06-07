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

$currentUserId = (int)($_SESSION['id_user'] ?? 0);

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

// --- Cleanup expired stories (24h) ---
try {
    $expired = [];
    $stmtExp = $conn->prepare("SELECT id, media_path FROM storyprog_stories WHERE deleted_at IS NULL AND expires_at <= NOW()");
    if ($stmtExp) {
        $stmtExp->execute();
        $res = $stmtExp->get_result();
        while ($row = $res->fetch_assoc()) {
            $expired[] = $row;
        }
        $stmtExp->close();
    }

    if (!empty($expired)) {
        foreach ($expired as $it) {
            $path = $it['media_path'] ?? '';
            if ($path) {
                $abs = realpath(__DIR__ . '/../' . ltrim($path, '/\\'));
                $base = realpath(__DIR__ . '/../upload/storyprog');
                // Ensure delete stays inside upload/storyprog
                if ($abs && $base && strpos($abs, $base) === 0 && is_file($abs)) {
                    @unlink($abs);
                }
            }
        }

        $conn->query("DELETE FROM storyprog_stories WHERE deleted_at IS NULL AND expires_at <= NOW()");
    }
} catch (Throwable $e) {
    // ignore cleanup errors
}

// --- Fetch active stories (grouped by user) + viewed status for current user ---
$sql = "
    SELECT
        s.id,
        s.user_id,
        s.media_path,
        s.media_type,
        s.caption,
        s.created_at,
        s.expires_at,
        COALESCE(u.nama_lengkap, u.username) AS author_name,
        u.profile_picture,
        CASE WHEN v.id IS NULL THEN 0 ELSE 1 END AS is_viewed
    FROM storyprog_stories s
    JOIN user u ON u.id_user = s.user_id
    LEFT JOIN storyprog_views v ON v.story_id = s.id AND v.viewer_id = ?
    WHERE s.deleted_at IS NULL AND s.expires_at > NOW()
    ORDER BY s.user_id ASC, s.created_at ASC
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    json_out(['ok' => false, 'error' => 'Query prepare failed'], 500);
}
$stmt->bind_param('i', $currentUserId);
$stmt->execute();
$res = $stmt->get_result();
if (!$res) {
    $stmt->close();
    json_out(['ok' => false, 'error' => 'Query failed'], 500);
}

$users = [];
while ($row = $res->fetch_assoc()) {
    $uid = (int)$row['user_id'];
    if (!isset($users[$uid])) {
        $users[$uid] = [
            'user_id' => $uid,
            'name' => $row['author_name'],
            'profile_picture' => $row['profile_picture'] ?: 'default.png',
            'stories' => [],
            'all_viewed' => true,
            'has_unseen' => false
        ];
    }

    $isViewed = !empty($row['is_viewed']);
    if (!$isViewed) {
        $users[$uid]['all_viewed'] = false;
        $users[$uid]['has_unseen'] = true;
    }

    $users[$uid]['stories'][] = [
        'id' => (int)$row['id'],
        'media_path' => $row['media_path'],
        'media_type' => $row['media_type'],
        'caption' => $row['caption'] ?? '',
        'created_at' => $row['created_at'],
        'expires_at' => $row['expires_at'],
        'viewed' => $isViewed
    ];
}

$stmt->close();

json_out([
    'ok' => true,
    'server_time' => date('c'),
    'current_user_id' => $currentUserId,
    'users' => array_values($users)
]);
