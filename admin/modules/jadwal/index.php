<?php
// Handle Delete
if (isset($_GET['act']) && $_GET['act'] == 'hapus' && isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM jadwal_pelajaran WHERE id_jadwal='$id'");
    echo "<script>alert('Jadwal berhasil dihapus!'); window.location='?page=jadwal';</script>";
}

// Handle Form Submit
if (isset($_POST['simpan'])) {
    $id_kelas = $_POST['id_kelas'];
    $id_mapel = $_POST['id_mapel'];
    $id_guru = $_POST['id_guru'];
    $hari = $_POST['hari'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    
    // Simple validation could be added here to check for conflicts
    
    if (isset($_POST['id_jadwal']) && !empty($_POST['id_jadwal'])) {
        $id = $_POST['id_jadwal'];
        mysqli_query($koneksi, "UPDATE jadwal_pelajaran SET id_kelas='$id_kelas', id_mapel='$id_mapel', id_guru='$id_guru', hari='$hari', jam_mulai='$jam_mulai', jam_selesai='$jam_selesai' WHERE id_jadwal='$id'");
    } else {
        mysqli_query($koneksi, "INSERT INTO jadwal_pelajaran (id_kelas, id_mapel, id_guru, hari, jam_mulai, jam_selesai) VALUES ('$id_kelas', '$id_mapel', '$id_guru', '$hari', '$jam_mulai', '$jam_selesai')");
    }
    echo "<script>alert('Jadwal berhasil disimpan!'); window.location='?page=jadwal';</script>";
}

$edit_data = null;
if (isset($_GET['act']) && $_GET['act'] == 'edit' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $q_edit = mysqli_query($koneksi, "SELECT * FROM jadwal_pelajaran WHERE id_jadwal='$id'");
    $edit_data = mysqli_fetch_assoc($q_edit);
}

// Fetch Master Data
$q_kelas = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY tingkat ASC, nama_kelas ASC");
$q_mapel = mysqli_query($koneksi, "SELECT * FROM mata_pelajaran ORDER BY nama_mapel ASC");
$q_guru = mysqli_query($koneksi, "SELECT * FROM guru ORDER BY nama_guru ASC");
$days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
?>

<h3>Manajemen Jadwal Pelajaran</h3>
<hr>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <?= $edit_data ? 'Edit Jadwal' : 'Tambah Jadwal' ?>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="id_jadwal" value="<?= $edit_data['id_jadwal'] ?? '' ?>">
                    
                    <div class="mb-3">
                        <label>Kelas</label>
                        <select name="id_kelas" class="form-select" required>
                            <option value="">-- Pilih Kelas --</option>
                            <?php foreach($q_kelas as $k): ?>
                                <option value="<?= $k['id_kelas'] ?>" <?= ($edit_data['id_kelas']??'')==$k['id_kelas']?'selected':'' ?>>
                                    <?= $k['nama_kelas'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Mata Pelajaran</label>
                        <select name="id_mapel" class="form-select" required>
                            <option value="">-- Pilih Mapel --</option>
                            <?php foreach($q_mapel as $m): ?>
                                <option value="<?= $m['id_mapel'] ?>" <?= ($edit_data['id_mapel']??'')==$m['id_mapel']?'selected':'' ?>>
                                    <?= $m['nama_mapel'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Guru Pengajar</label>
                        <select name="id_guru" class="form-select" required>
                            <option value="">-- Pilih Guru --</option>
                            <?php foreach($q_guru as $g): ?>
                                <option value="<?= $g['id_guru'] ?>" <?= ($edit_data['id_guru']??'')==$g['id_guru']?'selected':'' ?>>
                                    <?= $g['nama_guru'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                     <div class="mb-3">
                        <label>Hari</label>
                        <select name="hari" class="form-select" required>
                            <?php foreach($days as $d): ?>
                                <option value="<?= $d ?>" <?= ($edit_data['hari']??'')==$d?'selected':'' ?>><?= $d ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-6 mb-3">
                            <label>Jam Mulai</label>
                            <input type="time" name="jam_mulai" class="form-control" value="<?= $edit_data['jam_mulai'] ?? '' ?>" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label>Jam Selesai</label>
                            <input type="time" name="jam_selesai" class="form-control" value="<?= $edit_data['jam_selesai'] ?? '' ?>" required>
                        </div>
                    </div>

                    <button type="submit" name="simpan" class="btn btn-success w-100">Simpan</button>
                    <?= $edit_data ? '<a href="?page=jadwal" class="btn btn-secondary w-100 mt-2">Batal</a>' : '' ?>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <table class="table table-bordered table-striped table-sm">
                    <thead class="table-dark">
                        <tr>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Kelas</th>
                            <th>Mapel - Guru</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $q = mysqli_query($koneksi, "
                            SELECT j.*, k.nama_kelas, m.nama_mapel, g.nama_guru 
                            FROM jadwal_pelajaran j
                            JOIN kelas k ON j.id_kelas = k.id_kelas
                            JOIN mata_pelajaran m ON j.id_mapel = m.id_mapel
                            JOIN guru g ON j.id_guru = g.id_guru
                            ORDER BY FIELD(j.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'), j.jam_mulai ASC
                        ");
                        if(mysqli_num_rows($q) > 0):
                            while($row = mysqli_fetch_assoc($q)):
                        ?>
                        <tr>
                            <td><?= $row['hari'] ?></td>
                            <td><?= substr($row['jam_mulai'],0,5) ?> - <?= substr($row['jam_selesai'],0,5) ?></td>
                            <td class="fw-bold"><?= $row['nama_kelas'] ?></td>
                            <td>
                                <strong><?= $row['nama_mapel'] ?></strong><br>
                                <small class="text-muted"><?= $row['nama_guru'] ?></small>
                            </td>
                            <td>
                                <a href="?page=jadwal&act=edit&id=<?= $row['id_jadwal'] ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                <a href="?page=jadwal&act=hapus&id=<?= $row['id_jadwal'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus jadwal ini?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php 
                            endwhile; 
                        else:
                        ?>
                            <tr><td colspan="5" class="text-center">Belum ada jadwal pelajaran.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
