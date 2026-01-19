<h3><i class="fas fa-print me-2"></i> Cetak Laporan</h3>
<hr>

<div class="card" style="max-width: 500px">
    <div class="card-body">
        <form action="modules/laporan/cetak.php" method="GET" target="_blank">
            <div class="mb-3">
                <label class="form-label">Pilih Jenis Laporan</label>
                <select name="jenis" class="form-select" required>
                    <option value="">-- Pilih --</option>
                    <option value="siswa">Data Seluruh Siswa</option>
                    <option value="guru">Data Guru / Pengajar</option>
                    <option value="kelas">Daftar Kelas</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-print me-2"></i> Preview & Cetak
            </button>
        </form>
    </div>
</div>