<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Manajemen Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: #f8f9fa;
        }

        .sidebar {
            min-height: 100vh;
            background: #343a40;
            color: white;
            padding-top: 20px;
        }

        .sidebar a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            display: block;
            padding: 10px 20px;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #0d6efd;
            color: white;
        }

        .sidebar .brand {
            font-size: 1.2rem;
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .content {
            padding: 20px;
        }
    </style>
</head>

<body>

    <div class="div container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar d-none d-md-block">
                <div class="brand">
                    <i class="fas fa-school me-2"></i> SISFO
                </div>
                <div class="text-center mb-3">
                    <small class="text-white-50">Role: <?= ucfirst($_SESSION['role']) ?></small>
                </div>

                <a href="?page=dashboard" class="<?= $page == 'dashboard' ? 'active' : '' ?>"><i
                        class="fas fa-tachometer-alt me-2"></i> Dashboard</a>

                <?php if ($_SESSION['role'] == 'admin'): ?>
                    <small class="text-uppercase text-muted ms-3 mt-3 d-block" style="font-size:0.75rem">Master Data</small>
                    <a href="?page=siswa" class="<?= $page == 'siswa' ? 'active' : '' ?>"><i
                            class="fas fa-user-graduate me-2"></i> Data Siswa</a>
                    <a href="?page=guru" class="<?= $page == 'guru' ? 'active' : '' ?>"><i
                            class="fas fa-chalkboard-teacher me-2"></i> Data Guru</a>
                    <a href="?page=kelas" class="<?= $page == 'kelas' ? 'active' : '' ?>"><i class="fas fa-door-open me-2"></i>
                        Data Kelas</a>
                    <a href="?page=mapel" class="<?= $page == 'mapel' ? 'active' : '' ?>"><i class="fas fa-book me-2"></i> Mata
                        Pelajaran</a>
                <?php endif; ?>

                <small class="text-uppercase text-muted ms-3 mt-3 d-block" style="font-size:0.75rem">Akademik</small>
                <a href="?page=jadwal" class="<?= $page == 'jadwal' ? 'active' : '' ?>"><i
                        class="fas fa-calendar-alt me-2"></i> Jadwal</a>
                <a href="?page=absensi" class="<?= $page == 'absensi' ? 'active' : '' ?>"><i
                        class="fas fa-user-check me-2"></i> Absensi</a>
                <a href="?page=poin" class="<?= $page == 'poin' ? 'active' : '' ?>"><i class="fas fa-star me-2"></i> Poin
                    Siswa</a>

                <?php if ($_SESSION['role'] == 'admin'): ?>
                    <small class="text-uppercase text-muted ms-3 mt-3 d-block" style="font-size:0.75rem">Laporan</small>
                    <a href="?page=laporan" class="<?= $page == 'laporan' ? 'active' : '' ?>"><i class="fas fa-file-alt me-2"></i>
                        Cetak Laporan</a>
                <?php endif; ?>

                <hr>
                <a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content">
                <!-- Navbar Mobile -->
                <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm mb-4 d-md-none">
                    <div class="container-fluid">
                        <span class="navbar-brand">SISFO Sekolah</span>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarNav">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarNav">
                            <ul class="navbar-nav">
                                <li class="nav-item"><a class="nav-link" href="?page=dashboard">Dashboard</a></li>
                                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </nav>

                <!-- Card Container -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <?php
                        // Routing Sederhana dengan Proteksi Role
                        if ($_SESSION['role'] == 'guru') {
                            // Whitelist halaman untuk Guru
                            $allowed_pages = ['dashboard', 'jadwal', 'absensi', 'poin'];
                            if (!in_array($page, $allowed_pages)) {
                                echo "<div class='alert alert-danger'>Akses ditolak! Anda tidak memiliki izin untuk mengakses halaman ini.</div>";
                                $page = 'blocked';
                            }
                        }

                        switch ($page) {
                            case 'dashboard':
                                include 'modules/dashboard.php';
                                break;

                            // Master Data (Admin Only)
                            case 'siswa':
                                include 'modules/siswa/index.php';
                                break;
                            case 'guru':
                                include 'modules/guru/index.php';
                                break;
                            case 'kelas':
                                include 'modules/kelas/index.php';
                                break;
                            case 'mapel':
                                include 'modules/mapel/index.php';
                                break;

                            // Akademik
                            case 'jadwal':
                                include 'modules/jadwal/index.php';
                                break;
                            case 'absensi':
                                include 'modules/absensi/index.php';
                                break;
                            case 'poin':
                                include 'modules/poin/index.php';
                                break;

                            // Laporan (Admin Only)
                            case 'laporan':
                                include 'modules/laporan/index.php';
                                break;

                            case 'blocked':
                                break;

                            default:
                                echo "<h3>Halaman tidak ditemukan!</h3>";
                                break;
                        }
                        ?>
                    </div>
                </div>

                <footer class="mt-4 text-center text-muted">
                    <small>&copy;
                        <?= date('Y') ?> Ahmad Shawity_Praktikum. All rights reserved.
                    </small>
                </footer>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>