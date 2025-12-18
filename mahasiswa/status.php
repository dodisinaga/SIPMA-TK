<?php include 'header.php'; ?>

<h3>Status Pengajuan Magang</h3>

<?php
$id_mhs = $_SESSION['id_user'];
// Join tabel magang dengan perusahaan agar nama PT muncul
$query = mysqli_query($koneksi, "SELECT magang.*, perusahaan.nama_perusahaan 
                                 FROM magang 
                                 JOIN perusahaan ON magang.id_perusahaan = perusahaan.id_perusahaan
                                 WHERE magang.id_mahasiswa='$id_mhs'");
$data = mysqli_fetch_array($query);
$jumlah = mysqli_num_rows($query);
?>

<?php if ($jumlah == 0) { ?>

    <div class="alert alert-warning">
        Anda belum memilih tempat magang. Silakan ke menu <b>Daftar Magang</b>.
    </div>

<?php } else { ?>

    <div class="card mt-3">
        <div class="card-header bg-primary text-white">
            Detail Pengajuan
        </div>
        <div class="card-body">
            <h5 class="card-title">Perusahaan: <?php echo $data['nama_perusahaan']; ?></h5>
            <p class="card-text">
                Status: <span class="badge bg-warning text-dark"><?php echo $data['status_magang']; ?></span><br>
                Tanggal Pengajuan: <?php echo $data['tanggal_pengajuan']; ?>
            </p>

            <hr>

            <p>Silakan cetak surat pengantar ini, lalu serahkan ke perusahaan.</p>
            <?php if ($data['status_magang'] == 'Pending') { ?>

                <div class="alert alert-info">
                    <i class="fas fa-clock"></i> Pengajuan Anda sedang diperiksa Admin. Mohon tunggu persetujuan sebelum mencetak surat.
                </div>
                <button class="btn btn-secondary" disabled>Surat Belum Tersedia</button>

            <?php } elseif ($data['status_magang'] == 'Ditolak') { ?>

                <div class="alert alert-danger">
                    <i class="fas fa-times-circle"></i> Pengajuan Anda ditolak karena lokasi tidak relevan. Silakan ajukan ulang ke perusahaan lain.
                </div>

            <?php } else { ?>
                <p>Pengajuan disetujui! Silakan cetak surat ini:</p>
                <a href="cetak_surat.php?id=<?php echo $data['id_magang']; ?>" target="_blank" class="btn btn-danger">
                    <i class="fas fa-file-pdf"></i> Download Surat Pengantar (PDF)
                </a>
            <?php } ?>

            <hr>

            <h6 class="mt-4">Upload Bukti Diterima (Surat Balasan)</h6>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="input-group mb-3">
                    <input type="file" class="form-control" name="file_balasan" required>
                    <button class="btn btn-success" type="submit" name="upload">Upload</button>
                </div>
                <small class="text-muted">*Upload file PDF/JPG. Maks 2MB.</small>
            </form>

            <?php
            if (isset($_POST['upload'])) {
                // Ambil Data File
                $nama_file = $_FILES['file_balasan']['name'];
                $lokasi_file = $_FILES['file_balasan']['tmp_name'];

                // Buat nama unik agar tidak bentrok (misal: 12345_surat.pdf)
                $nama_baru = time() . "_" . $nama_file;
                $folder_upload = "../uploads/" . $nama_baru;

                // Cek apakah user memilih file
                if (!empty($lokasi_file)) {
                    // Pindahkan file dari memori sementara ke folder uploads
                    if (move_uploaded_file($lokasi_file, $folder_upload)) {

                        // Update Database: Simpan nama file & ubah status jadi 'Diterima'
                        $id_magang = $data['id_magang']; // $data diambil dari query di atas
                        $update = mysqli_query($koneksi, "UPDATE magang SET 
                                            file_surat_balasan='$nama_baru', 
                                            status_magang='Menunggu Dosen' 
                                            WHERE id_magang='$id_magang'");

                        if ($update) {
                            echo "<script>alert('Upload Berhasil! Menunggu Plotting Dosen.'); window.location='status.php';</script>";
                        } else {
                            echo "<div class='alert alert-danger'>Gagal update database.</div>";
                        }
                    } else {
                        echo "<div class='alert alert-danger'>Gagal upload file. Cek permission folder.</div>";
                    }
                } else {
                    echo "<div class='alert alert-warning'>Pilih file dulu.</div>";
                }
            }
            ?>

        </div>
    </div>

<?php } ?>

</div>
</div>
</body>

</html>