<?php
// Shared helpers for KasperMod (simple 24h posts)

define('KASPERMOD_POST_TTL_SECONDS', 24 * 60 * 60);
define('KASPERMOD_BADGE_STEP_SECONDS', 3 * 60 * 60);
define('KASPERMOD_UPLOAD_DIR', __DIR__ . '/../upload/kaspermod');
define('KASPERMOD_UPLOAD_URL_PREFIX', '../upload/kaspermod');

define('KASPERMOD_MAX_UPLOAD_BYTES', 5 * 1024 * 1024);

function kaspermod_is_user_role($role)
{
    return $role === 'user';
}

function kaspermod_session_user_id()
{
    if (isset($_SESSION['id_user'])) return (int)$_SESSION['id_user'];
    if (isset($_SESSION['user_id'])) return (int)$_SESSION['user_id'];
    if (isset($_SESSION['id'])) return (int)$_SESSION['id'];
    return 0;
}

function kaspermod_is_admin_or_operator($role)
{
    return $role === 'admin' || $role === 'operator';
}

function kaspermod_now_dt()
{
    return new DateTime('now');
}

function kaspermod_expires_at(DateTime $createdAt)
{
    $dt = clone $createdAt;
    return $dt->modify('+24 hours');
}

function kaspermod_can_edit_post($sessionRole, $currentUserId, $postUserId)
{
    return kaspermod_is_user_role($sessionRole) && (int)$currentUserId === (int)$postUserId;
}

function kaspermod_can_delete_post($sessionRole, $currentUserId, $postUserId)
{
    if (kaspermod_is_admin_or_operator($sessionRole)) return true;
    return kaspermod_is_user_role($sessionRole) && (int)$currentUserId === (int)$postUserId;
}

function kaspermod_safe_redirect_back($fallback)
{
    $target = $fallback;
    if (!empty($_SERVER['HTTP_REFERER'])) {
        $target = $_SERVER['HTTP_REFERER'];
    }
    header('Location: ' . $target);
    exit;
}

function kaspermod_ensure_upload_dir()
{
    if (!is_dir(KASPERMOD_UPLOAD_DIR)) {
        @mkdir(KASPERMOD_UPLOAD_DIR, 0775, true);
    }
}

function kaspermod_handle_image_upload($file)
{
    if (empty($file) || empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return null;
    }

    if (!empty($file['error']) && $file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload error: ' . (int)$file['error']);
    }

    if (!empty($file['size']) && (int)$file['size'] > KASPERMOD_MAX_UPLOAD_BYTES) {
        throw new RuntimeException('Ukuran file terlalu besar (maks 5MB).');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = strtolower((string)$finfo->file($file['tmp_name']));
    $allowed = [
        'image/jpg' => 'jpg',
        'image/pjpeg' => 'jpg',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp'
    ];

    if ($mime === '' || $mime === 'application/octet-stream') {
        $extFromName = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
        $extMap = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp'
        ];
        if (isset($extMap[$extFromName])) {
            $mime = $extMap[$extFromName];
        }
    }

    if (in_array($mime, ['image/heic', 'image/heif'], true)) {
        throw new RuntimeException('Format HEIC/HEIF dari kamera belum didukung. Ubah format kamera ke JPG atau pilih gambar JPG/PNG/WebP.');
    }

    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Format gambar tidak didukung. Gunakan JPG/PNG/GIF/WebP.');
    }

    kaspermod_ensure_upload_dir();

    $ext = $allowed[$mime];
    $name = bin2hex(random_bytes(16)) . '.' . $ext;
    $dest = KASPERMOD_UPLOAD_DIR . '/' . $name;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new RuntimeException('Gagal menyimpan file upload.');
    }

    return $name;
}

function kaspermod_badge_hours_remaining($expiresAt)
{
    $expiresTs = is_numeric($expiresAt) ? (int)$expiresAt : strtotime($expiresAt);
    $now = time();
    $remaining = $expiresTs - $now;
    if ($remaining <= 0) return 0;

    $step = KASPERMOD_BADGE_STEP_SECONDS;
    $bucket = (int)(ceil($remaining / $step) * $step);
    $hours = (int)round($bucket / 3600);
    if ($hours > 24) $hours = 24;
    return $hours;
}

function kaspermod_mark_notifications_seen(mysqli $conn, int $userId): void
{
    if ($userId <= 0) return;

    // If migration not applied yet, silently do nothing.
    $resDb = $conn->query('SELECT DATABASE() AS db');
    $rowDb = $resDb ? $resDb->fetch_assoc() : null;
    $db = $rowDb['db'] ?? null;
    if (!$db) return;

    $stmtExists = $conn->prepare('SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? LIMIT 1');
    if (!$stmtExists) return;
    $table = 'kaspermod_notification_reads';
    $stmtExists->bind_param('ss', $db, $table);
    $stmtExists->execute();
    $resExists = $stmtExists->get_result();
    $exists = $resExists && $resExists->num_rows > 0;
    $stmtExists->close();
    if (!$exists) return;

    $stmt = $conn->prepare('INSERT INTO kaspermod_notification_reads (user_id, last_seen_at) VALUES (?, NOW()) ON DUPLICATE KEY UPDATE last_seen_at = NOW()');
    if (!$stmt) return;
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $stmt->close();
}

