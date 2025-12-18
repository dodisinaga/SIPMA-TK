<?php
include 'header.php';
$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM users WHERE id_user='$id'"));
?>

<h3>Edit Data User</h3>
<a href="users.php" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Kembali</a>

<div class="card shadow-sm" style="max-width: 600px;">
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" value="<?php echo $data['nama_lengkap']; ?>" required>
            </div>
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" value="<?php echo $data['username']; ?>" required>
            </div>
            <div class="mb-3">
                <label>Password Baru (Opsional)</label>
                <input type="text" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti password">
                <small class="text-muted">Isi hanya jika ingin mereset password user ini.</small>
            </div>
            <div class="mb-3">
                <label>Role</label>
                <select name="role" class="form-select" required>
                    <option value="mahasiswa" <?php if ($data['role'] == 'mahasiswa') echo 'selected'; ?>>Mahasiswa</option>
                    <option value="dosen" <?php if ($data['role'] == 'dosen') echo 'selected'; ?>>Dosen</option>
                    <option value="admin" <?php if ($data['role'] == 'admin') echo 'selected'; ?>>Administrator</option>
                </select>
            </div>
            <button type="submit" name="update" class="btn btn-primary">Update Data</button>
        </form>

        <?php
        if (isset($_POST['update'])) {
            $nama = $_POST['nama'];
            $user = $_POST['username'];
            $role = $_POST['role'];
            $pass_baru = $_POST['password'];

            // Logika Update Password
            if (empty($pass_baru)) {
                // Jika password kosong, update nama & role saja
                $query = "UPDATE users SET nama_lengkap='$nama', username='$user', role='$role' WHERE id_user='$id'";
            } else {
                // Jika password diisi, update semuanya termasuk password baru
                $pass_hash = md5($pass_baru);
                $query = "UPDATE users SET nama_lengkap='$nama', username='$user', password='$pass_hash', role='$role' WHERE id_user='$id'";
            }

            $update = mysqli_query($koneksi, $query);

            if ($update) {
                echo "<script>alert('Data User Berhasil Diupdate'); window.location='users.php';</script>";
            } else {
                echo "<div class='alert alert-danger mt-3'>Gagal update data!</div>";
            }
        }
        ?>
    </div>
</div>

</div>
</div>
</body>

</html>