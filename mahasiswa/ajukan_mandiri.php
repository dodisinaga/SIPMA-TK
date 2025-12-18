<?php include 'header.php';

$id_mahasiswa = $_SESSION['id_user'];

if (isset($_POST['simpan_mandiri'])) {
    // sanitize
    $nama   = mysqli_real_escape_string($koneksi, trim($_POST['nama_perusahaan']));
    $alamat = mysqli_real_escape_string($koneksi, trim($_POST['alamat']));
    $kota   = mysqli_real_escape_string($koneksi, trim($_POST['kota']));
    $tujuan = mysqli_real_escape_string($koneksi, trim($_POST['tujuan']));

    // Cek apakah mahasiswa sudah punya pengajuan aktif
    $cek = mysqli_query($koneksi, "SELECT * FROM magang WHERE id_mahasiswa='$id_mahasiswa'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Gagal! Anda sudah memiliki pengajuan magang. Cek menu Status.'); window.location='status.php';</script>";
        exit();
    }

    // Insert perusahaan
    $query_perusahaan = "INSERT INTO perusahaan (nama_perusahaan, alamat_perusahaan, kota, tujuan_surat) VALUES ('$nama', '$alamat', '$kota', '$tujuan')";
    if (mysqli_query($koneksi, $query_perusahaan)) {
        $id_perusahaan_baru = mysqli_insert_id($koneksi);
        $query_magang = "INSERT INTO magang (id_magang, id_mahasiswa, id_perusahaan, tanggal_pengajuan, status_magang) VALUES (NULL, '$id_mahasiswa', '$id_perusahaan_baru', NOW(), 'Pending')";
        if (mysqli_query($koneksi, $query_magang)) {
            echo "<script>alert('Berhasil! Perusahaan ditambahkan & Pengajuan dikirim.'); window.location='status.php';</script>";
            exit();
        } else {
            echo "<div class='alert alert-danger'>Gagal Pengajuan Magang: " . mysqli_error($koneksi) . "</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Gagal Simpan Perusahaan: " . mysqli_error($koneksi) . "</div>";
    }
}

?>

<h3>Ajukan Magang Mandiri</h3>
<p class="text-muted">Gunakan form ini jika perusahaan tujuan Anda belum terdaftar di sistem.</p>

<a href="rekomendasi.php" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Kembali</a>

<div class="card shadow-sm" style="max-width: 700px;">
    <div class="card-header bg-success text-white">Form Data Perusahaan Baru</div>
    <div class="card-body">

        <form method="POST">
            <div class="mb-3">
                <label>Nama Perusahaan / Instansi</label>
                <input type="text" name="nama_perusahaan" class="form-control" required placeholder="Contoh: PT. Contoh">
            </div>

            <div class="mb-3">
                <label>Alamat Lengkap</label>
                <textarea name="alamat" class="form-control" rows="3" required placeholder="Jalan, Nomor, RT/RW..."></textarea>
            </div>

            <div class="mb-3">
                <label>Kota / Kabupaten</label>
                <input type="text" name="kota" class="form-control" required placeholder="Contoh: Jakarta Selatan">
            </div>

            <div class="mb-3">
                <label>Tujuan Surat (Jabatan Penerima)</label>
                <input type="text" name="tujuan" class="form-control" required placeholder="Contoh: HRD Manager / Kepala Dinas">
                <small class="text-muted">Jabatan ini akan dicetak di kop surat pengantar.</small>
            </div>

            <hr>
            <div class="alert alert-warning">
                <i class="fas fa-info-circle"></i> Dengan menekan tombol simpan, Anda otomatis mengajukan magang ke perusahaan ini.
            </div>

            <button type="submit" name="simpan_mandiri" class="btn btn-success w-100">
                <i class="fas fa-paper-plane"></i> Simpan & Ajukan Magang
            </button>
        </form>

    </div>
</div>

<!--  -->
