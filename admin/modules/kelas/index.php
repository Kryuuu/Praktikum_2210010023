<?php
// Handle Delete
if (isset($_GET['act']) && $_GET['act'] == 'hapus' && isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM kelas WHERE id_kelas='$id'");
    echo "<script>alert('Data berhasil dihapus!'); window.location='?page=kelas';</script>";
}

// Handle Form Submit (Tambah & Edit)
if (isset($_POST['simpan'])) {
    $nama = anti_injection($_POST['nama_kelas']);
    $tingkat = anti_injection($_POST['tingkat']);
    $jurusan = anti_injection($_POST['jurusan']);
    $kapasitas = anti_injection($_POST['kapasitas']);

    if (isset($_POST['id_kelas']) && !empty($_POST['id_kelas'])) {
        // Edit
        $id = $_POST['id_kelas'];
        mysqli_query($koneksi, "UPDATE kelas SET nama_kelas='$nama', tingkat='$tingkat', jurusan='$jurusan', kapasitas='$kapasitas' WHERE id_kelas='$id'");
    } else {
        // Tambah
        mysqli_query($koneksi, "INSERT INTO kelas (nama_kelas, tingkat, jurusan, kapasitas) VALUES ('$nama', '$tingkat', '$jurusan', '$kapasitas')");
    }
    echo "<script>alert('Data berhasil disimpan!'); window.location='?page=kelas';</script>";
}

// Prepare Edit Data
$edit_data = null;
if (isset($_GET['act']) && $_GET['act'] == 'edit' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $q_edit = mysqli_query($koneksi, "SELECT * FROM kelas WHERE id_kelas='$id'");
    $edit_data = mysqli_fetch_assoc($q_edit);
}
?>

<h3>Manajemen Data Kelas</h3>
<hr>

<div class="row">
    <!-- Form Section -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <?= $edit_data ? '<i class="fas fa-edit"></i> Edit Kelas' : '<i class="fas fa-plus"></i> Tambah Kelas' ?>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="id_kelas" value="<?= $edit_data['id_kelas'] ?? '' ?>">
                    <div class="mb-3">
                        <label>Nama Kelas</label>
                        <input type="text" name="nama_kelas" class="form-control" placeholder="Contoh: X-IPA-1"
                            value="<?= $edit_data['nama_kelas'] ?? '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Tingkat</label>
                        <select name="tingkat" class="form-select">
                            <option value="X" <?= ($edit_data['tingkat'] ?? '') == 'X' ? 'selected' : '' ?>>X (Sepuluh)</option>
                            <option value="XI" <?= ($edit_data['tingkat'] ?? '') == 'XI' ? 'selected' : '' ?>>XI (Sebelas)
                            </option>
                            <option value="XII" <?= ($edit_data['tingkat'] ?? '') == 'XII' ? 'selected' : '' ?>>XII (Dua Belas)
                            </option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Jurusan</label>
                        <input type="text" name="jurusan" class="form-control" placeholder="IPA/IPS"
                            value="<?= $edit_data['jurusan'] ?? '' ?>">
                    </div>
                    <div class="mb-3">
                        <label>Kapasitas</label>
                        <input type="number" name="kapasitas" class="form-control"
                            value="<?= $edit_data['kapasitas'] ?? 30 ?>">
                    </div>
                    <button type="submit" name="simpan" class="btn btn-success w-100">Simpan</button>
                    <?php if ($edit_data): ?>
                        <a href="?page=kelas" class="btn btn-secondary w-100 mt-2">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Daftar Kelas</div>
            <div class="card-body">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Kelas</th>
                            <th>Tingkat</th>
                            <th>Jurusan</th>
                            <th>Kapasitas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $q = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY tingkat ASC, nama_kelas ASC");
                        while ($row = mysqli_fetch_assoc($q)):
                            ?>
                            <tr>
                                <td>
                                    <?= $no++ ?>
                                </td>
                                <td>
                                    <?= $row['nama_kelas'] ?>
                                </td>
                                <td>
                                    <?= $row['tingkat'] ?>
                                </td>
                                <td>
                                    <?= $row['jurusan'] ?>
                                </td>
                                <td>
                                    <?= $row['kapasitas'] ?>
                                </td>
                                <td>
                                    <a href="?page=kelas&act=edit&id=<?= $row['id_kelas'] ?>"
                                        class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                    <a href="?page=kelas&act=hapus&id=<?= $row['id_kelas'] ?>" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin hapus data ini?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>