<?php include 'header.php';

$id_magang = $_GET['id'];

// --- PERBAIKAN QUERY (KUNCI UTAMA) ---
// Perhatikan bagian: LEFT JOIN nilai ...
// Ini agar data tetap muncul walaupun belum ada nilai
$query = mysqli_query($koneksi, "SELECT magang.*, users.nama_lengkap, nilai.* FROM magang 
                                 JOIN users ON magang.id_mahasiswa = users.id_user 
                                 LEFT JOIN nilai ON magang.id_magang = nilai.id_magang 
                                 WHERE magang.id_magang='$id_magang'");

$data = mysqli_fetch_array($query);

// Mencegah error jika data nilai masih kosong (NULL)
if (!$data) {
    // Jika data tidak ditemukan sama sekali (kasus jarang)
    echo "<div class='alert alert-danger'>Data magang tidak ditemukan.</div>";
    exit();
}

// Set nilai default ke 0 jika belum dinilai
$val_lapangan = isset($data['nilai_lapangan']) ? $data['nilai_lapangan'] : 0;
$val_seminar  = isset($data['nilai_seminar']) ? $data['nilai_seminar'] : 0;
$val_laporan  = isset($data['nilai_laporan']) ? $data['nilai_laporan'] : 0;
?>

<h3>Input Penilaian Akhir</h3>
<p>Mahasiswa: <b><?php echo $data['nama_lengkap']; ?></b></p>
<a href="bimbingan.php" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Kembali</a>

<div class="row">
    <div class="col-md-5">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-info text-white">
                <i class="fas fa-file-pdf"></i> File Laporan Akhir
            </div>
            <div class="card-body text-center">

                <?php
                // Cek apakah kolom file_laporan_akhir ada isinya?
                if (!empty($data['file_laporan_akhir'])) {
                ?>
                    <i class="fas fa-file-pdf fa-5x text-danger mb-3"></i><br>
                    <p class="text-muted text-break"><?php echo $data['file_laporan_akhir']; ?></p>

                    <a href="../uploads/<?php echo $data['file_laporan_akhir']; ?>" target="_blank" class="btn btn-primary w-100">
                        <i class="fas fa-download"></i> Download / Baca Laporan
                    </a>

                <?php } else { ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-circle"></i> Mahasiswa belum mengupload Laporan Akhir.
                    </div>
                <?php } ?>

            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">Form Penilaian</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Nilai dari Perusahaan (Lapangan)</label>
                        <input type="number" name="n_lapangan" class="form-control" max="100" required value="<?php echo $val_lapangan; ?>">
                        <small class="text-muted">Bobot: 40%</small>
                    </div>
                    <div class="mb-3">
                        <label>Nilai Seminar</label>
                        <input type="number" name="n_seminar" class="form-control" max="100" required value="<?php echo $val_seminar; ?>">
                        <small class="text-muted">Bobot: 30%</small>
                    </div>
                    <div class="mb-3">
                        <label>Nilai Laporan Akhir</label>
                        <input type="number" name="n_laporan" class="form-control" max="100" required value="<?php echo $val_laporan; ?>">
                        <small class="text-muted">Bobot: 30%</small>
                    </div>

                    <button type="submit" name="simpan_nilai" class="btn btn-primary w-100">
                        <i class="fas fa-calculator"></i> Hitung & Simpan Nilai
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
if (isset($_POST['simpan_nilai'])) {
    $n1 = $_POST['n_lapangan'];
    $n2 = $_POST['n_seminar'];
    $n3 = $_POST['n_laporan'];

    // Rumus Nilai
    $nilai_akhir = ($n1 * 0.4) + ($n2 * 0.3) + ($n3 * 0.3);

    // Tentukan Grade
    if ($nilai_akhir >= 80) {
        $grade = 'A';
    } elseif ($nilai_akhir >= 70) {
        $grade = 'B';
    } elseif ($nilai_akhir >= 60) {
        $grade = 'C';
    } elseif ($nilai_akhir >= 50) {
        $grade = 'D';
    } else {
        $grade = 'E';
    }

    // Cek apakah harus INSERT atau UPDATE
    // Kita cek tabel nilai berdasarkan id_magang
    $cek_lagi = mysqli_query($koneksi, "SELECT * FROM nilai WHERE id_magang='$id_magang'");

    if (mysqli_num_rows($cek_lagi) > 0) {
        // UPDATE jika sudah ada
        $query_simpan = "UPDATE nilai SET 
                  nilai_lapangan='$n1', nilai_seminar='$n2', nilai_laporan='$n3', 
                  nilai_akhir='$nilai_akhir', grade='$grade' 
                  WHERE id_magang='$id_magang'";
    } else {
        // INSERT jika belum ada
        $query_simpan = "INSERT INTO nilai VALUES (NULL, '$id_magang', '$n1', '$n2', '$n3', '$nilai_akhir', '$grade')";
    }

    if (mysqli_query($koneksi, $query_simpan)) {
        // Update status magang jadi Selesai
        mysqli_query($koneksi, "UPDATE magang SET status_magang='Selesai' WHERE id_magang='$id_magang'");
        echo "<script>alert('Nilai tersimpan! Grade: $grade'); window.location='bimbingan.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan nilai');</script>";
    }
}
?>

</div>
</div>
</body>

</html>