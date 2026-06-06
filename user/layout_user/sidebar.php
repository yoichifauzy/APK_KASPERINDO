<div class="sidebar sidebar-style-2" data-background-color="dark">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
            <a href="#" class="logo">
                <img
                    src="../assets/img/kasper.svg"
                    alt="navbar brand"
                    class="navbar-brand"
                    height="44" />
            </a>
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                </button>
            </div>
            <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
            </button>
        </div>
        <!-- End Logo Header -->
    </div>
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <?php
            $current_page = basename($_SERVER['PHP_SELF']);
            // define groups for admin pages (inferred filenames)

            // Sidebar notification counts (safe if tables/migrations not present)
            $notif_forum_unread = 0;
            $notif_ann_unread = 0;
            $notif_kasper = ['post' => 0, 'like' => 0, 'dislike' => 0, 'comment' => 0];
            if (isset($conn)) {
                require_once __DIR__ . '/../../config/notification_helpers.php';
                require_once __DIR__ . '/../../kaspermod/lib.php';

                $uid_sidebar = kaspermod_session_user_id();
                if ($uid_sidebar > 0) {
                    $notif_forum_unread = notif_get_forum_unread_chat_count($conn, $uid_sidebar);
                    $notif_ann_unread = notif_get_unread_announcements_count($conn, $uid_sidebar);
                    $notif_kasper = kaspermod_get_unseen_counts($conn, $uid_sidebar);
                }
            }

            $admin_forum_pages = ['index_forum.php', 'all_discussions.php', 'pengumuman.php', 'kaspermod.php', 'storyprog.php'];
            $payment_pages = ['payment_history_cek.php', 'scan_barcode_cash.php'];

            $is_admin_forum_active = in_array($current_page, $admin_forum_pages);
            $is_payment_active = in_array($current_page, $payment_pages);
            ?>
            <ul class="nav nav-secondary">
                <li class="nav-item <?php echo ($current_page == 'dashboard_user.php') ? 'active' : ''; ?>">
                    <a href="dashboard_user.php" aria-expanded="false">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-section">
                    <span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
                    <h4 class="text-section">Management</h4>
                </li>






                <li class="nav-item <?php echo $is_admin_forum_active ? 'active' : ''; ?>">
                    <a data-bs-toggle="collapse" href="#admin-forum">
                        <i class="fas fa-comments"></i>
                        <p>Discussion Center</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse <?php echo $is_admin_forum_active ? 'show' : ''; ?>" id="admin-forum">
                        <ul class="nav nav-collapse">
                            <li class="<?php echo ($current_page == 'index_forum.php') ? 'active' : ''; ?>"><a href="index_forum.php"><i class="fas fa-tachometer-alt"></i><span>Dashboard Forums</span></a></li>
                            <li class="<?php echo ($current_page == 'all_discussions.php') ? 'active' : ''; ?>"><a href="all_discussions.php"><i class="fas fa-list"></i><span>All Discussions</span><span id="forumUnreadBadge" class="badge bg-danger ms-2" style="display:<?php echo !empty($notif_forum_unread) ? 'inline-block' : 'none'; ?>"><?php echo (int)$notif_forum_unread; ?></span></a></li>

                            <li class="<?php echo ($current_page == 'pengumuman.php') ? 'active' : ''; ?>"><a href="pengumuman.php"><i class="fas fa-bullhorn"></i><span>Announcements</span><?php if (!empty($notif_ann_unread)): ?><span class="badge bg-warning text-dark ms-2"><?php echo (int)$notif_ann_unread; ?></span><?php endif; ?></a></li>
                            <li class="<?php echo ($current_page == 'kaspermod.php') ? 'active' : ''; ?>"><a href="kaspermod.php"><i class="fas fa-user-shield"></i><span>Kasper Mod</span><?php if (!empty($notif_kasper['post'])): ?><span class="badge bg-warning text-dark ms-2"><?php echo (int)$notif_kasper['post']; ?></span><?php endif; ?><?php if (!empty($notif_kasper['like'])): ?><span class="badge bg-success ms-1"><?php echo (int)$notif_kasper['like']; ?></span><?php endif; ?><?php if (!empty($notif_kasper['dislike'])): ?><span class="badge bg-danger ms-1"><?php echo (int)$notif_kasper['dislike']; ?></span><?php endif; ?><?php if (!empty($notif_kasper['comment'])): ?><span class="badge bg-primary ms-1"><?php echo (int)$notif_kasper['comment']; ?></span><?php endif; ?></a></li>

                            <li class="<?php echo ($current_page == 'storyprog.php') ? 'active' : ''; ?>"><a href="storyprog.php"><i class="fas fa-circle-notch"></i><span>StoryProg</span></a></li>

                        </ul>
                    </div>
                </li>

                <li class="nav-item <?php echo $is_payment_active ? 'active' : ''; ?>">
                    <a data-bs-toggle="collapse" href="#payment-management">
                        <i class="fas fa-credit-card"></i>
                        <p>Payment Management</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse <?php echo $is_payment_active ? 'show' : ''; ?>" id="payment-management">
                        <ul class="nav nav-collapse">
                            <li class="<?php echo ($current_page == 'payment_history_cek.php') ? 'active' : ''; ?>"><a href="payment_history_cek.php"><i class="fas fa-history"></i><span>Payment History</span></a></li>
                            <li class="<?php echo ($current_page == 'scan_barcode_cash.php') ? 'active' : ''; ?>"><a href="scan_barcode_cash.php"><i class="fas fa-qrcode"></i><span>Scan Barcode Cash</span></a></li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a href="edit_profile.php" class="<?php echo ($current_page == 'edit_profile.php') ? 'active' : ''; ?>">
                        <i class="fas fa-user-edit"></i>
                        <p>Edit Profile</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../auth/logout.php" id="logout-user" class="js-logout" data-logout-url="../auth/logout.php">
                        <i class="fas fa-sign-out-alt"></i>
                        <p>Logout</p>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>


