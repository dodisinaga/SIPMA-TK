<?php include 'header.php'; ?>

<h3>Logbook Kegiatan Harian</h3>

<?php
// 1. Ambil Data Magang Mahasiswa ini
$id_mhs = $_SESSION['id_user'];
$query_magang = mysqli_query($koneksi, "SELECT * FROM magang WHERE id_mahasiswa='$id_mhs'");
$data_magang = mysqli_fetch_array($query_magang);

// Jika belum ada data magang atau status bukan Aktif
if (mysqli_num_rows($query_magang) == 0 || $data_magang['status_magang'] != 'Aktif') {
    echo "<div class='alert alert-warning'>
            <i class='fas fa-exclamation-triangle'></i> 
            Maaf, Anda belum bisa mengisi Logbook. Pastikan status magang Anda sudah <b>'Aktif'</b> (Disetujui & Dapat Dosen).
          </div>";
    // Stop script di sini agar form tidak muncul
    echo "</div></div></body></html>";
    exit();
}

$id_magang_aktif = $data_magang['id_magang'];
?>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">Isi Kegiatan Hari Ini</div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="row">
                        <div class="col">
                            <label>Jam Masuk</label>
                            <input type="time" name="jam_masuk" class="form-control" required>
                        </div>
                        <div class="col">
                            <label>Jam Pulang</label>
                            <input type="time" name="jam_keluar" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3 mt-3">
                        <label>Deskripsi Kegiatan</label>
                        <textarea name="kegiatan" class="form-control" rows="4" placeholder="Jelaskan detail teknis pekerjaan Anda..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Bukti Foto (Wajib)</label>
                        <input type="file" name="foto" class="form-control" accept="image/*" required>
                        <small class="text-muted">Format JPG/PNG. Maks 2MB.</small>
                    </div>
                    <button type="submit" name="simpan_log" class="btn btn-success w-100">
                        <i class="fas fa-save"></i> Simpan Logbook
                    </button>
                </form>

                <?php
                if (isset($_POST['simpan_log'])) {
                    $tgl = $_POST['tanggal'];
                    $masuk = $_POST['jam_masuk'];
                    $keluar = $_POST['jam_keluar'];
                    $kegiatan = $_POST['kegiatan'];

                    // Upload Foto
                    $foto_nama = $_FILES['foto']['name'];
                    $foto_loc = $_FILES['foto']['tmp_name'];
                    $foto_baru = time() . '_' . $foto_nama; // Rename biar unik

                    if (move_uploaded_file($foto_loc, "../uploads/" . $foto_baru)) {
                        $insert = mysqli_query($koneksi, "INSERT INTO logbook 
                            (id_magang, tanggal, jam_masuk, jam_keluar, kegiatan, foto_kegiatan, status_validasi)
                            VALUES ('$id_magang_aktif', '$tgl', '$masuk', '$keluar', '$kegiatan', '$foto_baru', 'Pending')");

                        if ($insert) {
                            echo "<script>alert('Logbook berhasil disimpan!'); window.location='logbook.php';</script>";
                        } else {
                            echo "<div class='alert alert-danger mt-2'>Gagal simpan DB.</div>";
                        }
                    } else {
                        echo "<div class='alert alert-danger mt-2'>Gagal upload foto.</div>";
                    }
                }
                ?>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">Riwayat Kegiatan</div>
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Kegiatan</th>
                            <th>Foto</th>
                            <th>Validasi Dosen</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query_log = mysqli_query($koneksi, "SELECT * FROM logbook WHERE id_magang='$id_magang_aktif' ORDER BY tanggal DESC");
                        while ($log = mysqli_fetch_array($query_log)) {
                        ?>
                            <tr>
                                <td><?php echo date('d-m-Y', strtotime($log['tanggal'])); ?></td>
                                <td><?php echo substr($log['jam_masuk'], 0, 5) . ' - ' . substr($log['jam_keluar'], 0, 5); ?></td>
                                <td><?php echo nl2br($log['kegiatan']); ?></td>
                                <td>
                                    <a href="../uploads/<?php echo $log['foto_kegiatan']; ?>" target="_blank">
                                        <img src="../uploads/<?php echo $log['foto_kegiatan']; ?>" width="60" height="60" style="object-fit: cover; border-radius: 5px;">
                                    </a>
                                </td>
                                <td class="text-center">
                                    <?php
                                    if ($log['status_validasi'] == 'Pending') {
                                        echo '<span class="badge bg-secondary">Pending</span>';
                                    } elseif ($log['status_validasi'] == 'Valid') {
                                        echo '<span class="badge bg-success">Valid <i class="fas fa-check"></i></span>';
                                    } else {
                                        echo '<span class="badge bg-danger">Revisi</span>';
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</div>
</div>
</body>

</html>