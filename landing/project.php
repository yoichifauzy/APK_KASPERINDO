<?php
// landing/project.php
// Project gallery page (Landing) — Kaiadmin style
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Project - KASPER</title>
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
                urls: ["../assets/css/fonts.min.css"]
            },
            active: function() {
                sessionStorage.fonts = true;
            }
        });
    </script>

    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assets/css/plugins.min.css" />
    <link rel="stylesheet" href="../assets/css/kaiadmin.min.css" />

    <style>
        .project-hero {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.08);
        }

        .project-hero .hero-inner {
            padding: 1.25rem;
            background: linear-gradient(135deg, rgba(13, 110, 253, 0.10), rgba(102, 16, 242, 0.10));
            border: 1px solid rgba(15, 23, 42, 0.06);
        }

        .project-card {
            border-radius: 12px;
            overflow: hidden;
        }

        .project-thumb {
            width: 100%;
            height: 160px;
            object-fit: cover;
            display: block;
        }

        @media (max-width: 576px) {
            .project-thumb {
                height: 140px;
            }
        }

        .project-meta {
            display: flex;
            gap: .5rem;
            flex-wrap: wrap;
        }

        .project-meta .badge {
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <?php include_once __DIR__ . '/layout_landing/sidebar.php'; ?>
        <div class="main-panel">
            <div class="main-header">
                <div class="main-header-logo">
                    <div class="logo-header" data-background-color="dark">
                        <a href="../index.php" class="logo"><img src="../assets/img/kasper.svg" alt="navbar brand" class="navbar-brand" height="20" /></a>
                        <div class="nav-toggle"><button class="btn btn-toggle toggle-sidebar"><i class="gg-menu-right"></i></button><button class="btn btn-toggle sidenav-toggler"><i class="gg-menu-left"></i></button></div>
                        <button class="topbar-toggler more"><i class="gg-more-vertical-alt"></i></button>
                    </div>
                </div>

                <?php include_once __DIR__ . '/layout_landing/navbar.php'; ?>
            </div>

            <div class="container">
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Project</h3>
                        <ul class="breadcrumbs mb-3">
                            <li class="nav-home"><a href="../index.php"><i class="icon-home"></i></a></li>
                            <li class="separator"><i class="icon-arrow-right"></i></li>
                            <li class="nav-item"><a href="#">Landing</a></li>
                            <li class="separator"><i class="icon-arrow-right"></i></li>
                            <li class="nav-item"><a href="#">Project</a></li>
                        </ul>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="project-hero">
                                <div class="hero-inner">
                                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                                        <div>
                                            <h4 class="mb-1">Galeri Project</h4>
                                            <p class="text-muted mb-0">Contoh tampilan modul dan UI yang ada di aplikasi APK_KAS.</p>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <a class="btn btn-primary btn-sm" href="<?php echo app_url('auth/login.php'); ?>">Login</a>
                                            <a class="btn btn-outline-secondary btn-sm" href="<?php echo app_url('landing/faq.php'); ?>">FAQ</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php
                    $projects = [
                        [
                            'title' => 'Dashboard & Ringkasan',
                            'tag' => 'Dashboard',
                            'img' => '../assets/img/examples/example1-300x300.jpg',
                            'desc' => 'Ringkasan data dan komponen statistik.'
                        ],
                        [
                            'title' => 'Laporan & Grafik',
                            'tag' => 'Chart',
                            'img' => '../assets/img/examples/example5-300x300.jpg',
                            'desc' => 'Visualisasi arus kas dan ringkasan bulanan.'
                        ],
                        [
                            'title' => 'Kas & Pembayaran',
                            'tag' => 'Finance',
                            'img' => '../assets/img/examples/product2.jpg',
                            'desc' => 'Manajemen pemasukan/pengeluaran dan histori pembayaran.'
                        ],
                        [
                            'title' => 'Forum Diskusi',
                            'tag' => 'Forum',
                            'img' => '../assets/img/examples/example10-300x300.jpg',
                            'desc' => 'Diskusi topik, kategori, dan interaksi pengguna.'
                        ],
                        [
                            'title' => 'Kaspermod',
                            'tag' => 'Social',
                            'img' => '../assets/img/examples/example12-300x300.jpg',
                            'desc' => 'Feed, interaksi, dan notifikasi sosial (opsional).'
                        ],
                        [
                            'title' => 'Kalender & Agenda',
                            'tag' => 'Calendar',
                            'img' => '../assets/img/examples/example7-300x300.jpg',
                            'desc' => 'Pengingat event dan agenda kegiatan.'
                        ],
                        [
                            'title' => 'Manajemen User',
                            'tag' => 'Admin',
                            'img' => '../assets/img/examples/example3-300x300.jpg',
                            'desc' => 'Kelola user/operator/admin dan akses role.'
                        ],
                        [
                            'title' => 'Scan Barcode',
                            'tag' => 'Scanner',
                            'img' => '../assets/img/examples/example9-300x300.jpg',
                            'desc' => 'Dukungan scan barcode untuk transaksi tertentu.'
                        ],
                    ];
                    ?>

                    <div class="row g-3">
                        <?php foreach ($projects as $p): ?>
                            <div class="col-6 col-md-4 col-lg-3">
                                <div class="card project-card h-100">
                                    <img class="project-thumb" src="<?php echo htmlspecialchars($p['img']); ?>" alt="<?php echo htmlspecialchars($p['title']); ?>" />
                                    <div class="card-body">
                                        <div class="project-meta mb-2">
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><?php echo htmlspecialchars($p['tag']); ?></span>
                                        </div>
                                        <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($p['title']); ?></h6>
                                        <p class="text-muted small mb-0"><?php echo htmlspecialchars($p['desc']); ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                </div>
            </div>

            <?php include_once __DIR__ . '/layout_landing/footer.php'; ?>
        </div>
    </div>

    <script src="../assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="../assets/js/core/popper.min.js"></script>
    <script src="../assets/js/core/bootstrap.min.js"></script>
    <script src="../assets/js/kaiadmin.min.js"></script>
</body>

</html>