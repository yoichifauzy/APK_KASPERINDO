<?php
require_once '../config/cek_login.php';
otorisasi(['user']);

include '../config/database.php';
/** @var mysqli $conn */
if (!isset($conn) || !@mysqli_ping($conn)) {
    header('Location: storyprog.php?status=error&message=' . urlencode('Koneksi database tidak tersedia.'));
    exit;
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
    header('Location: storyprog.php?status=error&message=' . urlencode('StoryProg belum aktif. Jalankan migrasi 20260211_create_storyprog_tables.sql'));
    exit;
}

$currentUserId = (int)($_SESSION['id_user'] ?? 0);
if ($currentUserId <= 0) {
    header('Location: storyprog.php?status=error&message=' . urlencode('Session user tidak valid.'));
    exit;
}

$caption = trim((string)($_POST['caption'] ?? ''));
$caption = mb_substr($caption, 0, 280);

$hasUpload = isset($_FILES['story_media']) && ($_FILES['story_media']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;

if (!$hasUpload && $caption === '') {
    header('Location: storyprog.php?status=error&message=' . urlencode('Isi teks story atau upload foto.'));
    exit;
}

$mediaType = $hasUpload ? 'image' : 'text';
$relPath = '';
$destPath = null;

if ($hasUpload) {
    $f = $_FILES['story_media'];
    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        header('Location: storyprog.php?status=error&message=' . urlencode('Gagal upload file.'));
        exit;
    }

    $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        header('Location: storyprog.php?status=error&message=' . urlencode('Ekstensi tidak didukung. Gunakan JPG/PNG/WebP.'));
        exit;
    }

    if ($f['size'] > (5 * 1024 * 1024)) {
        header('Location: storyprog.php?status=error&message=' . urlencode('Ukuran file maksimal 5MB.'));
        exit;
    }

    $destDir = __DIR__ . '/../upload/storyprog';
    if (!is_dir($destDir)) {
        @mkdir($destDir, 0755, true);
    }

    $stamp = date('Ymd_His');
    $rand = bin2hex(random_bytes(6));
    $filename = 'story_' . $currentUserId . '_' . $stamp . '_' . $rand . '.' . $ext;
    $destPath = rtrim($destDir, '/\\') . DIRECTORY_SEPARATOR . $filename;

    if (!is_uploaded_file($f['tmp_name']) || !move_uploaded_file($f['tmp_name'], $destPath)) {
        header('Location: storyprog.php?status=error&message=' . urlencode('Gagal menyimpan file story.'));
        exit;
    }

    $relPath = 'upload/storyprog/' . $filename;
}

// Prevent duplicate rapid stories (same user/type/caption in 15 seconds)
$stmtDup = $conn->prepare("SELECT id FROM storyprog_stories WHERE user_id = ? AND media_type = ? AND IFNULL(caption, '') = ? AND created_at >= DATE_SUB(NOW(), INTERVAL 15 SECOND) AND deleted_at IS NULL LIMIT 1");
if ($stmtDup) {
    $stmtDup->bind_param('iss', $currentUserId, $mediaType, $caption);
    $stmtDup->execute();
    $stmtDup->store_result();
    $isDup = $stmtDup->num_rows > 0;
    $stmtDup->close();
    if ($isDup) {
        if ($destPath && is_file($destPath)) {
            @unlink($destPath);
        }
        header('Location: storyprog.php?status=error&message=' . urlencode('Story duplikat terdeteksi. Coba beberapa detik lagi.'));
        exit;
    }
}

// Insert story (expires in 24 hours)
$stmt = $conn->prepare("INSERT INTO storyprog_stories (user_id, media_path, media_type, caption, created_at, expires_at) VALUES (?, ?, ?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 24 HOUR))");
if (!$stmt) {
    if ($destPath && is_file($destPath)) {
        @unlink($destPath);
    }
    header('Location: storyprog.php?status=error&message=' . urlencode('Gagal menyiapkan query.'));
    exit;
}

$stmt->bind_param('isss', $currentUserId, $relPath, $mediaType, $caption);
if (!$stmt->execute()) {
    $stmt->close();
    if ($destPath && is_file($destPath)) {
        @unlink($destPath);
    }
    header('Location: storyprog.php?status=error&message=' . urlencode('Gagal menyimpan story ke database.'));
    exit;
}
$stmt->close();

header('Location: storyprog.php?status=success&message=' . urlencode('Story berhasil dibuat. Berlaku 24 jam.'));
exit;
