<h3>Dashboard</h3>
<p>Selamat datang, <strong>
        <?= $_SESSION['nama'] ?>
    </strong> (
    <?= ucfirst($_SESSION['role']) ?>)
</p>

<div class="row mt-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Siswa</h5>
                <p class="card-text h2">
                    <?php
                    $q = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM siswa");
                    echo mysqli_fetch_assoc($q)['total'];
                    ?>
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Guru</h5>
                <p class="card-text h2">
                    <?php
                    $q = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM guru");
                    echo mysqli_fetch_assoc($q)['total'];
                    ?>
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Kelas</h5>
                <p class="card-text h2">
                    <?php
                    $q = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM kelas");
                    echo mysqli_fetch_assoc($q)['total'];
                    ?>
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger mb-3">
            <div class="card-body">
                <h5 class="card-title">Mapel</h5>
                <p class="card-text h2">
                    <?php
                    $q = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM mata_pelajaran");
                    echo mysqli_fetch_assoc($q)['total'];
                    ?>
                </p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i> Persentase Siswa (L/P)</h5>
            </div>
            <div class="card-body">
                <canvas id="chartSiswa"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="alert alert-info">
            <h5><i class="fas fa-info-circle"></i> Informasi Sistem</h5>
            Aplikasi Manajemen Sekolah ini dalam tahap pengembangan (Praktikum).
            Gunakan menu di sebelah kiri untuk mengelola data.
        </div>
    </div>
</div>

<?php
// Ambil data untuk chart
$q_l = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM siswa WHERE jenis_kelamin='L'");
$jml_l = mysqli_fetch_assoc($q_l)['total'];

$q_p = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM siswa WHERE jenis_kelamin='P'");
$jml_p = mysqli_fetch_assoc($q_p)['total'];
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartSiswa').getContext('2d');
    const chartSiswa = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Laki-laki', 'Perempuan'],
            datasets: [{
                data: [<?= $jml_l ?>, <?= $jml_p ?>],
                backgroundColor: [
                    '#0d6efd',
                    '#d63384'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });
</script>