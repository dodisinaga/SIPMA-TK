<?php include 'header.php';

// Proses ajukan magang ke perusahaan yang terdaftar (via ?ajukan=ID)
if (isset($_GET['ajukan'])) {
    $id_perusahaan = intval($_GET['ajukan']);
    $id_mahasiswa = $_SESSION['id_user'];

    // Cek apakah mahasiswa sudah memiliki pengajuan aktif
    $cek = mysqli_query($koneksi, "SELECT * FROM magang WHERE id_mahasiswa='$id_mahasiswa'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<div class='alert alert-warning'>Gagal: Anda sudah memiliki pengajuan magang aktif. Cek menu Status.</div>";
    } else {
        $q = mysqli_query($koneksi, "INSERT INTO magang (id_magang, id_mahasiswa, id_perusahaan, tanggal_pengajuan, status_magang) VALUES (NULL, '$id_mahasiswa', '$id_perusahaan', NOW(), 'Pending')");
        if ($q) {
            echo "<script>alert('Pengajuan berhasil dikirim.'); window.location='status.php';</script>";
            exit();
        } else {
            echo "<div class='alert alert-danger'>Gagal mengajukan magang: " . mysqli_error($koneksi) . "</div>";
        }
    }
}

// Ambil daftar perusahaan rekomendasi
$res = mysqli_query($koneksi, "SELECT * FROM perusahaan ORDER BY nama_perusahaan ASC");
?>

<div class="alert alert-info d-flex justify-content-between align-items-center">
    <span>Tidak menemukan perusahaan yang cocok? Ajukan perusahaan pilihanmu sendiri.</span>
    <a href="ajukan_mandiri.php" class="btn btn-success"><i class="fas fa-plus-circle"></i> Input Perusahaan Baru</a>
</div>

<div class="row">
    <div class="col-12">
        <h3>Daftar Perusahaan Rekomendasi</h3>
    </div>

    <?php if (!$res || mysqli_num_rows($res) == 0) { ?>
        <div class="col-12">
            <div class="alert alert-secondary">Belum ada perusahaan terdaftar.</div>
        </div>
    <?php } else {
        while ($row = mysqli_fetch_assoc($res)) { ?>
            <div class="col-md-6">
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-1"><?php echo htmlspecialchars($row['nama_perusahaan']); ?></h5>
                        <p class="mb-1 text-muted small"><?php echo htmlspecialchars($row['kota']); ?></p>
                        <p class="mb-1 text-truncate"><?php echo nl2br(htmlspecialchars($row['alamat_perusahaan'])); ?></p>
                        <p class="mb-2"><small class="text-muted">Tujuan Surat: <?php echo htmlspecialchars($row['tujuan_surat']); ?></small></p>

                        <div class="d-flex gap-2">
                            <a href="?ajukan=<?php echo intval($row['id_perusahaan']); ?>" class="btn btn-success btn-sm">Ajukan Magang</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php }
    } ?>
</div>

<?php include '../includes/footer.php'; ?>