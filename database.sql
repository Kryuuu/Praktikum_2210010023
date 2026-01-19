-- Database: db_sekolah

-- Table Users (Admin & Staff)
CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role ENUM('admin', 'guru', 'kepala_sekolah') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table Kelas
CREATE TABLE kelas (
    id_kelas INT AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(20) NOT NULL, -- e.g. X-IPA-1
    tingkat VARCHAR(10), -- e.g. X, XI, XII
    jurusan VARCHAR(50), -- e.g. IPA, IPS
    kapasitas INT DEFAULT 30
);

-- Table Siswa
CREATE TABLE siswa (
    id_siswa INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20) NOT NULL UNIQUE,
    nama_siswa VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    tempat_lahir VARCHAR(50),
    tanggal_lahir DATE,
    alamat TEXT,
    no_telp VARCHAR(15),
    id_kelas INT,
    FOREIGN KEY (id_kelas) REFERENCES kelas(id_kelas) ON DELETE SET NULL
);

-- Table Guru
CREATE TABLE guru (
    id_guru INT AUTO_INCREMENT PRIMARY KEY,
    nip VARCHAR(20) NOT NULL UNIQUE,
    nama_guru VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('L', 'P'),
    alamat TEXT,
    no_telp VARCHAR(15),
    status ENUM('aktif', 'non-aktif') DEFAULT 'aktif'
);

-- Table Mata Pelajaran
CREATE TABLE mata_pelajaran (
    id_mapel INT AUTO_INCREMENT PRIMARY KEY,
    kode_mapel VARCHAR(10) NOT NULL UNIQUE,
    nama_mapel VARCHAR(50) NOT NULL,
    kkm INT DEFAULT 75
);

-- Table Jadwal Pelajaran
CREATE TABLE jadwal_pelajaran (
    id_jadwal INT AUTO_INCREMENT PRIMARY KEY,
    id_kelas INT,
    id_mapel INT,
    id_guru INT,
    hari ENUM('Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'),
    jam_mulai TIME,
    jam_selesai TIME,
    FOREIGN KEY (id_kelas) REFERENCES kelas(id_kelas) ON DELETE CASCADE,
    FOREIGN KEY (id_mapel) REFERENCES mata_pelajaran(id_mapel) ON DELETE CASCADE,
    FOREIGN KEY (id_guru) REFERENCES guru(id_guru) ON DELETE CASCADE
);

-- Table Absensi
CREATE TABLE absensi (
    id_absensi INT AUTO_INCREMENT PRIMARY KEY,
    id_siswa INT,
    tanggal DATE,
    status ENUM('Hadir', 'Izin', 'Sakit', 'Alpa'),
    keterangan TEXT,
    FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE
);

-- Table Poin Pelanggaran
CREATE TABLE poin_pelanggaran (
    id_pelanggaran INT AUTO_INCREMENT PRIMARY KEY,
    id_siswa INT,
    tanggal DATE,
    jenis_pelanggaran VARCHAR(255),
    poin INT,
    sanksi VARCHAR(255),
    FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE
);

-- Table Poin Prestasi
CREATE TABLE poin_prestasi (
    id_prestasi INT AUTO_INCREMENT PRIMARY KEY,
    id_siswa INT,
    tanggal DATE,
    nama_prestasi VARCHAR(255),
    poin INT,
    FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE
);

-- Default Admin User (password: admin123)
-- MD5 for simplicity in practicum, otherwise use password_hash
INSERT INTO users (username, password, nama_lengkap, role) VALUES 
('admin', MD5('admin123'), 'Administrator', 'admin');
