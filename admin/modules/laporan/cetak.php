<?php
include '../../../config/koneksi.php';

$jenis = isset($_GET['jenis']) ? $_GET['jenis'] : '';

$judul = "";
$data = [];
$header = [];

switch ($jenis) {
    case 'siswa':
        $judul = "Laporan Data Siswa";
        $header = ['No', 'NIS', 'Nama Siswa', 'L/P', 'Kelas', 'Alamat'];
        // Join with kelas to get class name
        $query = mysqli_query($koneksi, "
            SELECT p.*, k.nama_kelas 
            FROM siswa p 
            LEFT JOIN kelas k ON p.id_kelas = k.id_kelas
            ORDER BY k.nama_kelas ASC, p.nama_siswa ASC
        ");
        break;
    case 'guru':
        $judul = "Laporan Data Guru";
        $header = ['No', 'NIP', 'Nama Guru', 'L/P', 'No. Telp', 'Status'];
        $query = mysqli_query($koneksi, "SELECT * FROM guru ORDER BY nama_guru ASC");
        break;
    case 'kelas':
        $judul = "Laporan Data Kelas";
        $header = ['No', 'Nama Kelas', 'Tingkat', 'Jurusan', 'Kapasitas'];
        $query = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY tingkat ASC, nama_kelas ASC");
        break;
    default:
        die("Jenis laporan tidak valid!");
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak
        <?= $judul ?>
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding: 20px;
            font-family: 'Times New Roman', Times, serif;
        }

        .kop-surat {
            border-bottom: 3px double black;
            padding-bottom: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        .kop-surat h2 {
            font-weight: bold;
            margin: 0;
        }

        .kop-surat p {
            margin: 0;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 8px 10px;
            font-size: 13px;
        }

        th {
            background-color: #f0f0f0;
            text-align: center;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <!-- Kop Surat (Disesuaikan dengan Sekolah Praktikum) -->
    <div class="kop-surat">
        <h2>SEKOLAH MENENGAH AHMAD SHAWITY</h2>
        <p>Jl. Pendidikan No. 123, Kota Praktikum, Indonesia</p>
        <p>Telp: (021) 555-1234 | Email: info@sekolah.sch.id</p>
    </div>

    <h4 class="text-center mb-4">
        <?= strtoupper($judul) ?>
    </h4>

    <div class="mb-3">
        <small>Dicetak pada:
            <?= date('d-m-Y H:i:s') ?>
        </small>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <?php foreach ($header as $h): ?>
                    <th>
                        <?= $h ?>
                    </th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($query)):
                ?>
                <tr>
                    <td class="text-center">
                        <?= $no++ ?>
                    </td>

                    <?php if ($jenis == 'siswa'): ?>
                        <td>
                            <?= $row['nis'] ?>
                        </td>
                        <td>
                            <?= $row['nama_siswa'] ?>
                        </td>
                        <td class="text-center">
                            <?= $row['jenis_kelamin'] ?>
                        </td>
                        <td class="text-center">
                            <?= $row['nama_kelas'] ?? '-' ?>
                        </td>
                        <td>
                            <?= $row['alamat'] ?>
                        </td>

                    <?php elseif ($jenis == 'guru'): ?>
                        <td>
                            <?= $row['nip'] ?>
                        </td>
                        <td>
                            <?= $row['nama_guru'] ?>
                        </td>
                        <td class="text-center">
                            <?= $row['jenis_kelamin'] ?>
                        </td>
                        <td>
                            <?= $row['no_telp'] ?>
                        </td>
                        <td class="text-center">
                            <?= ucfirst($row['status']) ?>
                        </td>

                    <?php elseif ($jenis == 'kelas'): ?>
                        <td>
                            <?= $row['nama_kelas'] ?>
                        </td>
                        <td class="text-center">
                            <?= $row['tingkat'] ?>
                        </td>
                        <td class="text-center">
                            <?= $row['jurusan'] ?>
                        </td>
                        <td class="text-center">
                            <?= $row['kapasitas'] ?> Orang
                        </td>

                    <?php endif; ?>
                </tr>
            <?php endwhile; ?>

            <?php if (mysqli_num_rows($query) == 0): ?>
                <tr>
                    <td colspan="<?= count($header) ?>" class="text-center">Data tidak ditemukan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="mt-5" style="float: right; text-align: center; width: 200px;">
        <p>Mengetahui,</p>
        <br><br><br>
        <p><strong>Kepala Sekolah</strong></p>
        <p>____________________</p>
    </div>

</body>

</html>