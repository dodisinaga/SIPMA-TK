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
            max-width: 500px;
            border: none;
            border-radius: 15px;
            padding: 40px;
            background: #ffffff;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.1);
        }

        h1 {
            font-size: 1.8rem;
            font-weight: 600;
            color: #0d47a1;
            margin-bottom: 25px;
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

    <!-- Login Card Section -->
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="login-card">
            <h1 class="text-center">Portal Magang Teknik Komputer</h1>

            <form action="../../config/proses-login.php" method="POST">

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        placeholder="Masukkan email Anda"
                        required>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        required>
                </div>

                <!-- Button -->
                <button type="submit" class="btn btn-primary w-100 mt-3 py-2" name="login">
                    Masuk
                </button>

                <!-- Register link -->
                <p class="mt-3 text-center">
                    Belum punya akun?
                    <a href="registrasi.php" class="text-primary fw-semibold">Daftar di sini</a>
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