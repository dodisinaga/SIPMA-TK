<!-- navbar 1 -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary px-5">
    <div class="container-fluid">

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="#">Peserta</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Tentang SIPMA-TK</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Tim-Penyusun</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<!-- navbar 1 end -->

<!-- Navbar 2 -->
<nav class="navbar navbar-expand-lg navbar-light bg-light px-5 sticky-top">
    <div class="container-fluid">

        <!-- Toggler -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="/SIPMA-TK/assets/images/logo-SIPMA-TK.png" alt="Logo" width="30" height="24" class="me-2">
            SIPMA-TK
        </a>

        <!-- Menu -->
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">

                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="/SIPMA-TK/layouts/mahasiswa/dashboard_mahasiswa.php">Cari Magang</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/SIPMA-TK/layouts/mahasiswa/list_perusahaan.php">List Perusahaan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">Pengajuan</a>
                </li>

                <li class="nav-item">
                    <!-- Example single danger button -->
                    <div class="btn-group">
                        <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            Nama Pengguna
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Profile</a></li>
                            <li><a class="dropdown-item" href="#">Logout</a></li>
                        </ul>
                    </div>
                </li>

            </ul>
        </div>

    </div>
</nav>