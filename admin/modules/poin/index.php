<?php
// Handle Insert Prestasi
if (isset($_POST['simpan_prestasi'])) {
    $id_siswa = $_POST['id_siswa'];
    $nama_pres = $_POST['nama_prestasi'];
    $poin = $_POST['poin'];
    $tgl = date('Y-m-d');
    
    mysqli_query($koneksi, "INSERT INTO poin_prestasi (id_siswa, tanggal, nama_prestasi, poin) VALUES ('$id_siswa', '$tgl', '$nama_pres', '$poin')");
    echo "<script>alert('Poin Prestasi berhasil ditambahkan!'); window.location='?page=poin';</script>";
}

// Handle Insert Pelanggaran
if (isset($_POST['simpan_pelanggaran'])) {
    $id_siswa = $_POST['id_siswa'];
    $jenis = $_POST['jenis_pelanggaran'];
    $poin = $_POST['poin']; // Should be stored as positive value usually, but meaning is minus
    $sanksi = $_POST['sanksi'];
    $tgl = date('Y-m-d');
    
    mysqli_query($koneksi, "INSERT INTO poin_pelanggaran (id_siswa, tanggal, jenis_pelanggaran, poin, sanksi) VALUES ('$id_siswa', '$tgl', '$jenis', '$poin', '$sanksi')");
    echo "<script>alert('Poin Pelanggaran berhasil dicatat!'); window.location='?page=poin';</script>";
}

// Search Siswa
$search = isset($_GET['q']) ? $_GET['q'] : '';
$siswa_result = null;
if ($search) {
    $siswa_result = mysqli_query($koneksi, "SELECT s.*, k.nama_kelas FROM siswa s JOIN kelas k ON s.id_kelas=k.id_kelas WHERE s.nama_siswa LIKE '%$search%' OR s.nis LIKE '%$search%' LIMIT 10");
}
?>

<h3>Poin Siswa (Prestasi & Pelanggaran)</h3>
<hr>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header bg-primary text-white">Cari Siswa</div>
            <div class="card-body">
                <form method="GET">
                    <input type="hidden" name="page" value="poin">
                    <div class="input-group">
                        <input type="text" name="q" class="form-control" placeholder="Cari Nama / NIS..." value="<?= $search ?>">
                        <button class="btn btn-secondary" type="submit">Cari</button>
                    </div>
                </form>
            </div>
        </div>

        <?php if($siswa_result && mysqli_num_rows($siswa_result) > 0): ?>
            <div class="list-group">
                <?php while($s = mysqli_fetch_assoc($siswa_result)): ?>
                    <button type="button" class="list-group-item list-group-item-action" data-bs-toggle="modal" data-bs-target="#modalInput<?= $s['id_siswa'] ?>">
                        <strong><?= $s['nama_siswa'] ?></strong> (<?= $s['nama_kelas'] ?>) <br>
                        <small>NIS: <?= $s['nis'] ?></small>
                    </button>

                    <!-- Modal Input Poin -->
                    <div class="modal fade" id="modalInput<?= $s['id_siswa'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Input Poin: <?= $s['nama_siswa'] ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <ul class="nav nav-tabs" id="myTab<?= $s['id_siswa'] ?>" role="tablist">
                                        <li class="nav-item">
                                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#prestasi<?= $s['id_siswa'] ?>">Prestasi</button>
                                        </li>
                                        <li class="nav-item">
                                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#pelanggaran<?= $s['id_siswa'] ?>">Pelanggaran</button>
                                        </li>
                                    </ul>
                                    <div class="tab-content pt-3">
                                        <!-- Prestasi Tab -->
                                        <div class="tab-pane fade show active" id="prestasi<?= $s['id_siswa'] ?>">
                                            <form method="POST">
                                                <input type="hidden" name="id_siswa" value="<?= $s['id_siswa'] ?>">
                                                <div class="mb-2">
                                                    <label>Nama Prestasi / Kegiatan</label>
                                                    <input type="text" name="nama_prestasi" class="form-control" required>
                                                </div>
                                                <div class="mb-2">
                                                    <label>Poin (+)</label>
                                                    <input type="number" name="poin" class="form-control" value="10" required>
                                                </div>
                                                <button type="submit" name="simpan_prestasi" class="btn btn-success w-100">Simpan Prestasi</button>
                                            </form>
                                        </div>
                                        <!-- Pelanggaran Tab -->
                                        <div class="tab-pane fade" id="pelanggaran<?= $s['id_siswa'] ?>">
                                            <form method="POST">
                                                <input type="hidden" name="id_siswa" value="<?= $s['id_siswa'] ?>">
                                                <div class="mb-2">
                                                    <label>Jenis Pelanggaran</label>
                                                    <input type="text" name="jenis_pelanggaran" class="form-control" required>
                                                </div>
                                                <div class="mb-2">
                                                    <label>Sanksi</label>
                                                    <input type="text" name="sanksi" class="form-control" required>
                                                </div>
                                                <div class="mb-2">
                                                    <label>Poin (-)</label>
                                                    <input type="number" name="poin" class="form-control" value="5" required>
                                                </div>
                                                <button type="submit" name="simpan_pelanggaran" class="btn btn-danger w-100">Simpan Pelanggaran</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php elseif($search): ?>
            <div class="alert alert-warning">Siswa tidak ditemukan.</div>
        <?php endif; ?>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-dark text-white">Riwayat Poin Terbaru</div>
            <div class="card-body">
                <table class="table table-sm table-striped">
                    <thead>
                        <tr>
                            <th>Siswa</th>
                            <th>Ket</th>
                            <th>Poin</th>
                            <th>Tgl</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Union query for history
                        $q_history = mysqli_query($koneksi, "
                            SELECT s.nama_siswa, p.nama_prestasi as ket, p.poin, p.tanggal, 'plus' as type 
                            FROM poin_prestasi p JOIN siswa s ON p.id_siswa=s.id_siswa
                            UNION ALL
                            SELECT s.nama_siswa, p.jenis_pelanggaran as ket, p.poin, p.tanggal, 'minus' as type 
                            FROM poin_pelanggaran p JOIN siswa s ON p.id_siswa=s.id_siswa
                            ORDER BY tanggal DESC, nama_siswa ASC LIMIT 10
                        ");
                        if(mysqli_num_rows($q_history) > 0):
                            while($h = mysqli_fetch_assoc($q_history)):
                        ?>
                        <tr>
                            <td><?= $h['nama_siswa'] ?></td>
                            <td><?= $h['ket'] ?></td>
                            <td>
                                <span class="badge bg-<?= $h['type']=='plus'?'success':'danger' ?>">
                                    <?= $h['type']=='plus' ? '+' : '-' ?><?= $h['poin'] ?>
                                </span>
                            </td>
                            <td><?= date('d/m', strtotime($h['tanggal'])) ?></td>
                        </tr>
                        <?php endwhile; 
                        else: ?>
                            <tr><td colspan="4" class="text-center">Belum ada data poin.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
