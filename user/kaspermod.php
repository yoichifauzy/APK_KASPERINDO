<?php
require_once '../config/cek_login.php';
otorisasi(['user']);

include '../config/database.php';
/** @var mysqli $conn */
require_once __DIR__ . '/../kaspermod/lib.php';

$currentUserId = kaspermod_session_user_id();
$role = $_SESSION['role'] ?? 'user';

// Mark KasperMod notifications as seen when opening the feed
if (isset($conn)) {
    kaspermod_mark_notifications_seen($conn, $currentUserId);
}

$posts = [];
$sqlPosts = "
    SELECT
        p.id,
        p.user_id,
        p.content,
        p.image_path,
        p.created_at,
        p.expires_at,
        COALESCE(u.nama_lengkap, u.username) AS author_name,
        u.profile_picture,
        COALESCE(r_like.cnt, 0) AS like_count,
        COALESCE(r_dislike.cnt, 0) AS dislike_count,
        ur.reaction AS my_reaction,
        COALESCE(cc.cnt, 0) AS comment_count
    FROM kasper_posts p
    JOIN user u ON u.id_user = p.user_id
    LEFT JOIN (SELECT post_id, COUNT(*) cnt FROM kasper_post_reactions WHERE reaction='like' GROUP BY post_id) r_like ON r_like.post_id = p.id
    LEFT JOIN (SELECT post_id, COUNT(*) cnt FROM kasper_post_reactions WHERE reaction='dislike' GROUP BY post_id) r_dislike ON r_dislike.post_id = p.id
    LEFT JOIN kasper_post_reactions ur ON ur.post_id = p.id AND ur.user_id = ?
    LEFT JOIN (SELECT post_id, COUNT(*) cnt FROM kasper_post_comments WHERE deleted_at IS NULL GROUP BY post_id) cc ON cc.post_id = p.id
    WHERE p.deleted_at IS NULL AND p.expires_at > NOW()
    ORDER BY p.created_at DESC
    LIMIT 50
";
$stmt = $conn->prepare($sqlPosts);
$stmt->bind_param('i', $currentUserId);
$stmt->execute();
$res = $stmt->get_result();
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $posts[] = $row;
    }
}
$stmt->close();

$commentsByPost = [];
if (!empty($posts)) {
    $postIds = array_map(fn($p) => (int)$p['id'], $posts);
    $placeholders = implode(',', array_fill(0, count($postIds), '?'));
    $types = str_repeat('i', count($postIds));

    $sql = "SELECT c.id, c.post_id, c.user_id, c.comment, c.created_at, COALESCE(u.nama_lengkap, u.username) AS author_name
			FROM kasper_post_comments c
			JOIN user u ON u.id_user = c.user_id
			WHERE c.deleted_at IS NULL AND c.post_id IN ($placeholders)
			ORDER BY c.created_at ASC";
    $stmtC = $conn->prepare($sql);
    $stmtC->bind_param($types, ...$postIds);
    $stmtC->execute();
    $resC = $stmtC->get_result();
    if ($resC) {
        while ($row = $resC->fetch_assoc()) {
            $pid = (int)$row['post_id'];
            if (!isset($commentsByPost[$pid])) $commentsByPost[$pid] = [];
            $commentsByPost[$pid][] = $row;
        }
    }
    $stmtC->close();
}

