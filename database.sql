-- ==========================================
-- 1. BERSIHKAN DATABASE (Reset Total)
-- ==========================================
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS nilai;
DROP TABLE IF EXISTS logbook;
DROP TABLE IF EXISTS magang;
DROP TABLE IF EXISTS perusahaan;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- ==========================================
-- 2. BUAT TABEL UTAMA (Master Data)
-- ==========================================

-- Tabel Users (Menampung semua aktor)
CREATE TABLE users (
    id_user INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'dosen', 'mahasiswa') NOT NULL
) ENGINE=InnoDB;

-- Tabel Perusahaan (Referensi tempat magang)
CREATE TABLE perusahaan (
    id_perusahaan INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_perusahaan VARCHAR(100) NOT NULL,
    alamat_perusahaan TEXT NOT NULL,
    kota VARCHAR(50),
    tujuan_surat VARCHAR(100) NOT NULL COMMENT 'Contoh: HRD Manager'
) ENGINE=InnoDB;

-- ==========================================
-- 3. BUAT TABEL TRANSAKSI (Proses Magang)
-- ==========================================

-- Tabel Magang (Jantung sistem)
CREATE TABLE magang (
    id_magang INT(11) AUTO_INCREMENT PRIMARY KEY,
    id_mahasiswa INT(11) NOT NULL,
    id_perusahaan INT(11) DEFAULT NULL,
    id_dosen INT(11) DEFAULT NULL,
    tanggal_pengajuan DATETIME DEFAULT CURRENT_TIMESTAMP,
    status_magang ENUM('Pending', 'Diterima', 'Ditolak', 'Aktif', 'Selesai') DEFAULT 'Pending',
    file_surat_balasan VARCHAR(255) DEFAULT NULL,
    file_laporan_akhir VARCHAR(255) DEFAULT NULL,
    -- Relasi Foreign Key
    FOREIGN KEY (id_mahasiswa) REFERENCES users(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_perusahaan) REFERENCES perusahaan(id_perusahaan) ON DELETE SET NULL,
    FOREIGN KEY (id_dosen) REFERENCES users(id_user) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Tabel Logbook (Kegiatan Harian)
CREATE TABLE logbook (
    id_logbook INT(11) AUTO_INCREMENT PRIMARY KEY,
    id_magang INT(11) NOT NULL,
    tanggal DATE NOT NULL,
    jam_masuk TIME DEFAULT NULL,
    jam_keluar TIME DEFAULT NULL,
    kegiatan TEXT NOT NULL,
    foto_kegiatan VARCHAR(255) DEFAULT NULL,
    status_validasi ENUM('Pending', 'Valid', 'Revisi') DEFAULT 'Pending',
    FOREIGN KEY (id_magang) REFERENCES magang(id_magang) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabel Nilai (Akhir)
CREATE TABLE nilai (
    id_nilai INT(11) AUTO_INCREMENT PRIMARY KEY,
    id_magang INT(11) NOT NULL,
    nilai_lapangan INT(3) DEFAULT 0,
    nilai_seminar INT(3) DEFAULT 0,
    nilai_laporan INT(3) DEFAULT 0,
    nilai_akhir FLOAT DEFAULT 0,
    grade CHAR(2) DEFAULT '-',
    FOREIGN KEY (id_magang) REFERENCES magang(id_magang) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ==========================================
-- 4. INSERT DATA DUMMY (Untuk Login)
-- ==========================================

-- Password untuk semua akun di bawah adalah "123"
-- Hash MD5 dari "123" adalah "202cb962ac59075b964b07152d234b70"

INSERT INTO users (nama_lengkap, username, password, role) VALUES 
('Admin Prodi', 'admin', '202cb962ac59075b964b07152d234b70', 'admin'),
('Pak Budi Santoso, M.Kom', 'dosen', '202cb962ac59075b964b07152d234b70', 'dosen'),
('Andi Saputra', 'mhs', '202cb962ac59075b964b07152d234b70', 'mahasiswa');

-- Insert contoh perusahaan
INSERT INTO perusahaan (nama_perusahaan, alamat_perusahaan, kota, tujuan_surat) VALUES
('PT Telkom Indonesia', 'Jl. Gatot Subroto No. 52', 'Jakarta', 'HRD Manager'),
('Google Indonesia', 'Pacific Century Place Tower', 'Jakarta', 'Head of People Ops'),
('Diskominfo Bandung', 'Jl. Wastukencana No. 2', 'Bandung', 'Kepala Dinas');