function kaspermod_get_unseen_counts(mysqli $conn, int $userId): array
{
    $out = ['post' => 0, 'like' => 0, 'dislike' => 0, 'comment' => 0];
    if ($userId <= 0) return $out;

    // If migration not applied yet, return zeros.
    $resDb = $conn->query('SELECT DATABASE() AS db');
    $rowDb = $resDb ? $resDb->fetch_assoc() : null;
    $db = $rowDb['db'] ?? null;
    if (!$db) return $out;

    $stmtExists = $conn->prepare('SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? LIMIT 1');
    if (!$stmtExists) return $out;
    $table = 'kaspermod_notification_reads';
    $stmtExists->bind_param('ss', $db, $table);
    $stmtExists->execute();
    $resExists = $stmtExists->get_result();
    $exists = $resExists && $resExists->num_rows > 0;
    $stmtExists->close();
    if (!$exists) return $out;

    $lastSeen = null;
    $stmtLast = $conn->prepare('SELECT last_seen_at FROM kaspermod_notification_reads WHERE user_id = ? LIMIT 1');
    if ($stmtLast) {
        $stmtLast->bind_param('i', $userId);
        $stmtLast->execute();
        $resLast = $stmtLast->get_result();
        if ($resLast && ($row = $resLast->fetch_assoc())) {
            $lastSeen = $row['last_seen_at'] ?? null;
        }
        $stmtLast->close();
    }
    if (!$lastSeen) {
        // If never seen before, only consider the KasperMod TTL window.
        $lastSeen = date('Y-m-d H:i:s', time() - KASPERMOD_POST_TTL_SECONDS);
    }

    // New posts from other users since last seen (active only)
    $sqlPosts = "
        SELECT COUNT(*) AS post_cnt
        FROM kasper_posts p
        WHERE p.user_id <> ?
          AND p.deleted_at IS NULL
          AND p.expires_at > NOW()
          AND p.created_at > ?
    ";
    $stmtP = $conn->prepare($sqlPosts);
    if ($stmtP) {
        $stmtP->bind_param('is', $userId, $lastSeen);
        $stmtP->execute();
        $resP = $stmtP->get_result();
        if ($resP && ($row = $resP->fetch_assoc())) {
            $out['post'] = (int)($row['post_cnt'] ?? 0);
        }
        $stmtP->close();
    }

    // Reactions on current user's active posts since last seen.
    $sqlReactions = "
        SELECT
            SUM(CASE WHEN r.reaction = 'like' THEN 1 ELSE 0 END) AS like_cnt,
            SUM(CASE WHEN r.reaction = 'dislike' THEN 1 ELSE 0 END) AS dislike_cnt
        FROM kasper_post_reactions r
        JOIN kasper_posts p ON p.id = r.post_id
        WHERE p.user_id = ?
          AND p.deleted_at IS NULL
          AND p.expires_at > NOW()
          AND r.user_id <> ?
          AND r.created_at > ?
    ";
    $stmtR = $conn->prepare($sqlReactions);
    if ($stmtR) {
        $stmtR->bind_param('iis', $userId, $userId, $lastSeen);
        $stmtR->execute();
        $resR = $stmtR->get_result();
        if ($resR && ($row = $resR->fetch_assoc())) {
            $out['like'] = (int)($row['like_cnt'] ?? 0);
            $out['dislike'] = (int)($row['dislike_cnt'] ?? 0);
        }
        $stmtR->close();
    }

    $sqlComments = "
        SELECT COUNT(*) AS comment_cnt
        FROM kasper_post_comments c
        JOIN kasper_posts p ON p.id = c.post_id
        WHERE p.user_id = ?
          AND p.deleted_at IS NULL
          AND p.expires_at > NOW()
          AND c.deleted_at IS NULL
          AND c.user_id <> ?
          AND c.created_at > ?
    ";
    $stmtC = $conn->prepare($sqlComments);
    if ($stmtC) {
        $stmtC->bind_param('iis', $userId, $userId, $lastSeen);
        $stmtC->execute();
        $resC = $stmtC->get_result();
        if ($resC && ($row = $resC->fetch_assoc())) {
            $out['comment'] = (int)($row['comment_cnt'] ?? 0);
        }
        $stmtC->close();
    }

    return $out;
}
