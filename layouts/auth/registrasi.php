<?php
include __DIR__ . '/../../config/koneksi.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';

    if ($nama === '' || $no_hp === '' || $email === '' || $password === '' || $konfirmasi === '') {
        $errors[] = 'Semua field wajib diisi.';
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }

    if ($password !== $konfirmasi) {
        $errors[] = 'Password dan konfirmasi tidak sama.';
    }

    if ($password !== '' && strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }

    if (empty($errors)) {
        // cek email unik
        $stmt = mysqli_prepare($koneksi, "SELECT id FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = 'Email sudah terdaftar.';
        }
        mysqli_stmt_close($stmt);
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $role = 'mahasiswa';
        $stmt = mysqli_prepare($koneksi, "INSERT INTO users (nama, no_hp, email, password, role) VALUES (?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, 'sssss', $nama, $no_hp, $email, $hash, $role);
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header('Location: login.php');
            exit;
        } else {
            $errors[] = 'Gagal menyimpan data: ' . mysqli_error($koneksi);
            mysqli_stmt_close($stmt);
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <?php include '../../includes/header.php'; ?>

    <style>
        body {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            font-family: "Segoe UI", sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 700px;
            border: none;
            border-radius: 15px;
            padding: 40px;
            background: #fff;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.1);
        }

        h1 {
            font-size: 1.6rem;
            font-weight: 600;
            color: #0d47a1;
            margin-bottom: 10px;
        }

        .footer-custom {
            background: #f8f9fa;
            font-size: 14px;
            color: #555;
        }

        .form-label {
            font-weight: 500;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar bg-body-tertiary shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">SIPMA-TK</a>
        </div>
    </nav>

    <!-- Form Register -->
    <div class="d-flex justify-content-center align-items-center py-5">
        <div class="login-card">

            <h1 class="text-center">Selangkah Lebih Dekat Dengan Tempat Magang Impianmu</h1>
            <p class="text-center mb-4">Silakan buat akun kamu dengan melengkapi data di bawah</p>

            <form action="" method="post">

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email"
                        class="form-control"
                        placeholder="Masukkan email kamu"
                        id="email"
                        name="email"
                        required>
                </div>

                <!-- role -->
                <div class="mb-3">
                    <label class="form-label" for="role">Daftar Sebagai</label>
                    <select class="form-select" id="role" name="role" required>
                        <option value="mahasiswa" selected>Mahasiswa</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input type="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        id="password"
                        name="password"
                        required>
                </div>

                <!-- Confirm Password -->
                <div class="mb-3">
                    <label class="form-label" for="konfirmasi_password">Konfirmasi Password</label>
                    <input type="password"
                        class="form-control"
                        placeholder="Ulangi password"
                        id="konfirmasi_password"
                        name="konfirmasi_password"
                        required>
                </div>

                <!-- Tombol -->
                <button type="submit" class="btn btn-primary w-100 mt-3 py-2">
                    Daftar
                </button>

                <!-- Link ke login -->
                <p class="mt-3 text-center">
                    Sudah punya akun?
                    <a href="login.php" class="text-primary fw-semibold">Login di sini</a>
                </p>

            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-custom text-center p-3">
        © 2025 SIPMA-TK. All rights reserved.
    </footer>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>