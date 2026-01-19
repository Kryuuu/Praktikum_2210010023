<?php
// Handle Delete
if (isset($_GET['act']) && $_GET['act'] == 'hapus' && isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM mata_pelajaran WHERE id_mapel='$id'");
    echo "<script>alert('Data berhasil dihapus!'); window.location='?page=mapel';</script>";
}

// Handle Form Submit
if (isset($_POST['simpan'])) {
    $kode = anti_injection($_POST['kode_mapel']);
    $nama = anti_injection($_POST['nama_mapel']);
    $kkm = anti_injection($_POST['kkm']);

    if (isset($_POST['id_mapel']) && !empty($_POST['id_mapel'])) {
        $id = $_POST['id_mapel'];
        mysqli_query($koneksi, "UPDATE mata_pelajaran SET kode_mapel='$kode', nama_mapel='$nama', kkm='$kkm' WHERE id_mapel='$id'");
    } else {
        mysqli_query($koneksi, "INSERT INTO mata_pelajaran (kode_mapel, nama_mapel, kkm) VALUES ('$kode', '$nama', '$kkm')");
    }
    echo "<script>alert('Data berhasil disimpan!'); window.location='?page=mapel';</script>";
}

// Edit Data
$edit_data = null;
if (isset($_GET['act']) && $_GET['act'] == 'edit' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $q_edit = mysqli_query($koneksi, "SELECT * FROM mata_pelajaran WHERE id_mapel='$id'");
    $edit_data = mysqli_fetch_assoc($q_edit);
}
?>

<h3>Manajemen Mata Pelajaran</h3>
<hr>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <?= $edit_data ? 'Edit Mapel' : 'Tambah Mapel' ?>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="id_mapel" value="<?= $edit_data['id_mapel'] ?? '' ?>">
                    <div class="mb-3">
                        <label>Kode Mapel</label>
                        <input type="text" name="kode_mapel" class="form-control"
                            value="<?= $edit_data['kode_mapel'] ?? '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama Mapel</label>
                        <input type="text" name="nama_mapel" class="form-control"
                            value="<?= $edit_data['nama_mapel'] ?? '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>KKM</label>
                        <input type="number" name="kkm" class="form-control" value="<?= $edit_data['kkm'] ?? 75 ?>">
                    </div>
                    <button type="submit" name="simpan" class="btn btn-primary w-100">Simpan</button>
                    <?= $edit_data ? '<a href="?page=mapel" class="btn btn-secondary w-100 mt-2">Batal</a>' : '' ?>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Mapel</th>
                            <th>KKM</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $q = mysqli_query($koneksi, "SELECT * FROM mata_pelajaran ORDER BY nama_mapel ASC");
                        while ($row = mysqli_fetch_assoc($q)):
                            ?>
                            <tr>
                                <td>
                                    <?= $no++ ?>
                                </td>
                                <td>
                                    <?= $row['kode_mapel'] ?>
                                </td>
                                <td>
                                    <?= $row['nama_mapel'] ?>
                                </td>
                                <td>
                                    <?= $row['kkm'] ?>
                                </td>
                                <td>
                                    <a href="?page=mapel&act=edit&id=<?= $row['id_mapel'] ?>"
                                        class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                    <a href="?page=mapel&act=hapus&id=<?= $row['id_mapel'] ?>" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Hapus mapel ini?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>