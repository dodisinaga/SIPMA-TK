<?php include 'header.php'; ?>

<h3>Tambah User Baru</h3>
<a href="users.php" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Kembali</a>

<div class="card shadow-sm" style="max-width: 600px;">
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" required placeholder="Misal: Budi Santoso">
            </div>
            <div class="mb-3">
                <label>Username (NIM / NIP)</label>
                <input type="text" name="username" class="form-control" required placeholder="Gunakan NIM atau NIP agar unik">
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="text" name="password" class="form-control" required placeholder="Password awal">
            </div>
            <div class="mb-3">
                <label>Role (Hak Akses)</label>
                <select name="role" class="form-select" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="mahasiswa">Mahasiswa</option>
                    <option value="dosen">Dosen</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>
            <button type="submit" name="simpan" class="btn btn-success">Simpan Data</button>
        </form>

        <?php
        if (isset($_POST['simpan'])) {
            $nama = $_POST['nama'];
            $user = $_POST['username'];
            $pass = md5($_POST['password']); // Enkripsi MD5
            $role = $_POST['role'];

            // Cek apakah username sudah ada?
            $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$user'");
            if (mysqli_num_rows($cek) > 0) {
                echo "<div class='alert alert-danger mt-3'>Username sudah terpakai! Ganti yang lain.</div>";
            } else {
                $simpan = mysqli_query($koneksi, "INSERT INTO users VALUES (NULL, '$nama', '$user', '$pass', '$role')");
                if ($simpan) {
                    echo "<script>alert('User Berhasil Ditambahkan'); window.location='users.php';</script>";
                }
            }
        }
        ?>
    </div>
</div>

</div>
</div>
</body>

</html>