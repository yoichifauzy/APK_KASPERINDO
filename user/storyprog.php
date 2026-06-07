<?php
require_once '../config/cek_login.php';
otorisasi(['user']);

include '../config/database.php';
/** @var mysqli $conn */
$storyprog_ready = false;
if (isset($conn) && @mysqli_ping($conn)) {
    $chk = $conn->prepare("SELECT COUNT(*) AS cnt FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name IN ('storyprog_stories','storyprog_views')");
    if ($chk) {
        $chk->execute();
        $row = $chk->get_result()->fetch_assoc();
        $storyprog_ready = ((int)($row['cnt'] ?? 0) >= 2);
        $chk->close();
    }

    // Optional: quick cleanup without API (best-effort)
    if ($storyprog_ready) {
        @mysqli_query($conn, "DELETE FROM storyprog_stories WHERE deleted_at IS NULL AND expires_at <= NOW()");
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>StoryProg - Stories</title>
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
    <link rel="stylesheet" href="../assets/css/hide-branding.css" />
    <link rel="stylesheet" href="../assets/css/storyprog.css" />
</head>

<body>
    <div class="wrapper">
        <?php include 'layout_user/sidebar.php'; ?>

        <div class="main-panel">
            <div class="main-header">
                <div class="main-header-logo">
                    <div class="logo-header" data-background-color="dark">
                        <a href="#" class="logo"><img src="../assets/img/kasper.svg" alt="navbar brand" class="navbar-brand" height="20" /></a>
                    </div>
                </div>
                <?php include 'layout_user/navbar.php'; ?>
            </div>

            <div class="container">
                <div class="page-inner">
                    <div class="d-flex align-items-start align-items-md-center flex-column flex-md-row pt-2 pb-4">
                        <div>
                            <h3 class="fw-bold mb-1">StoryProg</h3>
                            <div class="text-muted">Story tampil 10 detik saat dibuka dan otomatis hilang setelah 24 jam.</div>
                        </div>
                        <div class="ms-md-auto mt-3 mt-md-0">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreateStory">
                                <i class="fas fa-plus me-1"></i> Buat Story
                            </button>
                        </div>
                    </div>

                    <?php if (!empty($_GET['status'])): ?>
                        <div class="alert alert-<?php echo (($_GET['status'] ?? '') === 'error') ? 'danger' : 'success'; ?>">
                            <?php echo htmlspecialchars($_GET['message'] ?? ''); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!$storyprog_ready): ?>
                        <div class="alert alert-warning">
                            StoryProg belum aktif karena tabel database belum dibuat.
                            Jalankan migrasi <strong>db_migrations/20260211_create_storyprog_tables.sql</strong> terlebih dahulu.
                        </div>
                    <?php endif; ?>

                    <div class="card storyprog-card mb-3">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <div class="fw-semibold">Stories</div>
                                <div class="ms-auto small text-muted">Klik avatar untuk melihat (10 detik/story)</div>
                            </div>
                            <div id="storyBar" class="storyprog-bar">
                                <div class="text-muted small">Memuat story...</div>
                            </div>
                        </div>
                    </div>

                    <!-- Create Story Modal -->
                    <div class="modal fade" id="modalCreateStory" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <form action="action_storyprog_create.php" method="POST" enctype="multipart/form-data" id="storyCreateForm">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Buat Story (24 jam)</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Foto Story (opsional)</label>
                                            <input type="file" name="story_media" accept="image/*" class="form-control" />
                                            <div class="small text-muted mt-1">Boleh kosong jika hanya ingin story teks. Max 5MB.</div>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label">Teks Story</label>
                                            <textarea name="caption" id="storyCaption" class="form-control" rows="3" maxlength="280" placeholder="Tulis cerita singkat... (boleh tanpa foto)"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary" id="storySubmitBtn">
                                            <i class="fas fa-paper-plane me-1"></i> Upload
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Viewer Modal -->
                    <div class="modal fade storyprog-viewer" id="modalStoryViewer" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content bg-dark text-white">
                                <div class="storyprog-progress" id="viewerProgress"></div>
                                <div class="storyprog-viewer-top">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="storyprog-ring" style="width:42px;height:42px;padding:2px;background:conic-gradient(from 180deg,#7c3aed,#ec4899,#f59e0b,#22c55e,#177dff,#7c3aed)">
                                            <img id="viewerAvatar" class="storyprog-avatar-img" src="../upload/profile/default.png" alt="avatar" />
                                        </div>
                                        <div>
                                            <div id="viewerName" class="fw-semibold" style="line-height:1.1">User</div>
                                            <div id="viewerExpire" class="small text-muted" style="font-size:12px">Sisa waktu: -</div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <button type="button" class="btn btn-sm btn-outline-light" id="btnPrevStory"><i class="fas fa-chevron-left"></i></button>
                                        <button type="button" class="btn btn-sm btn-outline-light" id="btnNextStory"><i class="fas fa-chevron-right"></i></button>
                                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal"><i class="fas fa-times"></i></button>
                                    </div>
                                </div>
                                <div class="storyprog-viewer-body">
                                    <div class="storyprog-tapzone storyprog-tapzone-left" id="tapPrev" aria-hidden="true"></div>
                                    <div class="storyprog-tapzone storyprog-tapzone-right" id="tapNext" aria-hidden="true"></div>
                                    <img id="viewerMedia" class="storyprog-viewer-media" src="" alt="story" />
                                    <div id="viewerTextStory" class="storyprog-viewer-text" style="display:none;"></div>
                                </div>
                                <div id="viewerCaption" class="storyprog-viewer-caption"></div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <?php include 'layout_user/footer.php'; ?>
        </div>
    </div>

    <script>
        (function() {
            const API_URL = 'api_storyprog.php';
            const VIEW_URL = 'api_storyprog_view.php';
            const STORY_DURATION_MS = 10000; // 10 seconds
            const COUNTDOWN_REFRESH_MS = 60 * 60 * 1000; // per hour

            const elBar = document.getElementById('storyBar');
            const storyCreateForm = document.getElementById('storyCreateForm');
            const storySubmitBtn = document.getElementById('storySubmitBtn');
            const storyCaption = document.getElementById('storyCaption');

            const modalEl = document.getElementById('modalStoryViewer');
            const viewerProgress = document.getElementById('viewerProgress');
            const viewerAvatar = document.getElementById('viewerAvatar');
            const viewerName = document.getElementById('viewerName');
            const viewerExpire = document.getElementById('viewerExpire');
            const viewerMedia = document.getElementById('viewerMedia');
            const viewerTextStory = document.getElementById('viewerTextStory');
            const viewerCaption = document.getElementById('viewerCaption');
            const btnPrev = document.getElementById('btnPrevStory');
            const btnNext = document.getElementById('btnNextStory');
            const tapPrev = document.getElementById('tapPrev');
            const tapNext = document.getElementById('tapNext');

            const viewerContent = modalEl ? modalEl.querySelector('.modal-content') : null;

            let dataUsers = [];
            let activeUser = null;
            let activeStoryIndex = 0;
            let startedAt = 0;
            let tickTimer = null;
            let markViewInFlight = {};

            let touchStartX = 0;
            let touchStartY = 0;
            let touchActive = false;

            function esc(s) {
                return (s || '').replace(/[&<>"']/g, (c) => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#39;'
                } [c]));
            }

            function safeCssEscape(value) {
                const str = String(value ?? '');
                if (window.CSS && typeof window.CSS.escape === 'function') {
                    return window.CSS.escape(str);
                }
                return str.replace(/([ !"#$%&'()*+,./:;<=>?@[\\\]^`{|}~])/g, '\\$1');
            }

            function timeLeftText(expiresAt) {
                const now = new Date();
                const exp = new Date(expiresAt);
                let ms = exp.getTime() - now.getTime();
                if (!isFinite(ms)) return 'Sisa waktu: -';
                if (ms <= 0) return 'Sisa waktu: habis';
                const totalMin = Math.floor(ms / 60000);
                const hours = Math.floor(totalMin / 60);
                const minutes = totalMin % 60;
                return `Sisa waktu: ${hours} jam ${minutes} menit`;
            }

            function renderBar() {
                if (!dataUsers.length) {
                    elBar.innerHTML = '<div class="text-muted small">Belum ada story aktif.</div>';
                    return;
                }

                elBar.innerHTML = dataUsers.map(u => {
                    const pic = `../upload/profile/${encodeURIComponent(u.profile_picture || 'default.png')}`;
                    const name = esc(u.name);
                    const ringCls = (u.all_viewed || (!u.has_unseen && u.stories && u.stories.length)) ? 'storyprog-ring is-viewed' : 'storyprog-ring';
                    return `
                        <div class="storyprog-avatar" data-user-id="${u.user_id}">
                            <div class="${ringCls}" data-ring-user-id="${u.user_id}">
                                <img class="storyprog-avatar-img" src="${pic}" alt="${name}" />
                            </div>
                            <div class="storyprog-name">${name}</div>
                        </div>
                    `;
                }).join('');
            }

            function updateSeenUI(userId) {
                const u = dataUsers.find(x => String(x.user_id) === String(userId));
                if (!u) return;
                const isViewed = !!(u.all_viewed || (!u.has_unseen && u.stories && u.stories.length));
                const escapedUserId = safeCssEscape(userId);
                document.querySelectorAll(`[data-ring-user-id="${escapedUserId}"]`).forEach(r => {
                    r.classList.toggle('is-viewed', isViewed);
                });
            }

            function recomputeUserSeen(u) {
                if (!u || !Array.isArray(u.stories)) return;
                let anyUnseen = false;
                for (const s of u.stories) {
                    if (!s.viewed) {
                        anyUnseen = true;
                        break;
                    }
                }
                u.has_unseen = anyUnseen;
                u.all_viewed = !anyUnseen;
            }

            function markViewed(storyId) {
                const id = String(storyId || '');
                if (!id || markViewInFlight[id]) return;
                markViewInFlight[id] = true;
                const fd = new FormData();
                fd.append('story_id', id);
                fetch(VIEW_URL, {
                        method: 'POST',
                        body: fd,
                        credentials: 'same-origin'
                    })
                    .catch(() => {})
                    .finally(() => {
                        delete markViewInFlight[id];
                    });
            }

            function updateCountdownTexts() {
                document.querySelectorAll('[data-expires-at]').forEach(el => {
                    const exp = el.getAttribute('data-expires-at');
                    el.textContent = timeLeftText(exp);
                });

                if (activeUser && activeUser.stories && activeUser.stories[activeStoryIndex]) {
                    viewerExpire.textContent = timeLeftText(activeUser.stories[activeStoryIndex].expires_at);
                }
            }

            function buildProgressSegments(count) {
                viewerProgress.innerHTML = '';
                for (let i = 0; i < count; i++) {
                    const seg = document.createElement('div');
                    seg.className = 'storyprog-progress-seg';
                    const fill = document.createElement('div');
                    fill.className = 'storyprog-progress-fill';
                    seg.appendChild(fill);
                    viewerProgress.appendChild(seg);
                }
            }

            function setProgress(index, pct) {
                const segs = viewerProgress.querySelectorAll('.storyprog-progress-fill');
                segs.forEach((f, i) => {
                    if (i < index) f.style.width = '100%';
                    else if (i === index) f.style.width = `${pct}%`;
                    else f.style.width = '0%';
                });
            }

            function showStory(user, index) {
                activeUser = user;
                activeStoryIndex = Math.max(0, Math.min(index, (user.stories || []).length - 1));
                const st = user.stories[activeStoryIndex];
                if (!st) return;

                // mark as viewed (local + server)
                if (!st.viewed) {
                    st.viewed = true;
                    markViewed(st.id);
                    recomputeUserSeen(user);
                    updateSeenUI(user.user_id);
                }

                viewerName.textContent = user.name || 'User';
                viewerAvatar.src = `../upload/profile/${encodeURIComponent(user.profile_picture || 'default.png')}`;
                if ((st.media_type || '').toLowerCase() === 'text' || !st.media_path) {
                    viewerMedia.style.display = 'none';
                    viewerTextStory.style.display = 'flex';
                    viewerTextStory.textContent = st.caption || 'Story teks';
                } else {
                    viewerTextStory.style.display = 'none';
                    viewerMedia.style.display = '';
                    viewerMedia.src = '../' + (st.media_path || '');
                }
                viewerCaption.textContent = st.caption || '';
                viewerExpire.textContent = timeLeftText(st.expires_at);

                startedAt = Date.now();
                setProgress(activeStoryIndex, 0);

                if (tickTimer) clearInterval(tickTimer);
                tickTimer = setInterval(() => {
                    const elapsed = Date.now() - startedAt;
                    const pct = Math.min(100, (elapsed / STORY_DURATION_MS) * 100);
                    setProgress(activeStoryIndex, pct);
                    if (elapsed >= STORY_DURATION_MS) {
                        nextStory();
                    }
                }, 90);
            }

            function openViewer(userId) {
                const user = dataUsers.find(u => String(u.user_id) === String(userId));
                if (!user || !(user.stories || []).length) return;

                buildProgressSegments(user.stories.length);
                const firstUnseen = (user.stories || []).findIndex(s => !s.viewed);
                showStory(user, firstUnseen >= 0 ? firstUnseen : 0);

                const modal = bootstrap.Modal.getOrCreateInstance(modalEl, {
                    backdrop: true
                });
                modal.show();
            }

            function nextStory() {
                if (!activeUser) return;
                const next = activeStoryIndex + 1;
                if (next >= activeUser.stories.length) {
                    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    modal.hide();
                    return;
                }
                showStory(activeUser, next);
            }

            function prevStory() {
                if (!activeUser) return;
                const prev = activeStoryIndex - 1;
                if (prev < 0) return;
                showStory(activeUser, prev);
            }

            btnNext.addEventListener('click', nextStory);
            btnPrev.addEventListener('click', prevStory);

            if (tapNext) tapNext.addEventListener('click', nextStory);
            if (tapPrev) tapPrev.addEventListener('click', prevStory);

            // Keyboard navigation (desktop)
            document.addEventListener('keydown', (e) => {
                if (!modalEl || !modalEl.classList.contains('show')) return;
                if (e.key === 'ArrowRight') return nextStory();
                if (e.key === 'ArrowLeft') return prevStory();
                if (e.key === 'Escape') {
                    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    modal.hide();
                }
            });

            // Swipe down to close (mobile)
            if (viewerContent) {
                viewerContent.addEventListener('touchstart', (e) => {
                    if (!e.touches || e.touches.length !== 1) return;
                    touchActive = true;
                    touchStartX = e.touches[0].clientX;
                    touchStartY = e.touches[0].clientY;
                    viewerContent.style.transition = 'none';
                }, {
                    passive: true
                });

                viewerContent.addEventListener('touchmove', (e) => {
                    if (!touchActive || !e.touches || e.touches.length !== 1) return;
                    const x = e.touches[0].clientX;
                    const y = e.touches[0].clientY;
                    const dx = x - touchStartX;
                    const dy = y - touchStartY;

                    if (dy > 0 && dy > Math.abs(dx) * 1.2) {
                        // mimic IG drag-down
                        const t = Math.min(180, dy);
                        viewerContent.style.transform = `translateY(${t}px)`;
                        viewerContent.style.opacity = String(Math.max(0.55, 1 - (t / 320)));
                    }
                }, {
                    passive: true
                });

                viewerContent.addEventListener('touchend', (e) => {
                    if (!touchActive) return;
                    touchActive = false;

                    // decide close based on transform distance
                    const tr = viewerContent.style.transform || '';
                    const m = tr.match(/translateY\(([-0-9.]+)px\)/);
                    const moved = m ? parseFloat(m[1]) : 0;
                    viewerContent.style.transition = 'transform 160ms ease, opacity 160ms ease';
                    viewerContent.style.transform = '';
                    viewerContent.style.opacity = '';

                    if (moved >= 90) {
                        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                        modal.hide();
                    }
                });
            }

            modalEl.addEventListener('hidden.bs.modal', () => {
                if (tickTimer) clearInterval(tickTimer);
                tickTimer = null;
                activeUser = null;
                activeStoryIndex = 0;
                if (viewerContent) {
                    viewerContent.style.transform = '';
                    viewerContent.style.opacity = '';
                    viewerContent.style.transition = '';
                }
            });

            document.addEventListener('click', (e) => {
                const a = e.target.closest('[data-user-id]');
                if (!a) return;
                const uid = a.getAttribute('data-user-id');
                if (!uid) return;
                // Open viewer for both bar + cards
                openViewer(uid);
            });

            function load() {
                fetch(API_URL, {
                        credentials: 'same-origin'
                    })
                    .then(r => r.json())
                    .then(j => {
                        if (!j || !j.ok) throw new Error(j && j.error ? j.error : 'API error');
                        dataUsers = Array.isArray(j.users) ? j.users : [];
                        renderBar();
                        updateCountdownTexts();
                    })
                    .catch(err => {
                        elBar.innerHTML = `<div class="text-danger small">Gagal memuat story: ${esc(err.message || 'unknown')}</div>`;
                    });
            }

            if (storyCreateForm && storySubmitBtn) {
                storyCreateForm.addEventListener('submit', function(e) {
                    const fileInput = storyCreateForm.querySelector('input[name="story_media"]');
                    const hasFile = !!(fileInput && fileInput.files && fileInput.files.length > 0);
                    const hasText = !!(storyCaption && storyCaption.value.trim().length > 0);
                    if (!hasFile && !hasText) {
                        e.preventDefault();
                        alert('Isi teks story atau upload foto terlebih dahulu.');
                        return;
                    }

                    if (storySubmitBtn.disabled) {
                        e.preventDefault();
                        return;
                    }
                    storySubmitBtn.disabled = true;
                    storySubmitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Uploading...';
                });
            }

            load();
            setInterval(updateCountdownTexts, COUNTDOWN_REFRESH_MS);
        })();
    </script>
</body>

</html>