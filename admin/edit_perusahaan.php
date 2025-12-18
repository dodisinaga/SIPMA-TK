<?php
include 'header.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data lama dari database berdasarkan ID
$query = mysqli_query($koneksi, "SELECT * FROM perusahaan WHERE id_perusahaan='$id'");
$data = mysqli_fetch_array($query);
?>

<h3>Edit Data Perusahaan</h3>

<div class="card mt-3" style="max-width: 600px;">
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $data['id_perusahaan']; ?>">

            <div class="mb-3">
                <label>Nama Perusahaan</label>
                <input type="text" name="nama" class="form-control" required
                    value="<?php echo $data['nama_perusahaan']; ?>">
            </div>

            <div class="mb-3">
                <label>Alamat Lengkap</label>
                <textarea name="alamat" class="form-control" required><?php echo $data['alamat_perusahaan']; ?></textarea>
            </div>

            <div class="mb-3">
                <label>Kota</label>
                <input type="text" name="kota" class="form-control" required
                    value="<?php echo $data['kota']; ?>">
            </div>

            <div class="mb-3">
                <label>Tujuan Surat (Jabatan)</label>
                <input type="text" name="tujuan" class="form-control" required
                    value="<?php echo $data['tujuan_surat']; ?>">
            </div>

            <a href="perusahaan.php" class="btn btn-secondary">Batal</a>
            <button type="submit" name="update" class="btn btn-primary">Update Data</button>
        </form>

        <?php
        // Proses Update Data
        if (isset($_POST['update'])) {
            $id_lama = $_POST['id'];
            $nama = $_POST['nama'];
            $alamat = $_POST['alamat'];
            $kota = $_POST['kota'];
            $tujuan = $_POST['tujuan'];

            // Query Update
            $update = mysqli_query($koneksi, "UPDATE perusahaan SET 
                            nama_perusahaan='$nama', 
                            alamat_perusahaan='$alamat', 
                            kota='$kota', 
                            tujuan_surat='$tujuan' 
                            WHERE id_perusahaan='$id_lama'");

            if ($update) {
                echo "<script>alert('Data Berhasil Diupdate'); window.location='perusahaan.php';</script>";
            } else {
                echo "<div class='alert alert-danger mt-3'>Gagal mengupdate data!</div>";
            }
        }
        ?>
    </div>
</div>

</div>
</div>
</body>

</html>