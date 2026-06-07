<!DOCTYPE html>
<html lang="id">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>KASPER - Kas Programmer</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico" type="image/x-icon" />

    <!-- Fonts and icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        if (window.WebFont && typeof WebFont.load === 'function') {
            WebFont.load({
                google: {
                    families: ["Public Sans:300,400,500,600,700"]
                },
                custom: {
                    families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                    urls: ["assets/css/fonts.min.css"],
                },
                active: function() {
                    sessionStorage.fonts = true;
                },
            });
        }
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/plugins.min.css" />
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />
    <link rel="stylesheet" href="assets/css/hide-branding.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <!-- jQuery -->
    <script src="assets/js/core/jquery-3.7.1.min.js"></script>

    <style>
        /* ===== HERO ===== */
        .lp-hero {
            background: linear-gradient(135deg, #1a1f3a 0%, #0d1b2a 50%, #0a2540 100%);
            border-radius: 16px;
            padding: 3rem 2.5rem;
            position: relative;
            overflow: hidden;
            color: #fff;
        }

        .lp-hero::before {
            content: '';
            position: absolute;
            top: -60px;
            right: -60px;
            width: 320px;
            height: 320px;
            background: radial-gradient(circle, rgba(13, 110, 253, 0.25) 0%, transparent 70%);
            border-radius: 50%;
        }

        .lp-hero::after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -40px;
            width: 260px;
            height: 260px;
            background: radial-gradient(circle, rgba(102, 16, 242, 0.18) 0%, transparent 70%);
            border-radius: 50%;
        }

        .lp-hero .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            background: rgba(13, 110, 253, 0.2);
            border: 1px solid rgba(13, 110, 253, 0.4);
            color: #7db8ff;
            padding: .35rem .8rem;
            border-radius: 50px;
            font-size: .82rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .lp-hero h1 {
            font-size: 2.4rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        .lp-hero h1 span {
            background: linear-gradient(90deg, #4dabf7, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .lp-hero p {
            font-size: 1rem;
            opacity: .82;
            max-width: 520px;
        }

        .hero-app-icon {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, #0d6efd, #6610f2);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            color: #fff;
            box-shadow: 0 16px 40px rgba(13, 110, 253, 0.4);
        }

        .hero-stat {
            border-left: 1px solid rgba(255, 255, 255, 0.12);
            padding-left: 1.5rem;
        }

        .hero-stat:first-child {
            border-left: none;
            padding-left: 0;
        }

        .hero-stat .num {
            font-size: 1.6rem;
            font-weight: 800;
            background: linear-gradient(90deg, #74c0fc, #b197fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-stat .lbl {
            font-size: .8rem;
            opacity: .65;
        }

        /* ===== ANNOUNCE ===== */
        .announce-banner {
            border-radius: 12px;
            padding: 1rem 1.25rem;
            background: linear-gradient(90deg, #0d6efd18, #6610f218);
            border: 1px solid rgba(13, 110, 253, 0.2);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .announce-banner .announce-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: #0d6efd;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 20px;
            flex: 0 0 auto;
        }

        /* ===== STAT CARDS ===== */
        .stat-card-lp {
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            background: #fff;
            border: 1px solid rgba(0, 0, 0, 0.07);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: transform .15s, box-shadow .15s;
        }

        .stat-card-lp:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.08);
        }

        .stat-card-lp .icon-wrap {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #fff;
            flex: 0 0 auto;
        }

        .stat-card-lp .val {
            font-size: 1.5rem;
            font-weight: 800;
            line-height: 1.1;
        }

        .stat-card-lp .lbl {
            font-size: .82rem;
            color: #6c757d;
        }

        .stat-card-lp .trend {
            font-size: .78rem;
            font-weight: 600;
        }

        .trend-up {
            color: #198754;
        }

        .trend-dn {
            color: #dc3545;
        }

        /* ===== FEATURE CARDS ===== */
        .feature-card {
            border-radius: 12px;
            padding: 1.5rem;
            background: #fff;
            border: 1px solid rgba(0, 0, 0, 0.07);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            height: 100%;
            transition: transform .15s, box-shadow .15s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.09);
        }

        .feature-card .icon-wrap {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #fff;
            margin-bottom: 1rem;
        }

        .feature-card h6 {
            font-weight: 700;
            margin-bottom: .4rem;
        }

        .feature-card p {
            font-size: .85rem;
            color: #6c757d;
            margin-bottom: 0;
        }

        /* ===== ROLE CARDS ===== */
        .role-card {
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.07);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            transition: transform .15s, box-shadow .15s;
        }

        .role-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 36px rgba(0, 0, 0, 0.1);
        }

        .role-card .role-header {
            padding: 1.5rem;
            color: #fff;
        }

        .role-card .role-header .role-icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: .75rem;
        }

        .role-card .role-header h5 {
            font-weight: 800;
            margin-bottom: .25rem;
        }

        .role-card .role-header p {
            font-size: .85rem;
            opacity: .85;
            margin: 0;
        }

        .role-card .role-body {
            padding: 1.25rem;
            background: #fff;
        }

        .role-card .role-body ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .role-card .role-body ul li {
            padding: .35rem 0;
            font-size: .88rem;
            color: #444;
            display: flex;
            align-items: center;
            gap: .5rem;
            border-bottom: 1px solid #f1f3f5;
        }

        .role-card .role-body ul li:last-child {
            border-bottom: none;
        }

        .role-card .role-body ul li i {
            font-size: .8rem;
            width: 16px;
        }

        /* ===== ACTIVITY ===== */
        .activity-item {
            display: flex;
            gap: .9rem;
            align-items: flex-start;
            padding: .7rem 0;
            border-bottom: 1px solid #f1f3f5;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-dot {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: #fff;
            flex: 0 0 auto;
        }

        .activity-meta {
            font-size: .82rem;
            color: #adb5bd;
        }

        /* ===== TIMELINE ===== */
        .timeline {
            position: relative;
            padding-left: 2rem;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: .65rem;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e9ecef;
        }

        .tl-item {
            position: relative;
            margin-bottom: 1.4rem;
        }

        .tl-dot {
            position: absolute;
            left: -2rem;
            top: .2rem;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            border: 2px solid #fff;
            box-shadow: 0 0 0 2px currentColor;
        }

        .tl-item .tl-label {
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            margin-bottom: .2rem;
        }

        .tl-item .tl-title {
            font-size: .9rem;
            font-weight: 700;
            margin-bottom: .2rem;
        }

        .tl-item .tl-desc {
            font-size: .82rem;
            color: #6c757d;
        }

        /* ===== QUICK LINKS ===== */
        .quicklink {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .7rem .9rem;
            border-radius: 10px;
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            text-decoration: none;
            color: #212529;
            transition: background .12s, box-shadow .12s, transform .12s;
            font-weight: 600;
            font-size: .9rem;
        }

        .quicklink:hover {
            background: #fff;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
            color: #0d6efd;
        }

        .quicklink .ql-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: #fff;
            flex: 0 0 auto;
        }

        /* ===== TECH PILLS ===== */
        .tech-pill {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .4rem .85rem;
            border-radius: 50px;
            background: #f1f5f9;
            font-size: .82rem;
            font-weight: 600;
            color: #334155;
            border: 1px solid #e2e8f0;
        }

        /* ===== PROGRESS ===== */
        .prog-item {
            margin-bottom: 1rem;
        }

        .prog-item .prog-name {
            font-size: .88rem;
            font-weight: 600;
        }

        .prog-item .prog-val {
            font-size: .82rem;
            color: #6c757d;
        }

        /* ===== COUNTER ===== */
        .counter-badge {
            display: inline-block;
            background: #0d6efd;
            color: #fff;
            border-radius: 6px;
            padding: .15rem .5rem;
            font-size: .75rem;
            font-weight: 700;
        }

        @media (max-width: 768px) {
            .lp-hero h1 {
                font-size: 1.7rem;
            }

            .lp-hero {
                padding: 2rem 1.5rem;
            }

            .hero-stat {
                padding-left: 1rem;
            }
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <?php include "landing/layout_landing/sidebar.php"; ?>

        <div class="main-panel">
            <div class="main-header">
                <div class="main-header-logo">
                    <div class="logo-header" data-background-color="dark">
                        <a href="index.php" class="logo">
                            <img src="assets/img/kasper.svg" alt="navbar brand" class="navbar-brand" height="44" />
                        </a>
                        <div class="nav-toggle">
                            <button class="btn btn-toggle toggle-sidebar"><i class="gg-menu-right"></i></button>
                            <button class="btn btn-toggle sidenav-toggler"><i class="gg-menu-left"></i></button>
                        </div>
                        <button class="topbar-toggler more"><i class="gg-more-vertical-alt"></i></button>
                    </div>
                </div>
                <?php include "landing/layout_landing/navbar.php"; ?>
            </div>

            <div class="container">
                <div class="page-inner">

                    <!-- ===== HERO ===== -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="lp-hero">
                                <div class="row align-items-center gy-4">
                                    <div class="col-lg-7">
                                        <div class="hero-badge">
                                            <i class="fas fa-circle-dot fa-beat" style="color:#4dabf7"></i>
                                            Sistem Aktif &amp; Beroperasi
                                        </div>
                                        <h1>Kelola Kas Kelas dengan<br /><span>Cerdas &amp; Transparan</span></h1>
                                        <p class="mb-3">APK KASPER — platform manajemen kas, pembayaran, dan pelaporan keuangan berbasis web. Dirancang untuk kelas, komunitas, dan organisasi kecil.</p>

                                        <div class="d-flex flex-wrap gap-4">
                                            <div class="hero-stat">
                                                <div class="num" id="ctr-users">14</div>
                                                <div class="lbl">Anggota Aktif</div>
                                            </div>
                                            <div class="hero-stat">
                                                <div class="num">3</div>
                                                <div class="lbl">Level Role</div>
                                            </div>
                                            <div class="hero-stat">
                                                <div class="num">8+</div>
                                                <div class="lbl">Modul Fitur</div>
                                            </div>
                                            <div class="hero-stat">
                                                <div class="num">100%</div>
                                                <div class="lbl">Web Based</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-5 text-center">
                                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                                            <div class="hero-app-icon">
                                                <i class="fas fa-wallet"></i>
                                            </div>
                                            <div style="display:flex;flex-direction:column;gap:.75rem;justify-content:center;">
                                                <div style="background:rgba(255,255,255,0.08);border-radius:10px;padding:.7rem 1rem;text-align:left;border:1px solid rgba(255,255,255,0.12)">
                                                    <div style="font-size:.75rem;opacity:.65">Saldo Kas</div>
                                                    <div style="font-weight:800;font-size:1.1rem;">Rp 2.450.000</div>
                                                </div>
                                                <div style="background:rgba(25,135,84,0.2);border-radius:10px;padding:.7rem 1rem;text-align:left;border:1px solid rgba(25,135,84,0.35)">
                                                    <div style="font-size:.75rem;opacity:.8;color:#86efac">Pemasukan Bulan Ini</div>
                                                    <div style="font-weight:800;font-size:1.1rem;color:#86efac;">&#8593; Rp 850.000</div>
                                                </div>
                                                <div style="background:rgba(220,53,69,0.15);border-radius:10px;padding:.7rem 1rem;text-align:left;border:1px solid rgba(220,53,69,0.3)">
                                                    <div style="font-size:.75rem;opacity:.8;color:#fca5a5">Pengeluaran Bulan Ini</div>
                                                    <div style="font-weight:800;font-size:1.1rem;color:#fca5a5;">&#8595; Rp 250.000</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ===== PENGUMUMAN ===== -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="announce-banner">
                                <div class="announce-icon"><i class="fas fa-bullhorn"></i></div>
                                <div class="flex-grow-1">
                                    <div class="fw-bold">&#128226; Pengumuman: Pembayaran Kas Bulan Juni Sudah Dibuka!</div>
                                    <div class="text-muted small">Segera lakukan pembayaran sebelum tanggal 15 Juni 2025. Hubungi bendahara kelas jika ada pertanyaan.</div>
                                </div>
                                <a href="auth/login.php" class="btn btn-primary btn-sm flex-shrink-0">Bayar Sekarang</a>
                            </div>
                        </div>
                    </div>

                    <!-- ===== STAT CARDS ===== -->
                    <div class="row g-3 mb-4">
                        <div class="col-6 col-md-3">
                            <div class="stat-card-lp">
                                <div class="icon-wrap" style="background:linear-gradient(135deg,#0d6efd,#0095ff)">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div>
                                    <div class="val">14</div>
                                    <div class="lbl">Total Anggota</div>
                                    <div class="trend trend-up"><i class="fas fa-arrow-up fa-xs"></i> Semua Aktif</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="stat-card-lp">
                                <div class="icon-wrap" style="background:linear-gradient(135deg,#198754,#20c997)">
                                    <i class="fas fa-arrow-down"></i>
                                </div>
                                <div>
                                    <div class="val">Rp 850K</div>
                                    <div class="lbl">Pemasukan Bulan Ini</div>
                                    <div class="trend trend-up"><i class="fas fa-arrow-up fa-xs"></i> +12%</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="stat-card-lp">
                                <div class="icon-wrap" style="background:linear-gradient(135deg,#dc3545,#fd7e14)">
                                    <i class="fas fa-arrow-up"></i>
                                </div>
                                <div>
                                    <div class="val">Rp 250K</div>
                                    <div class="lbl">Pengeluaran Bulan Ini</div>
                                    <div class="trend trend-dn"><i class="fas fa-arrow-down fa-xs"></i> Terkendali</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="stat-card-lp">
                                <div class="icon-wrap" style="background:linear-gradient(135deg,#6f42c1,#a855f7)">
                                    <i class="fas fa-wallet"></i>
                                </div>
                                <div>
                                    <div class="val">Rp 2.45M</div>
                                    <div class="lbl">Saldo Kas</div>
                                    <div class="trend trend-up"><i class="fas fa-check fa-xs"></i> Sehat</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ===== FITUR + SIDEBAR ===== -->
                    <div class="row g-3 mb-4">
                        <div class="col-lg-8">

                            <!-- Feature Grid -->
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h4 class="card-title">Fitur Utama Aplikasi</h4>
                                    <p class="card-category">Semua yang Anda butuhkan dalam satu platform</p>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-6 col-md-3">
                                            <div class="feature-card">
                                                <div class="icon-wrap" style="background:#0d6efd"><i class="fas fa-wallet"></i></div>
                                                <h6>Manajemen Kas</h6>
                                                <p>Catat pemasukan & pengeluaran dengan laporan otomatis.</p>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="feature-card">
                                                <div class="icon-wrap" style="background:#198754"><i class="fas fa-credit-card"></i></div>
                                                <h6>Pembayaran</h6>
                                                <p>Sistem pembayaran dengan verifikasi bukti & riwayat.</p>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="feature-card">
                                                <div class="icon-wrap" style="background:#6f42c1"><i class="fas fa-chart-pie"></i></div>
                                                <h6>Laporan & Grafik</h6>
                                                <p>Visualisasi arus kas & export ke Excel/PDF.</p>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="feature-card">
                                                <div class="icon-wrap" style="background:#fd7e14"><i class="fas fa-comments"></i></div>
                                                <h6>Forum Diskusi</h6>
                                                <p>Ruang diskusi kelas: topik, thread, dan moderasi.</p>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="feature-card">
                                                <div class="icon-wrap" style="background:#dc3545"><i class="fas fa-barcode"></i></div>
                                                <h6>Scan Barcode</h6>
                                                <p>Verifikasi pembayaran cepat via scan QR/barcode.</p>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="feature-card">
                                                <div class="icon-wrap" style="background:#0dcaf0"><i class="fas fa-calendar-alt"></i></div>
                                                <h6>Kalender Agenda</h6>
                                                <p>Pengingat event dan jadwal kegiatan kelas.</p>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="feature-card">
                                                <div class="icon-wrap" style="background:#20c997"><i class="fas fa-user-shield"></i></div>
                                                <h6>Manajemen Role</h6>
                                                <p>Tiga level akses: Admin, Operator, Mahasiswa.</p>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="feature-card">
                                                <div class="icon-wrap" style="background:#6610f2"><i class="fas fa-paper-plane"></i></div>
                                                <h6>Chat & Notifikasi</h6>
                                                <p>Pesan privat dan notifikasi real-time antar pengguna.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Role Cards -->
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Level Role Pengguna</h4>
                                    <p class="card-category">Akses disesuaikan dengan tanggung jawab</p>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <div class="role-card">
                                                <div class="role-header" style="background:linear-gradient(135deg,#dc3545,#c0392b)">
                                                    <div class="role-icon"><i class="fas fa-user-shield"></i></div>
                                                    <h5>Admin</h5>
                                                    <p>Akses penuh sistem</p>
                                                </div>
                                                <div class="role-body">
                                                    <ul>
                                                        <li><i class="fas fa-check text-success"></i>Kelola semua user</li>
                                                        <li><i class="fas fa-check text-success"></i>Konfigurasi sistem</li>
                                                        <li><i class="fas fa-check text-success"></i>Audit log</li>
                                                        <li><i class="fas fa-check text-success"></i>Backup & restore</li>
                                                    </ul>
                                                    <a href="landing/role_admin.php" class="btn btn-sm btn-outline-danger mt-2 w-100">Selengkapnya</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="role-card">
                                                <div class="role-header" style="background:linear-gradient(135deg,#fd7e14,#e55100)">
                                                    <div class="role-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                                                    <h5>Operator</h5>
                                                    <p>Operasional harian</p>
                                                </div>
                                                <div class="role-body">
                                                    <ul>
                                                        <li><i class="fas fa-check text-success"></i>Verifikasi pembayaran</li>
                                                        <li><i class="fas fa-check text-success"></i>Kelola transaksi</li>
                                                        <li><i class="fas fa-check text-success"></i>Laporan keuangan</li>
                                                        <li><i class="fas fa-check text-success"></i>Scan barcode</li>
                                                    </ul>
                                                    <a href="landing/role_operator.php" class="btn btn-sm btn-outline-warning mt-2 w-100">Selengkapnya</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="role-card">
                                                <div class="role-header" style="background:linear-gradient(135deg,#0d6efd,#0369a1)">
                                                    <div class="role-icon"><i class="fas fa-user-graduate"></i></div>
                                                    <h5>Mahasiswa</h5>
                                                    <p>Pengguna akhir</p>
                                                </div>
                                                <div class="role-body">
                                                    <ul>
                                                        <li><i class="fas fa-check text-success"></i>Lihat saldo & riwayat</li>
                                                        <li><i class="fas fa-check text-success"></i>Bayar tagihan</li>
                                                        <li><i class="fas fa-check text-success"></i>Forum & chat</li>
                                                        <li><i class="fas fa-check text-success"></i>Export laporan</li>
                                                    </ul>
                                                    <a href="landing/role_mahasiswa.php" class="btn btn-sm btn-outline-primary mt-2 w-100">Selengkapnya</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ===== SIDEBAR KANAN ===== -->
                        <div class="col-lg-4">

                            <!-- Quick Links -->
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h4 class="card-title">Akses Cepat</h4>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex flex-column gap-2">
                                        <a href="landing/class_school.php" class="quicklink">
                                            <div class="ql-icon" style="background:#0d6efd"><i class="fas fa-school"></i></div>
                                            Denah Kelas
                                            <i class="fas fa-chevron-right ms-auto text-muted" style="font-size:.75rem"></i>
                                        </a>
                                        <a href="landing/structure.php" class="quicklink">
                                            <div class="ql-icon" style="background:#198754"><i class="fas fa-sitemap"></i></div>
                                            Struktur Organisasi
                                            <i class="fas fa-chevron-right ms-auto text-muted" style="font-size:.75rem"></i>
                                        </a>
                                        <a href="landing/picket.php" class="quicklink">
                                            <div class="ql-icon" style="background:#fd7e14"><i class="fas fa-project-diagram"></i></div>
                                            Jadwal Piket
                                            <i class="fas fa-chevron-right ms-auto text-muted" style="font-size:.75rem"></i>
                                        </a>
                                        <a href="landing/organization.php" class="quicklink">
                                            <div class="ql-icon" style="background:#6f42c1"><i class="fas fa-users"></i></div>
                                            Organisasi Sekolah
                                            <i class="fas fa-chevron-right ms-auto text-muted" style="font-size:.75rem"></i>
                                        </a>
                                        <a href="landing/project.php" class="quicklink">
                                            <div class="ql-icon" style="background:#dc3545"><i class="fas fa-folder-open"></i></div>
                                            Gallery Project
                                            <i class="fas fa-chevron-right ms-auto text-muted" style="font-size:.75rem"></i>
                                        </a>
                                        <a href="landing/teknologiinformasi.php" class="quicklink">
                                            <div class="ql-icon" style="background:#0dcaf0"><i class="fas fa-info-circle"></i></div>
                                            Jurusan TI
                                            <i class="fas fa-chevron-right ms-auto text-muted" style="font-size:.75rem"></i>
                                        </a>
                                        <a href="landing/programming.php" class="quicklink">
                                            <div class="ql-icon" style="background:#20c997"><i class="fas fa-laptop-code"></i></div>
                                            Programming
                                            <i class="fas fa-chevron-right ms-auto text-muted" style="font-size:.75rem"></i>
                                        </a>
                                        <a href="landing/faq.php" class="quicklink">
                                            <div class="ql-icon" style="background:#adb5bd"><i class="fas fa-question-circle"></i></div>
                                            FAQ
                                            <i class="fas fa-chevron-right ms-auto text-muted" style="font-size:.75rem"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Aktivitas Terbaru -->
                            <div class="card mb-3">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h4 class="card-title mb-0">Aktivitas Terbaru</h4>
                                    <span class="counter-badge">Live</span>
                                </div>
                                <div class="card-body">
                                    <div class="activity-item">
                                        <div class="activity-dot" style="background:#198754"><i class="fas fa-credit-card" style="font-size:12px"></i></div>
                                        <div>
                                            <div style="font-size:.88rem"><strong>Najwan</strong> melakukan pembayaran kas</div>
                                            <div class="activity-meta">5 menit lalu</div>
                                        </div>
                                    </div>
                                    <div class="activity-item">
                                        <div class="activity-dot" style="background:#0d6efd"><i class="fas fa-user-plus" style="font-size:12px"></i></div>
                                        <div>
                                            <div style="font-size:.88rem"><strong>Sistem</strong> memperbarui data anggota</div>
                                            <div class="activity-meta">1 jam lalu</div>
                                        </div>
                                    </div>
                                    <div class="activity-item">
                                        <div class="activity-dot" style="background:#fd7e14"><i class="fas fa-comment" style="font-size:12px"></i></div>
                                        <div>
                                            <div style="font-size:.88rem"><strong>Raihan</strong> membalas topik di forum</div>
                                            <div class="activity-meta">2 jam lalu</div>
                                        </div>
                                    </div>
                                    <div class="activity-item">
                                        <div class="activity-dot" style="background:#6f42c1"><i class="fas fa-file-export" style="font-size:12px"></i></div>
                                        <div>
                                            <div style="font-size:.88rem"><strong>Operator</strong> mengexport laporan PDF</div>
                                            <div class="activity-meta">Kemarin</div>
                                        </div>
                                    </div>
                                    <div class="activity-item">
                                        <div class="activity-dot" style="background:#20c997"><i class="fas fa-check-circle" style="font-size:12px"></i></div>
                                        <div>
                                            <div style="font-size:.88rem"><strong>Ahmad Fauzi</strong> verifikasi pembayaran</div>
                                            <div class="activity-meta">Kemarin</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- ===== PROGRESS + ROADMAP ===== -->
                    <div class="row g-3 mb-4">

                        <!-- Progress Pembayaran -->
                        <div class="col-md-5">
                            <div class="card h-100">
                                <div class="card-header">
                                    <h4 class="card-title">Progress Pembayaran Anggota</h4>
                                    <p class="card-category">Status pembayaran kas bulan ini</p>
                                </div>
                                <div class="card-body">
                                    <div class="prog-item">
                                        <div class="d-flex justify-content-between"><span class="prog-name">Najwan Caesar</span><span class="prog-val">100%</span></div>
                                        <div class="progress" style="height:6px">
                                            <div class="progress-bar bg-success" style="width:100%"></div>
                                        </div>
                                    </div>
                                    <div class="prog-item">
                                        <div class="d-flex justify-content-between"><span class="prog-name">Ahmad Fauzi</span><span class="prog-val">100%</span></div>
                                        <div class="progress" style="height:6px">
                                            <div class="progress-bar bg-success" style="width:100%"></div>
                                        </div>
                                    </div>
                                    <div class="prog-item">
                                        <div class="d-flex justify-content-between"><span class="prog-name">Raihan Ananda</span><span class="prog-val">100%</span></div>
                                        <div class="progress" style="height:6px">
                                            <div class="progress-bar bg-success" style="width:100%"></div>
                                        </div>
                                    </div>
                                    <div class="prog-item">
                                        <div class="d-flex justify-content-between"><span class="prog-name">Danar Wahyu</span><span class="prog-val">75%</span></div>
                                        <div class="progress" style="height:6px">
                                            <div class="progress-bar bg-warning" style="width:75%"></div>
                                        </div>
                                    </div>
                                    <div class="prog-item">
                                        <div class="d-flex justify-content-between"><span class="prog-name">Hagi Sugara</span><span class="prog-val">75%</span></div>
                                        <div class="progress" style="height:6px">
                                            <div class="progress-bar bg-warning" style="width:75%"></div>
                                        </div>
                                    </div>
                                    <div class="prog-item">
                                        <div class="d-flex justify-content-between"><span class="prog-name">Ferdi Ferdiansyah</span><span class="prog-val">50%</span></div>
                                        <div class="progress" style="height:6px">
                                            <div class="progress-bar bg-info" style="width:50%"></div>
                                        </div>
                                    </div>
                                    <div class="prog-item">
                                        <div class="d-flex justify-content-between"><span class="prog-name">Azmi Anindya</span><span class="prog-val">50%</span></div>
                                        <div class="progress" style="height:6px">
                                            <div class="progress-bar bg-info" style="width:50%"></div>
                                        </div>
                                    </div>
                                    <div class="prog-item">
                                        <div class="d-flex justify-content-between"><span class="prog-name">Apprilia Dwiyani</span><span class="prog-val">25%</span></div>
                                        <div class="progress" style="height:6px">
                                            <div class="progress-bar bg-danger" style="width:25%"></div>
                                        </div>
                                    </div>
                                    <div class="text-center mt-2">
                                        <small class="text-muted">+ 6 anggota lainnya &mdash; <a href="auth/login.php">Lihat semua</a></small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tech Stack + Roadmap -->
                        <div class="col-md-7">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h4 class="card-title">Teknologi yang Digunakan</h4>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex flex-wrap gap-2">
                                        <span class="tech-pill"><i class="fab fa-php text-primary"></i> PHP 8+</span>
                                        <span class="tech-pill"><i class="fas fa-database text-success"></i> MySQL</span>
                                        <span class="tech-pill"><i class="fab fa-bootstrap" style="color:#7952b3"></i> Bootstrap 5</span>
                                        <span class="tech-pill"><i class="fab fa-js-square text-warning"></i> JavaScript</span>
                                        <span class="tech-pill"><i class="fab fa-html5 text-danger"></i> HTML5</span>
                                        <span class="tech-pill"><i class="fab fa-css3-alt text-info"></i> CSS3</span>
                                        <span class="tech-pill"><i class="fab fa-jquery" style="color:#0769ad"></i> jQuery</span>
                                        <span class="tech-pill"><i class="fas fa-table text-secondary"></i> DataTables</span>
                                        <span class="tech-pill"><i class="fas fa-barcode text-dark"></i> html5-qrcode</span>
                                        <span class="tech-pill"><i class="fas fa-file-excel text-success"></i> Export Excel</span>
                                        <span class="tech-pill"><i class="fas fa-file-pdf text-danger"></i> Export PDF</span>
                                        <span class="tech-pill"><i class="fas fa-chart-bar" style="color:#6f42c1"></i> Google Charts</span>
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Roadmap Pengembangan</h4>
                                    <p class="card-category">Fitur yang sudah ada &amp; yang akan datang</p>
                                </div>
                                <div class="card-body">
                                    <div class="timeline">
                                        <div class="tl-item">
                                            <div class="tl-dot" style="color:#198754;background:#198754"></div>
                                            <div class="tl-label text-success">Selesai</div>
                                            <div class="tl-title">Dashboard & Manajemen Kas</div>
                                            <div class="tl-desc">Pencatatan pemasukan/pengeluaran, laporan neraca.</div>
                                        </div>
                                        <div class="tl-item">
                                            <div class="tl-dot" style="color:#198754;background:#198754"></div>
                                            <div class="tl-label text-success">Selesai</div>
                                            <div class="tl-title">Sistem Pembayaran & Scan Barcode</div>
                                            <div class="tl-desc">Pembayaran, verifikasi bukti, dan scan QR/barcode.</div>
                                        </div>
                                        <div class="tl-item">
                                            <div class="tl-dot" style="color:#198754;background:#198754"></div>
                                            <div class="tl-label text-success">Selesai</div>
                                            <div class="tl-title">Forum & Landing Pages</div>
                                            <div class="tl-desc">Diskusi kelas, halaman organisasi, piket, dan struktur.</div>
                                        </div>
                                        <div class="tl-item">
                                            <div class="tl-dot" style="color:#fd7e14;background:#fd7e14"></div>
                                            <div class="tl-label" style="color:#fd7e14">Dalam Pengembangan</div>
                                            <div class="tl-title">Notifikasi Real-time & Mobile View</div>
                                            <div class="tl-desc">Push notification dan optimasi tampilan mobile.</div>
                                        </div>
                                        <div class="tl-item">
                                            <div class="tl-dot" style="color:#adb5bd;background:#adb5bd"></div>
                                            <div class="tl-label text-muted">Akan Datang</div>
                                            <div class="tl-title">Integrasi API Pembayaran Eksternal</div>
                                            <div class="tl-desc">Koneksi ke gateway pembayaran (QRIS, transfer bank).</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ===== CTA BOTTOM ===== -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card" style="background:linear-gradient(135deg,#1a1f3a,#0a2540);color:#fff;border:none;">
                                <div class="card-body p-4">
                                    <div class="row align-items-center">
                                        <div class="col-md-8">
                                            <h4 class="fw-bold mb-1" style="color:#fff">Siap Mengelola Kas Kelas?</h4>
                                            <p style="opacity:.8;margin-bottom:0">Masuk dan mulai kelola transaksi, laporan, dan komunikasi kelas dalam satu platform.</p>
                                        </div>
                                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                            <a href="auth/login.php" class="btn btn-primary btn-lg me-2">
                                                <i class="fas fa-sign-in-alt me-2"></i>Login
                                            </a>
                                            <a href="landing/contact.php" class="btn btn-outline-light btn-lg">Kontak</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div><!-- end page-inner -->
            </div><!-- end container -->

            <footer class="footer">
                <?php include "landing/layout_landing/footer.php"; ?>
            </footer>
        </div><!-- end main-panel -->
    </div><!-- end wrapper -->

    <!--   Core JS Files   -->
    <script src="assets/js/core/popper.min.js"></script>
    <script src="assets/js/core/bootstrap.min.js"></script>
    <script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
    <script src="assets/js/plugin/chart.js/chart.min.js"></script>
    <script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>
    <script src="assets/js/plugin/chart-circle/circles.min.js"></script>
    <script src="assets/js/plugin/datatables/datatables.min.js"></script>
    <script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>
    <script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>
    <script src="assets/js/kaiadmin.min.js"></script>

    <script>
        // Animated counter untuk hero stats
        function animateCount(el, target, duration) {
            let start = 0;
            const step = Math.ceil(target / (duration / 16));
            const timer = setInterval(() => {
                start += step;
                if (start >= target) {
                    start = target;
                    clearInterval(timer);
                }
                el.textContent = start;
            }, 16);
        }
        document.addEventListener('DOMContentLoaded', function() {
            const ctr = document.getElementById('ctr-users');
            if (ctr) animateCount(ctr, 14, 800);
        });
    </script>
</body>

</html>