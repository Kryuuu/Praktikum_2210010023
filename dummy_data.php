<?php
include 'config/koneksi.php';

// Disable foreign key checks to allow truncating
mysqli_query($koneksi, "SET FOREIGN_KEY_CHECKS = 0");

// Truncate tables (Keep users table safely, usually admin is there)
mysqli_query($koneksi, "TRUNCATE TABLE siswa");
mysqli_query($koneksi, "TRUNCATE TABLE guru");
mysqli_query($koneksi, "TRUNCATE TABLE kelas");
mysqli_query($koneksi, "TRUNCATE TABLE mata_pelajaran");
// mysqli_query($koneksi, "TRUNCATE TABLE jadwal_pelajaran"); 

mysqli_query($koneksi, "SET FOREIGN_KEY_CHECKS = 1");

echo "Tables cleared.<br><hr>";

// 1. Insert KELAS
$kelas_data = [
    ['X-IPA-1', 'X', 'IPA'],
    ['X-IPA-2', 'X', 'IPA'],
    ['X-IPS-1', 'X', 'IPS'],
    ['XI-IPA-1', 'XI', 'IPA'],
    ['XI-IPS-1', 'XI', 'IPS'],
    ['XII-IPA-1', 'XII', 'IPA'],
    ['XII-IPS-1', 'XII', 'IPS']
];

foreach ($kelas_data as $k) {
    $sql = "INSERT INTO kelas (nama_kelas, tingkat, jurusan, kapasitas) VALUES ('$k[0]', '$k[1]', '$k[2]', 30)";
    mysqli_query($koneksi, $sql);
}
echo "Dummy Kelas created.<br>";

// 2. Insert MAPEL
$mapel_data = [
    ['MTK', 'Matematika'],
    ['IND', 'Bahasa Indonesia'],
    ['ING', 'Bahasa Inggris'],
    ['FIS', 'Fisika'],
    ['KIM', 'Kimia'],
    ['BIO', 'Biologi'],
    ['EKO', 'Ekonomi'],
    ['SEJ', 'Sejarah']
];

foreach ($mapel_data as $m) {
    mysqli_query($koneksi, "INSERT INTO mata_pelajaran (kode_mapel, nama_mapel) VALUES ('$m[0]', '$m[1]')");
}
echo "Dummy Mapel created.<br>";

// 3. Insert GURU
$guru_names = [
    'Budi Santoso',
    'Siti Aminah',
    'Rudi Hartono',
    'Dewi Sartika',
    'Agus Salim',
    'Ratna Sari',
    'Joko Widodo',
    'Megawati'
];

foreach ($guru_names as $index => $nama) {
    $nip = "1980010" . ($index + 1);
    $jk = ($index % 2 == 0) ? 'L' : 'P';
    mysqli_query($koneksi, "INSERT INTO guru (nip, nama_guru, jenis_kelamin, no_telp) VALUES ('$nip', '$nama', '$jk', '0812345678$index')");
}
echo "Dummy Guru created.<br>";

// 4. Insert SISWA (Randomly assigned to classes)
$first_names_m = ['Ahmad', 'Budi', 'Candra', 'Dedi', 'Eko', 'Fajar', 'Gilang', 'Hadi'];
$first_names_f = ['Ani', 'Bunga', 'Citra', 'Dina', 'Eka', 'Fitri', 'Gita', 'Hana'];
$last_names = ['Saputra', 'Wibowo', 'Pratama', 'Kusuma', 'Santoso', 'Wijaya', 'Siregar', 'Lestari'];

// Get all Class IDs
$res_kelas = mysqli_query($koneksi, "SELECT id_kelas FROM kelas");
$id_kelas_arr = [];
while ($row = mysqli_fetch_assoc($res_kelas))
    $id_kelas_arr[] = $row['id_kelas'];

for ($i = 1; $i <= 50; $i++) {
    $jk = ($i % 2 == 0) ? 'P' : 'L';
    $nama = ($jk == 'L') ?
        $first_names_m[array_rand($first_names_m)] . ' ' . $last_names[array_rand($last_names)] :
        $first_names_f[array_rand($first_names_f)] . ' ' . $last_names[array_rand($last_names)];

    $nis = "2024" . str_pad($i, 4, '0', STR_PAD_LEFT);
    $id_kelas = $id_kelas_arr[array_rand($id_kelas_arr)];
    $alamat = "Jl. Contoh No. " . $i;

    $sql = "INSERT INTO siswa (nis, nama_siswa, jenis_kelamin, id_kelas, alamat) 
            VALUES ('$nis', '$nama', '$jk', '$id_kelas', '$alamat')";
    mysqli_query($koneksi, $sql);
}
echo "Dummy Siswa (50 data) created.<br>";

echo "<hr>DONE! <a href='admin/index.php'>Kembali ke Dashboard</a>";
?>