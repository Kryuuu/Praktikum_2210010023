<?php
// Handle Delete
if (isset($_GET['act']) && $_GET['act'] == 'hapus' && isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM siswa WHERE id_siswa='$id'");
    echo "<script>alert('Data berhasil dihapus!'); window.location='?page=siswa';</script>";
}

// Handle Form Submit
if (isset($_POST['simpan'])) {
    $nis = anti_injection($_POST['nis']);
    $nama = anti_injection($_POST['nama_siswa']);
    $jk = anti_injection($_POST['jenis_kelamin']);
    $kelas = anti_injection($_POST['id_kelas']); // Allow null? Usually required.
    $alamat = anti_injection($_POST['alamat']);

    if (isset($_POST['id_siswa']) && !empty($_POST['id_siswa'])) {
        $id = $_POST['id_siswa'];
        mysqli_query($koneksi, "UPDATE siswa SET nis='$nis', nama_siswa='$nama', jenis_kelamin='$jk', id_kelas='$kelas', alamat='$alamat' WHERE id_siswa='$id'");
    } else {
        mysqli_query($koneksi, "INSERT INTO siswa (nis, nama_siswa, jenis_kelamin, id_kelas, alamat) VALUES ('$nis', '$nama', '$jk', '$kelas', '$alamat')");
    }
    echo "<script>alert('Data berhasil disimpan!'); window.location='?page=siswa';</script>";
}

$edit_data = null;
if (isset($_GET['act']) && $_GET['act'] == 'edit' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $q_edit = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id_siswa='$id'");
    $edit_data = mysqli_fetch_assoc($q_edit);
}

// Get Data Kelas for Dropdown
$q_kelas = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY tingkat ASC, nama_kelas ASC");
?>

<h3>Manajemen Data Siswa</h3>
<hr>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <?= $edit_data ? 'Edit Siswa' : 'Tambah Siswa' ?>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="id_siswa" value="<?= $edit_data['id_siswa'] ?? '' ?>">
                    <div class="mb-3">
                        <label>NIS</label>
                        <input type="text" name="nis" class="form-control" value="<?= $edit_data['nis'] ?? '' ?>"
                            required>
                    </div>
                    <div class="mb-3">
                        <label>Nama Siswa</label>
                        <input type="text" name="nama_siswa" class="form-control"
                            value="<?= $edit_data['nama_siswa'] ?? '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select">
                            <option value="L" <?= ($edit_data['jenis_kelamin'] ?? '') == 'L' ? 'selected' : '' ?>>Laki-laki
                            </option>
                            <option value="P" <?= ($edit_data['jenis_kelamin'] ?? '') == 'P' ? 'selected' : '' ?>>Perempuan
                            </option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Kelas</label>
                        <select name="id_kelas" class="form-select" required>
                            <option value="">-- Pilih Kelas --</option>
                            <?php foreach ($q_kelas as $k): ?>
                                <option value="<?= $k['id_kelas'] ?>" <?= ($edit_data['id_kelas'] ?? '') == $k['id_kelas'] ? 'selected' : '' ?>>
                                    <?= $k['nama_kelas'] ?> (
                                    <?= $k['jurusan'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control"
                            rows="3"><?= $edit_data['alamat'] ?? '' ?></textarea>
                    </div>
                    <button type="submit" name="simpan" class="btn btn-primary w-100">Simpan</button>
                    <?= $edit_data ? '<a href="?page=siswa" class="btn btn-secondary w-100 mt-2">Batal</a>' : '' ?>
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
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>L/P</th>
                            <th>Kelas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Pagination logic could be added here, currently simple list
                        $no = 1;
                        $q = mysqli_query($koneksi, "
                            SELECT s.*, k.nama_kelas 
                            FROM siswa s 
                            LEFT JOIN kelas k ON s.id_kelas = k.id_kelas 
                            ORDER BY s.id_siswa DESC LIMIT 50"); // Limit 50 for performance
                        while ($row = mysqli_fetch_assoc($q)):
                            ?>
                            <tr>
                                <td>
                                    <?= $no++ ?>
                                </td>
                                <td>
                                    <?= $row['nis'] ?>
                                </td>
                                <td>
                                    <?= $row['nama_siswa'] ?>
                                </td>
                                <td>
                                    <?= $row['jenis_kelamin'] ?>
                                </td>
                                <td>
                                    <?= $row['nama_kelas'] ?>
                                </td>
                                <td>
                                    <a href="?page=siswa&act=edit&id=<?= $row['id_siswa'] ?>"
                                        class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                    <a href="?page=siswa&act=hapus&id=<?= $row['id_siswa'] ?>" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Hapus siswa ini?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <small class="text-muted">* Menampilkan max 50 data siswa terbaru.</small>
            </div>
        </div>
    </div>
</div>