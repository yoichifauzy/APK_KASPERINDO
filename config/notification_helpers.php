<?php

function notif_table_exists(mysqli $conn, string $tableName): bool
{
    $tableName = trim($tableName);
    if ($tableName === '') return false;

    $dbRes = $conn->query('SELECT DATABASE() AS db');
    $dbRow = $dbRes ? $dbRes->fetch_assoc() : null;
    $db = $dbRow['db'] ?? null;
    if (!$db) return false;

    $stmt = $conn->prepare('SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? LIMIT 1');
    if (!$stmt) return false;
    $stmt->bind_param('ss', $db, $tableName);
    $stmt->execute();
    $res = $stmt->get_result();
    $exists = $res && $res->num_rows > 0;
    $stmt->close();
    return $exists;
}

function notif_get_unread_announcements_count(mysqli $conn, int $userId): int
{
    if ($userId <= 0) return 0;
    if (!notif_table_exists($conn, 'announcement_reads')) return 0;

    $lastSeen = null;
    $stmt = $conn->prepare('SELECT last_seen_at FROM announcement_reads WHERE user_id = ? LIMIT 1');
    if ($stmt) {
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && ($row = $res->fetch_assoc())) {
            $lastSeen = $row['last_seen_at'] ?? null;
        }
        $stmt->close();
    }

    if (!$lastSeen) {
        $rc = $conn->query('SELECT COUNT(*) AS cnt FROM announcements');
        if ($rc && ($row = $rc->fetch_assoc())) return (int)($row['cnt'] ?? 0);
        return 0;
    }

    $stmt2 = $conn->prepare('SELECT COUNT(*) AS cnt FROM announcements WHERE tanggal_posting > ?');
    if (!$stmt2) return 0;
    $stmt2->bind_param('s', $lastSeen);
    $stmt2->execute();
    $res2 = $stmt2->get_result();
    $cnt = 0;
    if ($res2 && ($row2 = $res2->fetch_assoc())) $cnt = (int)($row2['cnt'] ?? 0);
    $stmt2->close();
    return $cnt;
}

function notif_mark_announcements_seen(mysqli $conn, int $userId): void
{
    if ($userId <= 0) return;
    if (!notif_table_exists($conn, 'announcement_reads')) return;

    $stmt = $conn->prepare('INSERT INTO announcement_reads (user_id, last_seen_at) VALUES (?, NOW()) ON DUPLICATE KEY UPDATE last_seen_at = NOW()');
    if (!$stmt) return;
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $stmt->close();
}

function notif_get_forum_unread_chat_count(mysqli $conn, int $userId): int
{
    if ($userId <= 0) return 0;

    // Preferred behavior: use explicit read markers per (user, topic).
    // Falls back to legacy behavior (last message time) if table doesn't exist.
    if (notif_table_exists($conn, 'forum_topic_reads')) {
        $sql = "
            SELECT COUNT(*) AS unread_count
            FROM chat c
            JOIN (SELECT DISTINCT topic_id FROM chat WHERE id_user = ?) mt ON mt.topic_id = c.topic_id
            LEFT JOIN forum_topic_reads fr ON fr.user_id = ? AND fr.topic_id = c.topic_id
            LEFT JOIN (SELECT topic_id, MAX(waktu) AS last_my_time FROM chat WHERE id_user = ? GROUP BY topic_id) my ON my.topic_id = c.topic_id
            WHERE c.id_user <> ?
              AND c.waktu > GREATEST(
                COALESCE(fr.last_seen_at, '1970-01-01 00:00:00'),
                COALESCE(my.last_my_time, '1970-01-01 00:00:00')
              )
        ";
        $stmt = $conn->prepare($sql);
        if (!$stmt) return 0;
        $stmt->bind_param('iiii', $userId, $userId, $userId, $userId);
        $stmt->execute();
        $res = $stmt->get_result();
        $cnt = 0;
        if ($res && ($row = $res->fetch_assoc())) $cnt = (int)($row['unread_count'] ?? 0);
        $stmt->close();
        return $cnt;
    }

    // Only count chats in topics the user has participated in.
    $sql = "
        SELECT COUNT(*) AS unread_count
        FROM chat c
        JOIN (SELECT DISTINCT topic_id FROM chat WHERE id_user = ?) mt ON mt.topic_id = c.topic_id
        LEFT JOIN (SELECT topic_id, MAX(waktu) AS last_my_time FROM chat WHERE id_user = ? GROUP BY topic_id) my ON my.topic_id = c.topic_id
        WHERE c.id_user <> ?
          AND c.waktu > COALESCE(my.last_my_time, '1970-01-01 00:00:00')
    ";

    $stmt = $conn->prepare($sql);
    if (!$stmt) return 0;
    $stmt->bind_param('iii', $userId, $userId, $userId);
    $stmt->execute();
    $res = $stmt->get_result();
    $cnt = 0;
    if ($res && ($row = $res->fetch_assoc())) $cnt = (int)($row['unread_count'] ?? 0);
    $stmt->close();
    return $cnt;
}

function notif_mark_forum_topic_seen(mysqli $conn, int $userId, int $topicId): void
{
    if ($userId <= 0 || $topicId <= 0) return;
    if (!notif_table_exists($conn, 'forum_topic_reads')) return;

    $stmt = $conn->prepare('INSERT INTO forum_topic_reads (user_id, topic_id, last_seen_at) VALUES (?, ?, NOW()) ON DUPLICATE KEY UPDATE last_seen_at = NOW()');
    if (!$stmt) return;
    $stmt->bind_param('ii', $userId, $topicId);
    $stmt->execute();
    $stmt->close();
}
