<?php
include 'koneksi.php';

// Jika tombol daftar ditekan
if (isset($_POST['registrasi'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = md5($_POST['password']); // Enkripsi MD5 agar sama dengan login
    $role = $_POST['role'];

    // 1. Cek apakah username sudah ada?
    $cek_user = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    
    if (mysqli_num_rows($cek_user) > 0) {
        $pesan_error = "Username/NIM sudah terdaftar! Silakan login atau gunakan username lain.";
    } else {
        // 2. Jika belum ada, simpan ke database
        $insert = mysqli_query($koneksi, "INSERT INTO users (nama_lengkap, username, password, role) 
                                          VALUES ('$nama', '$username', '$password', '$role')");
        
        if ($insert) {
            echo "<script>
                    alert('Registrasi Berhasil! Silakan Login.');
                    window.location='index.php';
                  </script>";
        } else {
            $pesan_error = "Gagal mendaftar, silakan coba lagi.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    
    <?php include 'includes/header.php'; ?>
    <style>
        body {
            background: linear-gradient(135deg, #66BB6A, #43A047);
            font-family: "Segoe UI", sans-serif;
        }
        .card-regis { max-width: 500px; margin: 50px auto; }
    </style>
</head>
<body>
    <nav class="navbar bg-body-tertiary shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold " href="#">SIPMA-TK</a>
        </div>
    </nav>
    <div class="container">
        <div class="card card-regis shadow-sm">
            <div class="card-body p-4">
                <h4 class="text-center mb-4">Pendaftaran Akun Baru</h4>
                
                <?php if(isset($pesan_error)) { ?>
                    <div class="alert alert-danger"><?php echo $pesan_error; ?></div>
                <?php } ?>

                <form method="POST">
                    <div class="mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" required placeholder="Contoh: Andi Saputra">
                    </div>
                    
                    <div class="mb-3">
                        <label>Username (NIM / NIP)</label>
                        <input type="text" name="username" class="form-control" required placeholder="Gunakan NIM atau NIP">
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="Buat password aman">
                    </div>

                    <div class="mb-3">
                        <label>Daftar Sebagai</label>
                        <select name="role" class="form-select" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="mahasiswa">Mahasiswa</option>
                            <option value="dosen">Dosen Pembimbing</option>
                            </select>
                    </div>

                    <button type="submit" name="registrasi" class="btn btn-success w-100 mb-3">Daftar Sekarang</button>
                    
                    <div class="text-center">
                        Sudah punya akun? <a href="index.php">Login di sini</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- footer -->
    <div class="footer bg-body-tertiary shadow-sm mt-auto">
        <footer class="text-center p-3 shadow-sm">
            © 2025 SIPMA-TK. All rights reserved.
        </footer>
    </div>

</body>
</html>