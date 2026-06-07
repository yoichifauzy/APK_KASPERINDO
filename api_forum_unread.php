<?php
require_once __DIR__ . '/config/cek_login.php';
otorisasi(['admin', 'operator', 'user']);
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/config/database.php';
/** @var mysqli $conn */
require_once __DIR__ . '/config/notification_helpers.php';
require_once __DIR__ . '/kaspermod/lib.php';

$userId = kaspermod_session_user_id();
if ($userId <= 0 || !isset($conn)) {
    echo json_encode(['ok' => false, 'unread_count' => 0]);
    exit;
}

$unread = notif_get_forum_unread_chat_count($conn, (int)$userId);
echo json_encode(['ok' => true, 'unread_count' => (int)$unread]);
exit;
