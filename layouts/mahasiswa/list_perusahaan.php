<!DOCTYPE html>
<html lang="en">

<head>
    <?php include '../../includes/header.php'; ?>
</head>

<body>

    <?php include '../../includes/navbar.php'; ?>
    <!-- cari perusahaan -->
    <div class="row justify-content-center p-3 card bg-info-subtle">
        <h1>Perusahaan</h1>
        <div class="search-component py-4">
            <div class="container px-3">
                <div class="row justify-content-center">
                    <div class="col-12">
                        <div class="card shadow-sm p-4 rounded">
                            <form class="d-flex gap-2" role="search">
                                <input class="form-control form-control-lg rounded-start" type="search" name="q" placeholder="Cari perusahaan..." aria-label="Search" />
                                <button class="btn btn-primary btn-lg rounded-end" type="submit">Cari</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- daftar perusahaan -->
    <section class="py-4">
        <div class="container">
            <h3 class="mb-4">Daftar Perusahaan</h3>

            <div class="row g-4">
                <?php
                // Example static cards. Replace with loop from DB when ready.
                $companies = [
                    [
                        'logo' => '/SIPMA-TK/assets/images/logo-SIPMA-TK.png',
                        'name' => 'PT Pelindo Terminal Petikemas',
                        'active' => 18,
                        'total' => 561,
                        'rating' => 5.0,
                    ],
                    [
                        'logo' => '/SIPMA-TK/assets/images/never-give-up-min-min.png',
                        'name' => 'CV Solusi Teknologi',
                        'active' => 7,
                        'total' => 42,
                        'rating' => 4.6,
                    ],
                    [
                        'logo' => '/SIPMA-TK/assets/images/picture1.png',
                        'name' => 'StartUp ABC',
                        'active' => 3,
                        'total' => 15,
                        'rating' => 4.2,
                    ],
                    [
                        'logo' => '/SIPMA-TK/assets/images/picture1.png',
                        'name' => 'StartUp ABC',
                        'active' => 3,
                        'total' => 15,
                        'rating' => 4.2,
                    ],
                    [
                        'logo' => '/SIPMA-TK/assets/images/picture1.png',
                        'name' => 'StartUp ABC',
                        'active' => 3,
                        'total' => 15,
                        'rating' => 4.2,
                    ],
                    [
                        'logo' => '/SIPMA-TK/assets/images/picture1.png',
                        'name' => 'StartUp ABC',
                        'active' => 3,
                        'total' => 15,
                        'rating' => 4.2,
                    ],
                ];

                foreach ($companies as $c) : ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex align-items-center mb-3">
                                    <img src="<?= htmlspecialchars($c['logo']) ?>" alt="logo" style="height:48px; width:auto; object-fit:contain;" class="me-3">
                                    <div>
                                        <h5 class="mb-0 fw-bold"><?= htmlspecialchars($c['name']) ?></h5>
                                        <small class="text-muted">Jumlah Lowongan Aktif : <?= $c['active'] ?> / <?= $c['total'] ?></small>
                                    </div>
                                </div>

                                <p class="text-muted small mb-4">Deskripsi singkat perusahaan atau industri bisa ditempatkan di sini untuk memberi gambaran pada pencari magang.</p>

                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#ffc107" class="bi bi-star-fill me-2" viewBox="0 0 16 16">
                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.32-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.63.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"/>
                                        </svg>
                                        <span class="fw-semibold"><?= $c['rating'] ?></span>
                                    </div>

                                    <a href="#" class="btn btn-sm btn-primary">Lihat Profil</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination (placeholder) -->
            <div class="mt-4 d-flex justify-content-center">
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </section>

    <!-- footer -->
    <?php include '../../includes/footer.php'; ?>
    <!-- js bootstrap -->
    <script src="../../assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>