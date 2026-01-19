<?php
// Determine date: Today or selected
$tanggal = isset($_POST['tanggal']) ? $_POST['tanggal'] : date('Y-m-d');
$id_kelas = isset($_GET['kelas']) ? $_GET['kelas'] : (isset($_POST['id_kelas']) ? $_POST['id_kelas'] : '');

// Handle Save Attendance
if (isset($_POST['simpan_absensi'])) {
    $id_kelas = $_POST['id_kelas'];
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status']; // Array [id_siswa => status]
    $ket = $_POST['keterangan']; // Array [id_siswa => ket]

    // Check if attendance already exists for this date & class triggers delete (simple overwrite)
    // Get students in this class to potentially clean up old records if needed, 
    // but easier to just Delete where id_siswa IN (select id_siswa from siswa where id_kelas=...) AND tanggal=...
    // simpler: Loop and UPSERT or Delete-Insert
    
    foreach ($status as $id_siswa => $stat) {
        $keterangan = anti_injection($ket[$id_siswa]);
        
        // Cek existing
        $cek = mysqli_query($koneksi, "SELECT * FROM absensi WHERE id_siswa='$id_siswa' AND tanggal='$tanggal'");
        if (mysqli_num_rows($cek) > 0) {
            mysqli_query($koneksi, "UPDATE absensi SET status='$stat', keterangan='$keterangan' WHERE id_siswa='$id_siswa' AND tanggal='$tanggal'");
        } else {
            mysqli_query($koneksi, "INSERT INTO absensi (id_siswa, tanggal, status, keterangan) VALUES ('$id_siswa', '$tanggal', '$stat', '$keterangan')");
        }
    }
    echo "<script>alert('Absensi berhasil disimpan!'); window.location='?page=absensi&kelas=$id_kelas&tgl=$tanggal';</script>";
}

// Get Classes
$q_kelas = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY tingkat ASC, nama_kelas ASC");
?>

<h3>Input Absensi Siswa</h3>
<div class="card mb-3">
    <div class="card-body">
        <form method="GET">
            <input type="hidden" name="page" value="absensi">
            <div class="row align-items-end">
                <div class="col-md-4">
                    <label>Pilih Kelas</label>
                    <select name="kelas" class="form-select" onchange="this.form.submit()">
                        <option value="">-- Pilih Kelas --</option>
                        <?php foreach($q_kelas as $k): ?>
                            <option value="<?= $k['id_kelas'] ?>" <?= $id_kelas==$k['id_kelas']?'selected':'' ?>>
                                <?= $k['nama_kelas'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                     <!-- Date filter via GET usually complex, let's just stick to today in input form usually -->
                </div>
            </div>
        </form>
    </div>
</div>

<?php if($id_kelas): ?>
    <form method="POST">
        <input type="hidden" name="id_kelas" value="<?= $id_kelas ?>">
        <div class="card">
            <div class="card-header bg-white">
                <div class="row">
                    <div class="col-md-6 pt-2">
                        <strong>Daftar Siswa</strong>
                    </div>
                    <div class="col-md-6">
                        <input type="date" name="tanggal" class="form-control" value="<?= $tanggal ?>" required>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th width="30%">Status Kehadiran</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        $q_siswa = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id_kelas='$id_kelas' ORDER BY nama_siswa ASC");
                        
                        while($s = mysqli_fetch_assoc($q_siswa)):
                            // Get existing status if any
                            $q_absen = mysqli_query($koneksi, "SELECT * FROM absensi WHERE id_siswa='$s[id_siswa]' AND tanggal='$tanggal'");
                            $absen = mysqli_fetch_assoc($q_absen);
                            $cur_stat = $absen ? $absen['status'] : 'Hadir'; // Default Hadir
                            $cur_ket = $absen ? $absen['keterangan'] : '';
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $s['nis'] ?></td>
                            <td><?= $s['nama_siswa'] ?></td>
                            <td>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status[<?= $s['id_siswa'] ?>]" value="Hadir" <?= $cur_stat=='Hadir'?'checked':'' ?>> <label>H</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status[<?= $s['id_siswa'] ?>]" value="Izin" <?= $cur_stat=='Izin'?'checked':'' ?>> <label>I</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status[<?= $s['id_siswa'] ?>]" value="Sakit" <?= $cur_stat=='Sakit'?'checked':'' ?>> <label>S</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status[<?= $s['id_siswa'] ?>]" value="Alpa" <?= $cur_stat=='Alpa'?'checked':'' ?>> <label>A</label>
                                </div>
                            </td>
                            <td>
                                <input type="text" name="keterangan[<?= $s['id_siswa'] ?>]" class="form-control form-control-sm" value="<?= $cur_ket ?>" placeholder="Ket.">
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <button type="submit" name="simpan_absensi" class="btn btn-primary mt-3"><i class="fas fa-save me-2"></i> Simpan Absensi</button>
            </div>
        </div>
    </form>
<?php endif; ?>
