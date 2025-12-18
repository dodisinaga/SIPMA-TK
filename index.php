<?php
session_start();
include 'koneksi.php';

// Jika tombol login ditekan
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // Password di-hash dengan MD5

    // Cek user di database
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($query);

        // Simpan data login ke session
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama'] = $data['nama_lengkap'];
        $_SESSION['role'] = $data['role'];
        $_SESSION['status'] = "login";

        // Arahkan ke halaman sesuai role
        if ($data['role'] == "admin") {
            header("location:admin/dashboard.php");
        } else if ($data['role'] == "dosen") {
            header("location:dosen/dashboard.php");
        } else if ($data['role'] == "mahasiswa") {
            header("location:mahasiswa/dashboard.php");
        }
    } else {
        $pesan = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <?php include 'includes/header.php'; ?>
    <style>
        body {
            background: linear-gradient(135deg,#66BB6A, #43A047);
            font-family: "Segoe UI", sans-serif;
        }

        .card-login {
            max-width: 400px;
            margin: 100px auto;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">
    <nav class="navbar bg-body-tertiary shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold " href="#">SIPMA-TK</a>
        </div>
    </nav>

    <div class="container flex-fill">
        <div class="card card-login shadow-sm ">
            <div class="card-body p-4">
                <h4 class="text-center mb-4">Sistem Informasi Pengelolaan<br>Magang Teknik Komputer</h4>

                <?php if (isset($pesan)) { ?>
                    <div class="alert alert-danger"><?php echo $pesan; ?></div>
                <?php } ?>

                <form method="POST">
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required placeholder="Masukkan Username">
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="Masukkan Password">
                    </div>
                    <button type="submit" name="login" class="btn btn-success bg-success- w-100">Login Masuk</button>
                    <!-- Daftar akun -->
                    <p class="mt-3 text-center">
                        Belum punya akun?
                        <a href="registrasi.php" class="text-primary fw-semibold">Daftar di sini</a>
                    </p>
                </form>
            </div>

        </div>
        <!-- Footer -->

    </div>
    <div class="footer bg-body-tertiary shadow-sm mt-auto">

        <footer class="text-center p-3 shadow-sm">
            © 2025 SIPMA-TK. All rights reserved.
        </footer>
    </div>

</body>

</html>