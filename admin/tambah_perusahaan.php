<?php include 'header.php'; ?>

<h3>Tambah Perusahaan Baru</h3>

<div class="card mt-3" style="max-width: 600px;">
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label>Nama Perusahaan</label>
                <input type="text" name="nama" class="form-control" required placeholder="Contoh: PT Telkom Akses">
            </div>
            <div class="mb-3">
                <label>Alamat Lengkap</label>
                <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="mb-3">
                <label>Kota</label>
                <input type="text" name="kota" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Tujuan Surat (Jabatan)</label>
                <input type="text" name="tujuan" class="form-control" required placeholder="Contoh: HRD Manager / Kepala Divisi IT">
                <small class="text-muted">Ini akan dicetak di header surat pengantar.</small>
            </div>
            <a href="perusahaan.php" class="btn btn-secondary">Kembali</a>
            <button type="submit" name="simpan" class="btn btn-success">Simpan Data</button>
        </form>

        <?php
        if (isset($_POST['simpan'])) {
            $nama = $_POST['nama'];
            $alamat = $_POST['alamat'];
            $kota = $_POST['kota'];
            $tujuan = $_POST['tujuan'];

            $simpan = mysqli_query($koneksi, "INSERT INTO perusahaan VALUES (NULL, '$nama', '$alamat', '$kota', '$tujuan')");

            if ($simpan) {
                echo "<script>alert('Data Berhasil Disimpan'); window.location='perusahaan.php';</script>";
            } else {
                echo "<div class='alert alert-danger mt-3'>Gagal menyimpan!</div>";
            }
        }
        ?>
    </div>
</div>

</div>
</div>
</body>
</html>