<!-- Sidebar related scripts moved to footer to ensure jQuery/bootstrap are loaded first -->
<script>
    // Fallback bindings to ensure sidebar toggle / collapse behavior matches admin/operator
    (function() {
        if (typeof jQuery === 'undefined') return;

        var $ = jQuery;

        $(document).ready(function() {
            // Ensure toggle buttons work even if theme script not loaded
            $('.btn-toggle.toggle-sidebar').off('click.fallback').on('click.fallback', function() {
                $('body').toggleClass('sidebar_minimize');
            });

            $('.btn-toggle.sidenav-toggler').off('click.fallback').on('click.fallback', function() {
                $('html').toggleClass('sidenav-toggled');
            });

            $('.topbar-toggler.more').off('click.fallback').on('click.fallback', function() {
                $('html').toggleClass('topbar-toggled');
            });

            // When clicking a sidebar nav link (non-collapse trigger), hide all collapse panels on small screens
            $('.sidebar .nav a').on('click.fallback', function(e) {
                var $t = $(this);
                // if this is a collapse toggle, ignore
                if ($t.attr('data-bs-toggle') === 'collapse' || $t.attr('href') === undefined) return;
                // hide all collapse groups (uses Bootstrap collapse API if available)
                try {
                    $('.sidebar .collapse').each(function() {
                        var $c = $(this);
                        if ($c.hasClass('show')) $c.collapse('hide');
                    });
                } catch (err) {
                    // fallback: remove show class
                    $('.sidebar .collapse.show').removeClass('show');
                }
                // on small screens also close sidenav classes
                if ($(window).width() < 992) {
                    $('html').removeClass('sidenav-toggled topbar-toggled');
                    $('body').removeClass('sidebar_minimize');
                }
            });

            // Initialize custom scrollbar if plugin available
            try {
                if ($.fn.scrollbar) {
                    $('.sidebar-wrapper.scrollbar, .sidebar-wrapper.scrollbar-inner').scrollbar();
                }
            } catch (e) {}
        });
    })();
</script>

<script>
    // Logout confirm + animation (works even on pages without layout_user/footer.php)
    (function() {
        function ensureSweetAlertLoaded(cb) {
            if (typeof cb !== 'function') cb = function() {};
            if (typeof window.swal !== 'undefined') return cb();

            // Avoid injecting multiple times
            var existing = document.querySelector('script[data-swal-loader="1"]');
            if (existing) {
                existing.addEventListener('load', cb);
                existing.addEventListener('error', cb);
                return;
            }

            var s = document.createElement('script');
            s.src = '../assets/js/plugin/sweetalert/sweetalert.min.js';
            s.async = true;
            s.setAttribute('data-swal-loader', '1');
            s.onload = cb;
            s.onerror = cb;
            (document.body || document.documentElement).appendChild(s);
        }

        function showLogoutAnimationAndGo(url) {
            ensureSweetAlertLoaded(function() {
                if (typeof window.swal === 'undefined') {
                    window.location.href = url;
                    return;
                }

                var content = document.createElement('div');
                content.innerHTML =
                    '<div style="display:flex; flex-direction:column; align-items:center; gap:10px; padding-top:6px;">' +
                    '  <div class="spinner-border text-primary" role="status" style="width:2.2rem; height:2.2rem;"><span class="visually-hidden">Loading...</span></div>' +
                    '  <div style="font-weight:600;">Sedang logout...</div>' +
                    '  <div style="font-size:13px; color:#6c757d;">Mohon tunggu sebentar</div>' +
                    '</div>';

                swal({
                    title: '',
                    text: '',
                    content: content,
                    buttons: false,
                    closeOnClickOutside: false,
                    closeOnEsc: false
                });

                setTimeout(function() {
                    window.location.href = url;
                }, 900);
            });
        }

        function confirmLogout(url) {
            ensureSweetAlertLoaded(function() {
                if (typeof window.swal === 'undefined') {
                    // Fallback if SweetAlert can't be loaded
                    if (window.confirm('Apakah Anda yakin ingin logout?')) {
                        window.location.href = url;
                    }
                    return;
                }

                swal({
                    title: 'Konfirmasi Logout',
                    text: 'Apakah Anda yakin ingin logout?',
                    icon: 'warning',
                    buttons: {
                        cancel: {
                            text: 'Tidak',
                            visible: true,
                            className: 'btn btn-secondary'
                        },
                        confirm: {
                            text: 'Ya, Logout',
                            visible: true,
                            className: 'btn btn-danger'
                        }
                    },
                    dangerMode: true
                }).then(function(willLogout) {
                    if (!willLogout) return;
                    showLogoutAnimationAndGo(url);
                });
            });
        }

        document.addEventListener('click', function(e) {
            var a = e.target && e.target.closest ? e.target.closest('a#logout-user, a.js-logout') : null;
            if (!a) return;
            var url = a.getAttribute('data-logout-url') || a.getAttribute('href') || '../auth/logout.php';
            if (!url) return;
            e.preventDefault();
            confirmLogout(url);
        });
    })();
</script>