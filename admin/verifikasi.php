<?php include 'header.php'; ?>

<h3>Verifikasi Pengajuan Magang</h3>
<p class="text-muted">Cek apakah tempat magang yang diajukan mahasiswa relevan dengan jurusan.</p>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Mahasiswa</th>
                    <th>Perusahaan Tujuan</th>
                    <th>Lokasi</th>
                    <th>Tgl Pengajuan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                // Ambil data yang statusnya masih 'Pending'
                $query = mysqli_query($koneksi, "SELECT magang.*, users.nama_lengkap, perusahaan.nama_perusahaan, perusahaan.kota 
                                                 FROM magang 
                                                 JOIN users ON magang.id_mahasiswa = users.id_user 
                                                 JOIN perusahaan ON magang.id_perusahaan = perusahaan.id_perusahaan
                                                 WHERE magang.status_magang='Pending'");

                $cek = mysqli_num_rows($query);

                if ($cek == 0) {
                    echo "<tr><td colspan='6' class='text-center text-muted'>Tidak ada pengajuan baru yang perlu diverifikasi.</td></tr>";
                } else {
                    while ($data = mysqli_fetch_array($query)) {
                ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><b><?php echo $data['nama_lengkap']; ?></b></td>
                            <td><?php echo $data['nama_perusahaan']; ?></td>
                            <td><?php echo $data['kota']; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($data['tanggal_pengajuan'])); ?></td>
                            <td class="text-center">
                                <a href="verifikasi.php?aksi=terima&id=<?php echo $data['id_magang']; ?>"
                                    class="btn btn-success btn-sm"
                                    onclick="return confirm('Izinkan mahasiswa magang di sini?')">
                                    <i class="fas fa-check"></i> Izinkan
                                </a>

                                <a href="verifikasi.php?aksi=tolak&id=<?php echo $data['id_magang']; ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Tolak pengajuan ini?')">
                                    <i class="fas fa-times"></i> Tolak
                                </a>
                            </td>
                        </tr>
                <?php }
                } ?>
            </tbody>
        </table>
    </div>
</div>

<?php
if (isset($_GET['aksi'])) {
    $id = $_GET['id'];
    $aksi = $_GET['aksi'];

    if ($aksi == 'terima') {
        // Ubah status jadi 'Diterima' (Artinya Boleh Cetak Surat)
        $update = mysqli_query($koneksi, "UPDATE magang SET status_magang='Diterima' WHERE id_magang='$id'");
        $pesan = "Pengajuan disetujui. Mahasiswa sekarang bisa mencetak surat.";
    } elseif ($aksi == 'tolak') {
        // Ubah status jadi 'Ditolak'
        $update = mysqli_query($koneksi, "UPDATE magang SET status_magang='Ditolak' WHERE id_magang='$id'");
        $pesan = "Pengajuan ditolak.";
    }

    if ($update) {
        echo "<script>alert('$pesan'); window.location='verifikasi.php';</script>";
    }
}
?>

</div>
</div>
</body>

</html>