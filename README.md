Baik, karena ini untuk **Tugas UAS**, kuncinya adalah **Sederhana tapi Fungsional (CRUD Berjalan)**.

Dengan memangkas peran Dosen dan Pembimbing Lapangan, sistem Anda akan fokus pada **Administrasi (Admin)** dan **Pelaporan (Mahasiswa)**.

Berikut adalah pembagian fitur yang pas untuk spesifikasi UAS (Admin & Mahasiswa saja):

### 1. Role: Mahasiswa (User)
Mahasiswa adalah aktor yang melakukan *input* data. Fokusnya adalah mengajukan dan melapor.

**Fitur Wajib:**
1.  **Registrasi & Login:** Membuat akun menggunakan NIM.
2.  **Lengkapi Profil:** Mengisi data diri (Nama, Kelas, Jurusan, No HP).
3.  **Pengajuan Magang (Proposal):**
    * Input Nama Perusahaan tujuan.
    * Input Alamat Perusahaan.
    * Input Tanggal Mulai & Selesai.
    * *Status:* Menunggu Persetujuan / Disetujui / Ditolak.
4.  **Input Logbook (Kegiatan Harian):**
    * Form sederhana: Tanggal, Deskripsi Kegiatan, Bukti Foto (Upload Gambar).
5.  **Upload Laporan Akhir:**
    * Upload file PDF laporan setelah magang selesai.
6.  **Lihat Nilai:** Melihat nilai akhir yang diinput oleh Admin.

### 2. Role: Admin (Pengelola)
Admin menggantikan peran Dosen dan Prodi. Admin bertugas memvalidasi data dan memberi nilai.

**Fitur Wajib:**
1.  **Dashboard Ringkas:**
    * Melihat jumlah mahasiswa yang daftar.
    * Melihat jumlah yang sudah diterima magang.
2.  **Validasi Pengajuan Magang:**
    * Melihat daftar mahasiswa yang mengajukan magang.
    * Tombol **Terima (Approve)** atau **Tolak (Reject)**.
    * Jika diterima, status di dashboard mahasiswa berubah menjadi "Disetujui".
3.  **Monitoring Logbook:**
    * Melihat daftar kegiatan harian yang diinput mahasiswa (Hanya *View* saja, untuk memastikan mahasiswa aktif).
4.  **Kelola Laporan Akhir & Nilai:**
    * Mengunduh/Melihat file PDF laporan mahasiswa.
    * **Input Nilai Akhir:** Form untuk memasukkan angka nilai (Misal: 85, 90) berdasarkan laporan tersebut.
5.  **Manajemen User (Opsional):** Hapus akun mahasiswa jika ada kesalahan data.

---

### Alur Sistem (Flowchart Sederhana)

Agar mudah saat presentasi UAS, ini alur logikanya:

1.  **Start:** Mahasiswa Login.
2.  **Input:** Mahasiswa isi data perusahaan (Pengajuan).
3.  **Validasi:** Admin cek data -> Klik **Setujui**.
4.  **Proses:** Mahasiswa isi Logbook harian selama magang.
5.  **Ending:** Mahasiswa upload Laporan Akhir.
6.  **Grading:** Admin cek laporan -> Input **Nilai**.
7.  **Finish:** Mahasiswa lihat Nilai.

### Tips Implementasi Database (Simpel)

Untuk UAS, Anda cukup menggunakan tabel-tabel utama ini:

1.  **Table `users`**:
    * `id`, `username`, `password`, `nama`, `role` (Isinya: 'admin' atau 'mahasiswa').
2.  **Table `pengajuan_magang`**:
    * `id`, `user_id` (relasi ke user), `nama_perusahaan`, `status` (pending/approved/rejected), `nilai_akhir`.
3.  **Table `logbook`**:
    * `id`, `user_id`, `tanggal`, `kegiatan`, `foto`.

Skema ini sudah cukup memenuhi kriteria sistem informasi dasar (Login, Input Data, Validasi Data, Report/Output Data). Selamat mengerjakan UAS!