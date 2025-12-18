<?php include 'header.php'; ?>

<h3>Plotting Dosen Pembimbing</h3>
<p>Daftar mahasiswa yang sudah diterima perusahaan dan menunggu penetapan dosen.</p>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Mahasiswa</th>
                    <th>Perusahaan</th>
                    <th>Bukti Diterima</th>
                    <th>Pilih Dosen</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // 1. Ambil data magang yang statusnya 'Menunggu Dosen'
                // Kita perlu JOIN tabel users (untuk nama mhs) dan perusahaan (untuk nama PT)
                $query = mysqli_query($koneksi, "SELECT magang.*, users.nama_lengkap, perusahaan.nama_perusahaan 
                                                 FROM magang 
                                                 JOIN users ON magang.id_mahasiswa = users.id_user
                                                 JOIN perusahaan ON magang.id_perusahaan = perusahaan.id_perusahaan
                                                 WHERE magang.status_magang='Menunggu Dosen'");

                $no = 1;
                $cek = mysqli_num_rows($query);

                if ($cek == 0) {
                    echo "<tr><td colspan='6' class='text-center text-muted'>Tidak ada mahasiswa yang perlu di-plotting saat ini.</td></tr>";
                } else {
                    while ($data = mysqli_fetch_array($query)) {
                ?>
                        <form method="POST" action="">
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <b><?php echo $data['nama_lengkap']; ?></b><br>
                                    <small class="text-muted">Tgl Upload: <?php echo $data['tanggal_pengajuan']; ?></small>
                                </td>
                                <td><?php echo $data['nama_perusahaan']; ?></td>
                                <td>
                                    <a href="../uploads/<?php echo $data['file_surat_balasan']; ?>" target="_blank" class="btn btn-sm btn-info text-white">
                                        <i class="fas fa-eye"></i> Cek Surat
                                    </a>
                                </td>
                                <td>
                                    <input type="hidden" name="id_magang" value="<?php echo $data['id_magang']; ?>">

                                    <select name="id_dosen" class="form-select" required>
                                        <option value="">-- Pilih Dosen --</option>
                                        <?php
                                        // Ambil list dosen dari tabel users
                                        $dosen = mysqli_query($koneksi, "SELECT * FROM users WHERE role='dosen'");
                                        while ($d = mysqli_fetch_array($dosen)) {
                                            echo "<option value='" . $d['id_user'] . "'>" . $d['nama_lengkap'] . "</option>";
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td>
                                    <button type="submit" name="simpan" class="btn btn-success btn-sm">
                                        <i class="fas fa-check"></i> Tetapkan
                                    </button>
                                </td>
                            </tr>
                        </form>
                <?php
                    } // End While
                } // End Else
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php
if (isset($_POST['simpan'])) {
    $id_magang = $_POST['id_magang'];
    $id_dosen = $_POST['id_dosen'];

    // Update tabel magang: Masukkan ID Dosen & Ubah Status jadi 'Aktif'
    $update = mysqli_query($koneksi, "UPDATE magang SET 
                                      id_dosen='$id_dosen', 
                                      status_magang='Aktif' 
                                      WHERE id_magang='$id_magang'");

    if ($update) {
        echo "<script>alert('Berhasil! Dosen pembimbing telah ditetapkan.'); window.location='plotting.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data.');</script>";
    }
}
?>

</div>
</div>
</body>

</html>