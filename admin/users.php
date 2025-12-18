<?php include 'header.php'; ?>

<h3>Manajemen Data Pengguna</h3>
<p class="text-muted">Kelola akun Dosen, Mahasiswa, dan Admin.</p>

<a href="tambah_user.php" class="btn btn-success mb-3"><i class="fas fa-plus"></i> Tambah User Baru</a>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>Username / NIM / NIP</th>
                    <th>Role (Peran)</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                // Urutkan berdasarkan Role agar rapi
                $query = mysqli_query($koneksi, "SELECT * FROM users ORDER BY role ASC, nama_lengkap ASC");
                while ($data = mysqli_fetch_array($query)) {
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $data['nama_lengkap']; ?></td>
                        <td><?php echo $data['username']; ?></td>
                        <td>
                            <?php
                            if ($data['role'] == 'admin') {
                                echo '<span class="badge bg-danger">Admin</span>';
                            } elseif ($data['role'] == 'dosen') {
                                echo '<span class="badge bg-success">Dosen</span>';
                            } else {
                                echo '<span class="badge bg-primary">Mahasiswa</span>';
                            }
                            ?>
                        </td>
                        <td>
                            <a href="edit_user.php?id=<?php echo $data['id_user']; ?>" class="btn btn-sm btn-warning text-white"><i class="fas fa-edit"></i> Edit</a>
                            <a href="hapus_user.php?id=<?php echo $data['id_user']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus user ini?')"><i class="fas fa-trash"></i> Hapus</a>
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