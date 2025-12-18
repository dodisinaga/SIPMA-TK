# Sistem Informasi Pengelolaan Kerja Praktik (Magang) - Teknik Komputer

![Project Status](https://img.shields.io/badge/status-active-success)
![PHP Version](https://img.shields.io/badge/php-8.0%2B-blue)
![Database](https://img.shields.io/badge/mysql-mariadb-orange)

## 📖 Deskripsi Singkat
Sistem Aplikasi Pengelolaan Magang ini adalah platform berbasis web yang dirancang khusus untuk Program Studi **Teknik Komputer**. Sistem ini mendigitalkan seluruh siklus Kerja Praktik (KP), mulai dari pengajuan surat pengantar otomatis, pencatatan logbook harian teknis, validasi dosen, hingga penilaian akhir.

Sistem ini dibuat untuk menggantikan proses administrasi manual yang rawan kehilangan berkas dan mempermudah monitoring mahasiswa di lapangan.

<!-- Struktur Navigasi Website (Sitemap) -->
<!-- Folder /mahasiswa -->
    dashboard.php (Info status & tombol download template surat)
    rekomendasi.php (List perusahaan & tombol generate PDF)
    upload_balasan.php (Form upload surat penerimaan dari PT)
    logbook.php (Form absen & isi kegiatan + upload foto)
    laporan.php (Upload laporan akhir & lihat nilai)

<!-- Folder /dosen -->
    dashboard.php (List mahasiswa bimbingan)
    monitoring.php (Lihat detail logbook per mahasiswa & validasi)
    penilaian.php (Form input 3 jenis nilai)

<!-- Folder /admin -->
    users.php (CRUD data user)
    perusahaan.php (CRUD data rekomendasi perusahaan)
    plotting.php (Halaman untuk menetapkan dosen pembimbing)
    cetak_rekap.php (Cetak tabel seluruh mahasiswa magang)

## 🚀 Fitur Unggulan
Sistem ini membagi hak akses menjadi 3 Role Utama dengan fitur spesifik:

### 1. 🎓 Mahasiswa (Peserta Magang)
- **Rekomendasi Mitra:** Melihat daftar perusahaan mitra yang relevan dengan Teknik Komputer.
- **Auto-Generate Surat:** Membuat Surat Pengantar Magang otomatis (PDF) hanya dengan satu klik berdasarkan data perusahaan yang dipilih.
- **Upload Surat Balasan:** Mengunggah bukti penerimaan untuk verifikasi admin.
- **Logbook Harian Digital:** Mengisi kegiatan harian disertai **bukti foto** (wajib untuk dokumentasi teknis).
- **Upload Laporan Akhir:** Pengumpulan dokumen laporan KP dalam format PDF.
- **Cetak Nilai:** Melihat transkrip nilai akhir magang.

### 2. 👨‍🏫 Dosen Pembimbing
- **Dashboard Monitoring:** Memantau progres mahasiswa bimbingan secara *real-time*.
- **Validasi Logbook:** Memberikan persetujuan (ACC) atau revisi pada logbook harian mahasiswa.
- **Input Penilaian:** Menginput 3 komponen nilai utama:
  - Nilai Seminar.
  - Nilai Laporan Akhir.
  - Nilai Lapangan (dari Perusahaan).

### 3. 🛡️ Administrator (Prodi/Tata Usaha)
- **Manajemen User:** CRUD data Mahasiswa dan Dosen.
- **Plotting Dosen:** Menetapkan Dosen Pembimbing untuk mahasiswa yang sudah diterima magang.
- **Manajemen Perusahaan:** Mengelola data rekomendasi tempat magang.
- **Rekapitulasi:** Mencetak laporan akhir seluruh data magang mahasiswa.

## 🛠️ Teknologi yang Digunakan
* **Bahasa Pemrograman:** PHP Native / Framework (Sesuaikan dengan yang Anda pakai, misal: Laravel 10)
* **Database:** MySQL
* **Frontend:** HTML5, CSS3, Bootstrap 5 (Responsive)
* **Library Tambahan:** * `FPDF` / `DomPDF` (Untuk generate surat & laporan)
    * `Chart.js` (Untuk grafik statistik di dashboard)

## 📂 Struktur Database
Berikut adalah skema tabel utama yang digunakan dalam sistem:

1.  `users` (Menyimpan data Admin, Dosen, Mahasiswa & Role)
2.  `perusahaan` (Data mitra magang & alamat tujuan surat)
3.  `magang` (Tabel transaksi utama: status pengajuan & plotting dosen)
4.  `logbook` (Catatan kegiatan, waktu, dan foto bukti)
5.  `nilai` (Menyimpan detail nilai dan kalkulasi grade akhir)

## 💻 Cara Instalasi & Menjalankan

1.  **Clone atau Download** repository ini.
2.  Pindahkan folder ke dalam direktori server lokal (misal: `C:\xampp\htdocs\sistem-magang`).
3.  **Import Database:**
    * Buka PHPMyAdmin.
    * Buat database baru dengan nama `db_magang_tekkom`.
    * Import file `database/db_magang.sql` yang ada di dalam folder project.
4.  **Konfigurasi Koneksi:**
    * Buka file `koneksi.php` (atau `.env` jika pakai framework).
    * Sesuaikan konfigurasi database (username: `root`, password: ``).
5.  **Jalankan:**
    * Buka browser dan akses `http://localhost/sistem-magang`.

## 🔑 Akun Demo (Default)
Gunakan akun berikut untuk pengujian sistem:

| Role | Username / Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin` | `admin123` |
| **Dosen** | `dosen1` | `123456` |
| **Mahasiswa** | `mhs1` | `123456` |

## 📝 Catatan Pengembang
Projek ini dikembangkan sebagai Tugas Akhir Semester (UAS). Fitur *Auto-Generate PDF* menggunakan library FPDF yang tersimpan di folder `/libs`. Pastikan folder `/uploads` memiliki permission *write* agar user bisa mengunggah file.

---
**Created by [Nama Anda/Kelompok] - Teknik Komputer**