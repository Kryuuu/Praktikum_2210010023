<?php
// Handle Delete
if (isset($_GET['act']) && $_GET['act'] == 'hapus' && isset($_GET['id'])) {
    $id = $_GET['id'];
    // Optional: Delete associated user account? 
    // For simplicity, we just delete the guru profile. In prod, we should delete user too.
    mysqli_query($koneksi, "DELETE FROM guru WHERE id_guru='$id'");
    echo "<script>alert('Data berhasil dihapus!'); window.location='?page=guru';</script>";
}

// Handle Form Submit
// Handle Form Submit
if (isset($_POST['simpan'])) {
    $nip = anti_injection($_POST['nip']);
    $nama = anti_injection($_POST['nama_guru']);
    $jk = anti_injection($_POST['jenis_kelamin']);
    $telp = anti_injection($_POST['no_telp']);
    $password_raw = $_POST['password'];

    // Check if NIP changed (for update)
    $old_nip = "";
    if (isset($_POST['id_guru']) && !empty($_POST['id_guru'])) {
        $id = $_POST['id_guru'];
        $q_old = mysqli_query($koneksi, "SELECT nip FROM guru WHERE id_guru='$id'");
        $old_row = mysqli_fetch_assoc($q_old);
        if ($old_row) {
            $old_nip = $old_row['nip'];
        }
    }

    if (isset($_POST['id_guru']) && !empty($_POST['id_guru'])) {
        // UPDATE GURU
        $id = $_POST['id_guru'];
        mysqli_query($koneksi, "UPDATE guru SET nip='$nip', nama_guru='$nama', jenis_kelamin='$jk', no_telp='$telp' WHERE id_guru='$id'");

        // Update User info if NIP changed or Password provided
        if (!empty($old_nip) && $old_nip != $nip) {
            mysqli_query($koneksi, "UPDATE users SET username='$nip' WHERE username='$old_nip'");
        }

        if (!empty($password_raw)) {
            $new_pass = md5($password_raw);
            // Check if user exists
            $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$nip'");
            if (mysqli_num_rows($cek) > 0) {
                mysqli_query($koneksi, "UPDATE users SET password='$new_pass' WHERE username='$nip'");
            } else {
                // Create if missing (e.g. data corrupt)
                $role = 'guru';
                mysqli_query($koneksi, "INSERT INTO users (username, password, nama_lengkap, role) VALUES ('$nip', '$new_pass', '$nama', '$role')");
            }
        }
    } else {
        // CREATE GURU
        $sql_guru = "INSERT INTO guru (nip, nama_guru, jenis_kelamin, no_telp) VALUES ('$nip', '$nama', '$jk', '$telp')";

        if (mysqli_query($koneksi, $sql_guru)) {
            // Determine Password: Custom OR Default (NIP)
            $final_pass = !empty($password_raw) ? md5($password_raw) : md5($nip);

            // Create User
            $username = $nip;
            $role = 'guru';

            $cek_user = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
            if (mysqli_num_rows($cek_user) == 0) {
                mysqli_query($koneksi, "INSERT INTO users (username, password, nama_lengkap, role) VALUES ('$username', '$final_pass', '$nama', '$role')");
                $msg = !empty($password_raw) ? "Password: (Sesuai Input)" : "Password: NIP";
                echo "<script>alert('Data Guru & Akun User berhasil dibuat! $msg'); window.location='?page=guru';</script>";
            } else {
                echo "<script>alert('Data Guru dibuat, tapi Username sudah ada.'); window.location='?page=guru';</script>";
            }
        } else {
            echo "<script>alert('Gagal menyimpan data!');</script>";
        }
        return;
    }
    echo "<script>alert('Data berhasil disimpan!'); window.location='?page=guru';</script>";
}

$edit_data = null;
if (isset($_GET['act']) && $_GET['act'] == 'edit' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $q_edit = mysqli_query($koneksi, "SELECT * FROM guru WHERE id_guru='$id'");
    $edit_data = mysqli_fetch_assoc($q_edit);
}
?>

<h3>Manajemen Data Guru</h3>
<div class="alert alert-info">
    <i class="fas fa-info-circle"></i> Saat menambahkan Guru baru, Anda bisa membuatkan <strong>Password
        Khusus</strong>. <br>
    Jika dikosongkan, password login otomatis diset sama dengan <strong>NIP</strong>.
</div>
<hr>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-success text-white">
                <?= $edit_data ? 'Edit Guru' : 'Tambah Guru' ?>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="id_guru" value="<?= $edit_data['id_guru'] ?? '' ?>">
                    <div class="mb-3">
                        <label>NIP (Username)</label>
                        <input type="text" name="nip" class="form-control" value="<?= $edit_data['nip'] ?? '' ?>"
                            required>
                    </div>
                    <div class="mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_guru" class="form-control"
                            value="<?= $edit_data['nama_guru'] ?? '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Password Login</label>
                        <input type="password" name="password" class="form-control"
                            placeholder="<?= $edit_data ? 'Isi jika ingin mengganti password' : 'Kosongkan = password default (NIP)' ?>">
                        <?php if ($edit_data): ?>
                            <small class="text-muted text-success">* Kosongkan jika tidak ingin mengubah password.</small>
                        <?php endif; ?>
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
                        <label>No. Telepon</label>
                        <input type="text" name="no_telp" class="form-control"
                            value="<?= $edit_data['no_telp'] ?? '' ?>">
                    </div>
                    <button type="submit" name="simpan" class="btn btn-primary w-100">Simpan</button>
                    <?= $edit_data ? '<a href="?page=guru" class="btn btn-secondary w-100 mt-2">Batal</a>' : '' ?>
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
                            <th>NIP</th>
                            <th>Nama Guru</th>
                            <th>L/P</th>
                            <th>Telp</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $q = mysqli_query($koneksi, "SELECT * FROM guru ORDER BY nama_guru ASC");
                        while ($row = mysqli_fetch_assoc($q)):
                            ?>
                            <tr>
                                <td>
                                    <?= $no++ ?>
                                </td>
                                <td>
                                    <?= $row['nip'] ?>
                                </td>
                                <td>
                                    <?= $row['nama_guru'] ?>
                                </td>
                                <td>
                                    <?= $row['jenis_kelamin'] ?>
                                </td>
                                <td>
                                    <?= $row['no_telp'] ?>
                                </td>
                                <td>
                                    <a href="?page=guru&act=edit&id=<?= $row['id_guru'] ?>"
                                        class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                    <a href="?page=guru&act=hapus&id=<?= $row['id_guru'] ?>" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Hapus guru ini?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>