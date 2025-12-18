<?php include 'header.php';

$id_mhs = $_SESSION['id_user'];
// Ambil data magang + nilai (LEFT JOIN agar kalau belum dinilai, data magang tetap tampil)
$query = mysqli_query($koneksi, "SELECT magang.*, nilai.* FROM magang 
                                 LEFT JOIN nilai ON magang.id_magang = nilai.id_magang 
                                 WHERE magang.id_mahasiswa='$id_mhs'");
$data = mysqli_fetch_array($query);
$status = $data['status_magang'];
?>

<h3>Laporan & Nilai Akhir</h3>

<div class="card mb-4 shadow-sm">
    <div class="card-header bg-warning text-dark">
        <i class="fas fa-file-pdf"></i> Upload Laporan Akhir
    </div>
    <div class="card-body">
        <?php if ($data['file_laporan_akhir']) { ?>
            <div class="alert alert-success">
                Laporan sudah diupload:
                <a href="../uploads/<?php echo $data['file_laporan_akhir']; ?>" target="_blank">Lihat File</a>
            </div>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="input-group">
                <input type="file" name="file_laporan" class="form-control" required accept=".pdf">
                <button type="submit" name="upload_lap" class="btn btn-primary">Upload / Ganti File</button>
            </div>
            <small class="text-muted">Wajib format PDF. Maks 5MB.</small>
        </form>

        <?php
        if (isset($_POST['upload_lap'])) {
            // Basic checks
            if (!isset($_FILES['file_laporan'])) {
                echo "<div class='alert alert-danger'>Tidak ada file yang dipilih.</div>";
            } else {
                $file = $_FILES['file_laporan'];

                // Cek error upload PHP
                if ($file['error'] !== UPLOAD_ERR_OK) {
                    $msg = 'Terjadi kesalahan saat mengunggah.';
                    switch ($file['error']) {
                        case UPLOAD_ERR_INI_SIZE:
                        case UPLOAD_ERR_FORM_SIZE:
                            $msg = 'File terlalu besar. Maksimal 5MB.';
                            break;
                        case UPLOAD_ERR_PARTIAL:
                            $msg = 'File hanya terupload sebagian.';
                            break;
                        case UPLOAD_ERR_NO_FILE:
                            $msg = 'Tidak ada file yang diupload.';
                            break;
                        case UPLOAD_ERR_NO_TMP_DIR:
                            $msg = 'Folder sementara tidak ditemukan di server.';
                            break;
                        case UPLOAD_ERR_CANT_WRITE:
                            $msg = 'Gagal menulis file ke disk.';
                            break;
                    }
                    echo "<div class='alert alert-danger'>Upload error: $msg</div>";
                } else {
                    // Validasi ukuran dan ekstensi
                    if ($file['size'] > 5 * 1024 * 1024) {
                        echo "<div class='alert alert-danger'>File terlalu besar (maks 5MB).</div>";
                    } else {
                        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                        if ($ext !== 'pdf') {
                            echo "<div class='alert alert-danger'>Format harus PDF.</div>";
                        } else {
                            // Siapkan nama file aman dan target path
                            $safe_name = preg_replace('/[^A-Za-z0-9_.-]/', '_', $file['name']);
                            $nama_file = time() . '_' . $safe_name;
                            $tmp = $file['tmp_name'];

                            // Pastikan folder uploads (root/uploads) benar
                            $uploads_dir = dirname(__DIR__) . '/uploads/';
                            if (!is_dir($uploads_dir)) {
                                mkdir($uploads_dir, 0755, true);
                            }

                            $target = $uploads_dir . $nama_file;

                            if (is_uploaded_file($tmp) && move_uploaded_file($tmp, $target)) {
                                // Pastikan kita punya id_magang untuk update
                                $id_m = isset($data['id_magang']) ? $data['id_magang'] : null;
                                if (empty($id_m)) {
                                    $q = mysqli_query($koneksi, "SELECT id_magang FROM magang WHERE id_mahasiswa='$id_mhs' ORDER BY id_magang DESC LIMIT 1");
                                    if ($q && mysqli_num_rows($q) > 0) {
                                        $r = mysqli_fetch_assoc($q);
                                        $id_m = $r['id_magang'];
                                    }
                                }

                                if (!empty($id_m)) {
                                    $upd = mysqli_query($koneksi, "UPDATE magang SET file_laporan_akhir='$nama_file' WHERE id_magang='$id_m'");
                                    if ($upd) {
                                        echo "<script>alert('Laporan berhasil diupload!'); window.location='laporan.php';</script>";
                                        exit();
                                    } else {
                                        echo "<div class='alert alert-danger'>Gagal menyimpan informasi file ke database.</div>";
                                    }
                                } else {
                                    echo "<div class='alert alert-danger'>ID magang tidak ditemukan untuk mahasiswa ini.</div>";
                                }
                            } else {
                                echo "<div class='alert alert-danger'>Gagal memindahkan file ke folder uploads. Periksa permission folder.</div>";
                            }
                        }
                    }
                }
            }
        }
        ?>
    </div>
</div>

<?php if ($status == 'Selesai' && $data['nilai_akhir'] > 0) { ?>
    <div class="card border-success shadow-lg text-center">
        <div class="card-header bg-success text-white">
            <h4><i class="fas fa-trophy"></i> Hasil Penilaian Magang</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <p class="mb-0 text-muted">Nilai Lapangan</p>
                    <h3><?php echo $data['nilai_lapangan']; ?></h3>
                </div>
                <div class="col-md-3">
                    <p class="mb-0 text-muted">Nilai Seminar</p>
                    <h3><?php echo $data['nilai_seminar']; ?></h3>
                </div>
                <div class="col-md-3">
                    <p class="mb-0 text-muted">Nilai Laporan</p>
                    <h3><?php echo $data['nilai_laporan']; ?></h3>
                </div>
                <div class="col-md-3 border-start">
                    <p class="mb-0 text-muted">Nilai Akhir</p>
                    <h2 class="text-primary fw-bold"><?php echo number_format($data['nilai_akhir'], 1); ?></h2>
                </div>
            </div>
            <hr>
            <h1 class="display-1 fw-bold text-success"><?php echo $data['grade']; ?></h1>
            <p>GRADE AKHIR</p>
        </div>
    </div>
<?php } else { ?>
    <div class="alert alert-secondary text-center">
        Nilai belum keluar atau Dosen Pembimbing belum melakukan input nilai.
    </div>
<?php } ?>

</div>
</div>
</body>

</html>