function kaspermod_badge_class($hours)
{
    if ($hours >= 12) return 'bg-success';
    if ($hours >= 6) return 'bg-primary';
    if ($hours >= 3) return 'bg-warning text-dark';
    return 'bg-danger';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>KasperMod - Media Sosial</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="../assets/img/kaiadmin/favicon.ico" type="image/x-icon" />

    <script src="../assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: {
                families: ["Public Sans:300,400,500,600,700"]
            },
            custom: {
                families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                urls: ["../assets/css/fonts.min.css"],
            },
            active: function() {
                sessionStorage.fonts = true;
            },
        });
    </script>

    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assets/css/plugins.min.css" />
    <link rel="stylesheet" href="../assets/css/kaiadmin.min.css" />
    <style>
        .post-image {
            max-height: 420px;
            object-fit: cover;
            width: 100%;
        }

        .post-meta {
            font-size: 12px;
            color: #6b7280;
        }

        .post-actions .btn {
            border-radius: 999px;
        }

        .comment-item {
            border-left: 3px solid rgba(23, 125, 255, 0.2);
            padding-left: 10px;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <?php include 'layout_user/sidebar.php'; ?>

        <div class="main-panel">
            <div class="main-header">
                <div class="main-header-logo">
                    <div class="logo-header" data-background-color="dark">
                        <a href="index.html" class="logo"><img src="../assets/img/kasper.svg" alt="navbar brand" class="navbar-brand" height="20" /></a>
                    </div>
                </div>
                <?php include 'layout_user/navbar.php'; ?>
            </div>

            <div class="container">
                <div class="page-inner">
                    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                        <div>
                            <h3 class="fw-bold mb-1">KasperMod</h3>
                            <div class="text-muted">Postingan berlaku 24 jam (badge turun tiap 3 jam).</div>
                        </div>
                    </div>

                    <?php if (!empty($_GET['status'])): ?>
                        <div class="alert alert-<?php echo ($_GET['status'] === 'error') ? 'danger' : 'success'; ?>">
                            <?php echo htmlspecialchars($_GET['message'] ?? (($_GET['status'] === 'error') ? 'Terjadi kesalahan.' : 'Berhasil.')); ?>
                        </div>
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-lg-8">
                            <div class="d-flex align-items-center mb-3">
                                <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#modalCreatePost">
                                    <i class="fas fa-plus me-1"></i> Buat Postingan
                                </button>
                                <div class="ms-auto text-muted small">Postingan otomatis hilang 24 jam</div>
                            </div>

                            <div class="modal fade" id="modalCreatePost" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">
                                        <form action="../kaspermod/post_create.php" method="POST" enctype="multipart/form-data" id="formCreatePost">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Buat Postingan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Teks</label>
                                                    <textarea name="content" class="form-control" rows="4" placeholder="Tulis sesuatu... (opsional jika upload gambar)"></textarea>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label">Gambar (opsional)</label>
                                                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp" capture="environment" class="form-control js-image-input" data-preview-target="#create-image-preview" />
                                                </div>
                                                <img id="create-image-preview" src="" alt="Preview gambar" class="img-fluid rounded d-none mt-2" style="max-height:220px; object-fit:cover;" />
                                                <div class="small text-muted">Tip: gunakan foto struk / bukti atau teks singkat seperti “ingat bayar kas”.</div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-paper-plane me-1"></i> Posting
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <?php if (empty($posts)): ?>
                                <div class="card">
                                    <div class="card-body text-center text-muted p-5">
                                        Belum ada postingan aktif.
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php foreach ($posts as $p):
                                $postId = (int)$p['id'];
                                $expiresTs = strtotime($p['expires_at']);
                                $badgeHours = kaspermod_badge_hours_remaining($p['expires_at']);
                                $badgeClass = kaspermod_badge_class($badgeHours);
                                $authorPic = '../upload/profile/' . (!empty($p['profile_picture']) ? $p['profile_picture'] : 'default.png');
                                $canEdit = kaspermod_can_edit_post($role, $currentUserId, $p['user_id']);
                                $canDelete = kaspermod_can_delete_post($role, $currentUserId, $p['user_id']);
                                $myReaction = $p['my_reaction'] ?? '';
                                $comments = $commentsByPost[$postId] ?? [];
                            ?>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm">
                                                <img src="<?php echo htmlspecialchars($authorPic); ?>" alt="avatar" class="avatar-img rounded-circle" />
                                            </div>
                                            <div class="ms-2">
                                                <div class="fw-bold"><?php echo htmlspecialchars($p['author_name']); ?></div>
                                                <div class="post-meta">
                                                    <?php echo date('d M Y H:i', strtotime($p['created_at'])); ?>
                                                </div>
                                            </div>
                                            <div class="ms-auto d-flex align-items-center gap-2">
                                                <span class="badge <?php echo $badgeClass; ?> kasper-expiry-badge" data-expires-at="<?php echo (int)$expiresTs; ?>">
                                                    Sisa <?php echo (int)$badgeHours; ?> jam
                                                </span>
                                                <?php if ($canEdit): ?>
                                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEdit-<?php echo $postId; ?>">
                                                        <i class="fas fa-edit me-1"></i>Edit
                                                    </button>
                                                <?php endif; ?>
                                                <?php if ($canDelete): ?>
                                                    <form action="../kaspermod/post_delete.php" method="POST" class="d-inline js-delete-post">
                                                        <input type="hidden" name="post_id" value="<?php echo $postId; ?>" />
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            <i class="fas fa-trash me-1"></i>Hapus
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <?php if (!empty($p['content'])): ?>
                                            <div class="mt-3" style="white-space:pre-wrap;"><?php echo htmlspecialchars($p['content']); ?></div>
                                        <?php endif; ?>

                                        <?php if (!empty($p['image_path'])): ?>
                                            <div class="mt-3">
                                                <img class="post-image rounded" src="../upload/kaspermod/<?php echo htmlspecialchars($p['image_path']); ?>" alt="post image" />
                                            </div>
                                        <?php endif; ?>

                                        <div class="mt-3 d-flex align-items-center gap-2 flex-wrap post-actions">
                                            <form action="../kaspermod/react.php" method="POST" class="d-inline js-react-form" data-post-id="<?php echo $postId; ?>" data-reaction="like">
                                                <input type="hidden" name="post_id" value="<?php echo $postId; ?>" />
                                                <input type="hidden" name="reaction" value="like" />
                                                <input type="hidden" name="ajax" value="1" />
                                                <button type="submit" class="btn btn-sm js-like-btn <?php echo ($myReaction === 'like') ? 'btn-primary' : 'btn-outline-primary'; ?>" data-post-id="<?php echo $postId; ?>">
                                                    <i class="far fa-thumbs-up me-1"></i> Like (<span class="js-like-count" data-post-id="<?php echo $postId; ?>"><?php echo (int)$p['like_count']; ?></span>)
                                                </button>
                                            </form>
                                            <form action="../kaspermod/react.php" method="POST" class="d-inline js-react-form" data-post-id="<?php echo $postId; ?>" data-reaction="dislike">
                                                <input type="hidden" name="post_id" value="<?php echo $postId; ?>" />
                                                <input type="hidden" name="reaction" value="dislike" />
                                                <input type="hidden" name="ajax" value="1" />
                                                <button type="submit" class="btn btn-sm js-dislike-btn <?php echo ($myReaction === 'dislike') ? 'btn-danger' : 'btn-outline-danger'; ?>" data-post-id="<?php echo $postId; ?>">
                                                    <i class="far fa-thumbs-down me-1"></i> Dislike (<span class="js-dislike-count" data-post-id="<?php echo $postId; ?>"><?php echo (int)$p['dislike_count']; ?></span>)
                                                </button>
                                            </form>

                                            <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#comments-<?php echo $postId; ?>">
                                                <i class="far fa-comment-dots me-1"></i> Komentar (<?php echo (int)$p['comment_count']; ?>)
                                            </button>
                                        </div>

                                        <?php if ($canEdit): ?>
                                            <div class="modal fade" id="modalEdit-<?php echo $postId; ?>" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <form action="../kaspermod/post_update.php" method="POST" enctype="multipart/form-data" class="js-edit-post-form">
                                                            <input type="hidden" name="post_id" value="<?php echo $postId; ?>" />
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Edit Postingan</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Teks</label>
                                                                    <textarea name="content" class="form-control" rows="4"><?php echo htmlspecialchars($p['content'] ?? ''); ?></textarea>
                                                                </div>
                                                                <div class="mb-2">
                                                                    <label class="form-label">Ganti gambar (opsional)</label>
                                                                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp" capture="environment" class="form-control js-image-input" data-preview-target="#edit-image-preview-<?php echo $postId; ?>" />
                                                                </div>
                                                                <img id="edit-image-preview-<?php echo $postId; ?>" src="" alt="Preview gambar" class="img-fluid rounded d-none mt-2" style="max-height:220px; object-fit:cover;" />
                                                                <div class="small text-muted">Jika upload gambar baru, gambar lama diganti.</div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-primary">Simpan</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?>

                                        <div class="collapse mt-3" id="comments-<?php echo $postId; ?>">
                                            <div class="border rounded p-3">
                                                <div class="fw-bold mb-2">Komentar</div>

                                                <?php if (empty($comments)): ?>
                                                    <div class="text-muted">Belum ada komentar.</div>
                                                <?php else: ?>
                                                    <div class="d-flex flex-column gap-2">
                                                        <?php foreach ($comments as $c): ?>
                                                            <div class="comment-item">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="fw-bold"><?php echo htmlspecialchars($c['author_name']); ?></div>
                                                                    <div class="ms-2 text-muted small"><?php echo date('d M Y H:i', strtotime($c['created_at'])); ?></div>
                                                                    <?php if ((int)$c['user_id'] === $currentUserId): ?>
                                                                        <form action="../kaspermod/comment_delete.php" method="POST" class="ms-auto js-delete-comment">
                                                                            <input type="hidden" name="comment_id" value="<?php echo (int)$c['id']; ?>" />
                                                                            <button type="submit" class="btn btn-xs btn-light text-danger">Hapus</button>
                                                                        </form>
                                                                    <?php endif; ?>
                                                                </div>
                                                                <div style="white-space:pre-wrap;" class="mt-1"><?php echo htmlspecialchars($c['comment']); ?></div>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php endif; ?>

                                                <form action="../kaspermod/comment_add.php" method="POST" class="mt-3">
                                                    <input type="hidden" name="post_id" value="<?php echo $postId; ?>" />
                                                    <div class="input-group">
                                                        <input type="text" name="comment" class="form-control" placeholder="Tulis komentar..." required />
                                                        <button class="btn btn-primary" type="submit">Kirim</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="col-lg-4">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Aturan</h4>
                                </div>
                                <div class="card-body">
                                    <ul class="mb-0">
                                        <li>Postingan otomatis kadaluarsa setelah 24 jam.</li>
                                        <li>Badge turun per 3 jam (24, 21, 18, ...).</li>
                                        <li>Semua role bisa melihat postingan aktif.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php include 'layout_user/footer.php'; ?>
        </div>
    </div>

    <script src="../assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="../assets/js/core/popper.min.js"></script>
    <script src="../assets/js/core/bootstrap.min.js"></script>
    <script src="../assets/js/plugin/sweetalert/sweetalert.min.js"></script>
    <script src="../assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
    <script src="../assets/js/kaiadmin.min.js"></script>

    <script>
        (function() {
            function badgeHoursRemaining(expiresAtSeconds) {
                var now = Math.floor(Date.now() / 1000);
                var remaining = expiresAtSeconds - now;
                if (remaining <= 0) return 0;
                var step = 3 * 60 * 60;
                var bucket = Math.ceil(remaining / step) * step;
                var hours = Math.round(bucket / 3600);
                if (hours > 24) hours = 24;
                return hours;
            }

            function badgeClass(hours) {
                if (hours >= 12) return 'bg-success';
                if (hours >= 6) return 'bg-primary';
                if (hours >= 3) return 'bg-warning text-dark';
                return 'bg-danger';
            }

            function updateBadges() {
                document.querySelectorAll('.kasper-expiry-badge').forEach(function(el) {
                    var ts = parseInt(el.getAttribute('data-expires-at') || '0', 10);
                    if (!ts) return;
                    var hours = badgeHoursRemaining(ts);
                    el.textContent = hours > 0 ? ('Sisa ' + hours + ' jam') : 'Kadaluarsa';

                    // reset class
                    el.classList.remove('bg-success', 'bg-primary', 'bg-warning', 'text-dark', 'bg-danger');
                    var cls = badgeClass(hours);
                    cls.split(' ').forEach(function(c) {
                        if (c) el.classList.add(c);
                    });
                });
            }

            updateBadges();
            setInterval(updateBadges, 60 * 1000);
        })();
    </script>

    <script>
        (function() {
            function swalConfirm(opts) {
                if (window.swal) return swal(opts);
                var ok = confirm(opts && opts.text ? opts.text : 'Lanjutkan?');
                return Promise.resolve(ok);
            }

            // Delete post via SweetAlert
            document.querySelectorAll('form.js-delete-post').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    swalConfirm({
                        title: 'Hapus postingan?',
                        text: 'Postingan akan dihapus dari KasperMod.',
                        icon: 'warning',
                        buttons: {
                            cancel: {
                                text: 'Batal',
                                visible: true
                            },
                            confirm: {
                                text: 'Hapus',
                                closeModal: true
                            }
                        },
                        dangerMode: true
                    }).then(function(willDelete) {
                        if (willDelete) form.submit();
                    });
                });
            });

            // Delete comment via SweetAlert
            document.querySelectorAll('form.js-delete-comment').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    swalConfirm({
                        title: 'Hapus komentar?',
                        text: 'Komentar akan dihapus.',
                        icon: 'warning',
                        buttons: {
                            cancel: {
                                text: 'Batal',
                                visible: true
                            },
                            confirm: {
                                text: 'Hapus',
                                closeModal: true
                            }
                        },
                        dangerMode: true
                    }).then(function(ok) {
                        if (ok) form.submit();
                    });
                });
            });

            // Confirm edit submit
            document.querySelectorAll('form.js-edit-post-form').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    swalConfirm({
                        title: 'Simpan perubahan?',
                        text: 'Perubahan postingan akan disimpan.',
                        icon: 'info',
                        buttons: {
                            cancel: {
                                text: 'Batal',
                                visible: true
                            },
                            confirm: {
                                text: 'Simpan',
                                closeModal: true
                            }
                        }
                    }).then(function(ok) {
                        if (ok) form.submit();
                    });
                });
            });

            // AJAX react (like/dislike) without refresh
            function setReactUI(postId, myReaction, likeCount, dislikeCount) {
                var likeSpan = document.querySelector('.js-like-count[data-post-id="' + postId + '"]');
                var dislikeSpan = document.querySelector('.js-dislike-count[data-post-id="' + postId + '"]');
                if (likeSpan) likeSpan.textContent = String(likeCount);
                if (dislikeSpan) dislikeSpan.textContent = String(dislikeCount);

                var likeBtn = document.querySelector('.js-like-btn[data-post-id="' + postId + '"]');
                var dislikeBtn = document.querySelector('.js-dislike-btn[data-post-id="' + postId + '"]');
                if (likeBtn) {
                    likeBtn.classList.remove('btn-primary', 'btn-outline-primary');
                    likeBtn.classList.add(myReaction === 'like' ? 'btn-primary' : 'btn-outline-primary');
                }
                if (dislikeBtn) {
                    dislikeBtn.classList.remove('btn-danger', 'btn-outline-danger');
                    dislikeBtn.classList.add(myReaction === 'dislike' ? 'btn-danger' : 'btn-outline-danger');
                }
            }

            document.querySelectorAll('form.js-react-form').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    var postId = form.getAttribute('data-post-id');
                    var submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) submitBtn.disabled = true;

                    var fd = new FormData(form);
                    fetch(form.action, {
                        method: 'POST',
                        body: fd,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    }).then(function(r) {
                        return r.json();
                    }).then(function(data) {
                        if (!data || !data.ok) throw new Error((data && data.message) ? data.message : 'Gagal memproses reaksi');
                        setReactUI(String(data.post_id), data.my_reaction, data.like_count, data.dislike_count);
                    }).catch(function(err) {
                        if (window.swal) {
                            swal('Gagal', err.message || 'Terjadi kesalahan', 'error');
                        } else {
                            alert(err.message || 'Terjadi kesalahan');
                        }
                    }).finally(function() {
                        if (submitBtn) submitBtn.disabled = false;
                    });
                });
            });

            function bindImagePreview() {
                var inputs = document.querySelectorAll('.js-image-input');
                inputs.forEach(function(input) {
                    input.addEventListener('change', function() {
                        var file = input.files && input.files[0] ? input.files[0] : null;
                        var previewSelector = input.getAttribute('data-preview-target');
                        var previewEl = previewSelector ? document.querySelector(previewSelector) : null;

                        if (!file) {
                            if (previewEl) {
                                previewEl.src = '';
                                previewEl.classList.add('d-none');
                            }
                            return;
                        }

                        var allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
                        if (allowedTypes.indexOf(file.type) === -1) {
                            input.value = '';
                            if (previewEl) {
                                previewEl.src = '';
                                previewEl.classList.add('d-none');
                            }
                            var msg = 'Format gambar belum didukung. Gunakan JPG, PNG, atau WebP.\nJika dari kamera iPhone, ubah format ke Most Compatible (JPG).';
                            if (window.swal) {
                                swal('Format tidak didukung', msg, 'warning');
                            } else {
                                alert(msg);
                            }
                            return;
                        }

                        if (previewEl) {
                            var reader = new FileReader();
                            reader.onload = function(e) {
                                previewEl.src = e.target.result;
                                previewEl.classList.remove('d-none');
                            };
                            reader.readAsDataURL(file);
                        }
                    });
                });
            }

            bindImagePreview();
        })();
    </script>
</body>

</html>