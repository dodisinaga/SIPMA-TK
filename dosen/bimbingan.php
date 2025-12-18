<?php include 'header.php'; ?>

<h3>Daftar Mahasiswa Bimbingan</h3>
<p>Klik tombol aksi untuk melihat logbook atau memberikan penilaian.</p>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Mahasiswa</th>
                    <th>Lokasi Magang</th>
                    <th>Logbook Masuk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $id_dosen = $_SESSION['id_user'];
                $no = 1;
                // Join tabel magang, users (mahasiswa), dan perusahaan
                $query = mysqli_query($koneksi, "SELECT magang.*, users.nama_lengkap, perusahaan.nama_perusahaan 
                                                 FROM magang 
                                                 JOIN users ON magang.id_mahasiswa = users.id_user 
                                                 JOIN perusahaan ON magang.id_perusahaan = perusahaan.id_perusahaan
                                                 WHERE magang.id_dosen='$id_dosen'");

                while ($data = mysqli_fetch_array($query)) {
                    // Hitung ada berapa logbook yang statusnya masih 'Pending' (Butuh Validasi)
                    $id_m = $data['id_magang'];
                    $cek_log = mysqli_query($koneksi, "SELECT * FROM logbook WHERE id_magang='$id_m' AND status_validasi='Pending'");
                    $pending = mysqli_num_rows($cek_log);
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><b><?php echo $data['nama_lengkap']; ?></b></td>
                        <td><?php echo $data['nama_perusahaan']; ?></td>
                        <td>
                            <?php if ($pending > 0) { ?>
                                <span class="badge bg-danger"><?php echo $pending; ?> Belum Divalidasi</span>
                            <?php } else { ?>
                                <span class="badge bg-success">Semua Aman</span>
                            <?php } ?>
                        </td>
                        <td>
                            <a href="detail_bimbingan.php?id=<?php echo $data['id_magang']; ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-book-open"></i> Periksa Logbook
                            </a>

                            <a href="input_nilai.php?id=<?php echo $data['id_magang']; ?>" class="btn btn-warning btn-sm">
                                <i class="fas fa-star"></i> Nilai
                            </a>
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