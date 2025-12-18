<?php include 'header.php'; ?>

<h3>Data Perusahaan (Mitra Magang)</h3>
<p class="text-muted">Data ini akan muncul di rekomendasi mahasiswa.</p>

<a href="tambah_perusahaan.php" class="btn btn-success mb-3">+ Tambah Perusahaan</a>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Perusahaan</th>
                    <th>Alamat</th>
                    <th>Tujuan Surat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $query = mysqli_query($koneksi, "SELECT * FROM perusahaan ORDER BY id_perusahaan DESC");
                while ($data = mysqli_fetch_array($query)) {
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><b><?php echo $data['nama_perusahaan']; ?></b></td>
                        <td><?php echo $data['alamat_perusahaan']; ?>, <?php echo $data['kota']; ?></td>
                        <td><?php echo $data['tujuan_surat']; ?></td>
                        <td>
                            <a href="edit_perusahaan.php?id=<?php echo $data['id_perusahaan']; ?>"
                                class="btn btn-sm btn-warning text-white">
                                <i class="fas fa-edit"></i> Edit
                            </a>

                            <a href="hapus_perusahaan.php?id=<?php echo $data['id_perusahaan']; ?>"
                                class="btn btn-sm btn-danger"
                                onclick="return confirm('Yakin hapus data ini?')">
                                <i class="fas fa-trash"></i> Hapus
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