<?php include 'header.php';

$id_magang = $_GET['id'];

// Ambil Nama Mahasiswa untuk Judul
$q_header = mysqli_query($koneksi, "SELECT users.nama_lengkap FROM magang JOIN users ON magang.id_mahasiswa = users.id_user WHERE id_magang='$id_magang'");
$d_header = mysqli_fetch_array($q_header);
?>

<h3>Logbook: <?php echo $d_header['nama_lengkap']; ?></h3>
<a href="bimbingan.php" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Kembali</a>

<?php
if (isset($_GET['validasi'])) {
    $id_log = $_GET['validasi'];
    // Update status jadi Valid
    $update = mysqli_query($koneksi, "UPDATE logbook SET status_validasi='Valid' WHERE id_logbook='$id_log'");
    if ($update) {
        echo "<script>alert('Logbook disetujui!'); window.location='detail_bimbingan.php?id=$id_magang';</script>";
    }
}
?>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered">
            <thead class="bg-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Kegiatan</th>
                    <th>Bukti Foto</th>
                    <th>Status</th>
                    <th>Aksi Dosen</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = mysqli_query($koneksi, "SELECT * FROM logbook WHERE id_magang='$id_magang' ORDER BY tanggal DESC");
                while ($log = mysqli_fetch_array($query)) {
                ?>
                    <tr>
                        <td><?php echo date('d-m-Y', strtotime($log['tanggal'])); ?></td>
                        <td><?php echo substr($log['jam_masuk'], 0, 5) . ' - ' . substr($log['jam_keluar'], 0, 5); ?></td>
                        <td><?php echo nl2br($log['kegiatan']); ?></td>
                        <td>
                            <a href="../uploads/<?php echo $log['foto_kegiatan']; ?>" target="_blank">
                                <img src="../uploads/<?php echo $log['foto_kegiatan']; ?>" width="80" style="border-radius:5px;">
                            </a>
                        </td>
                        <td class="text-center">
                            <?php
                            if ($log['status_validasi'] == 'Pending') {
                                echo '<span class="badge bg-warning text-dark">Menunggu</span>';
                            } elseif ($log['status_validasi'] == 'Valid') {
                                echo '<span class="badge bg-success">Valid</span>';
                            }
                            ?>
                        </td>
                        <td class="text-center">
                            <?php if ($log['status_validasi'] == 'Pending') { ?>
                                <a href="detail_bimbingan.php?id=<?php echo $id_magang; ?>&validasi=<?php echo $log['id_logbook']; ?>"
                                    class="btn btn-success btn-sm"
                                    onclick="return confirm('Setujui kegiatan ini?')">
                                    <i class="fas fa-check"></i> ACC
                                </a>
                            <?php } else { ?>
                                <small class="text-muted">Sudah di-ACC</small>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</div>
</div>
</body>

</html>