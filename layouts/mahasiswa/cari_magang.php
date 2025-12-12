<?php
// This file renders a search card + daftar lowongan untuk mahasiswa.
// If `$koneksi` belum tersedia, include koneksi database.
if (!isset($koneksi)) {
    include __DIR__ . '/../../config/koneksi.php';
}
?>

<div class="search-component py-4">
    <div class="container px-3">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card shadow-sm p-4 rounded">
                    <h4 class="mb-3 text-center">Temukan Lowongan Magang</h4>
                    <form class="d-flex gap-2" role="search" method="get" action="">
                        <input class="form-control form-control-lg rounded-start" type="search" name="q" placeholder="Cari magang, perusahaan, lokasi..." aria-label="Search" />
                        <button class="btn btn-primary btn-lg rounded-end" type="submit">Cari</button>
                    </form>
                    <p class="mt-3 text-center text-muted small mb-0">Tip: coba kata kunci seperti "Frontend", "Jakarta", atau nama perusahaan.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Daftar lowongan -->
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <h4 class="mb-3">Daftar Lowongan Aktif</h4>
            <div class="row">
                <?php
                $query = "SELECT * FROM lowongan ORDER BY id DESC";
                $tampil = mysqli_query($koneksi, $query);

                if ($tampil && mysqli_num_rows($tampil) > 0) {
                    while ($data = mysqli_fetch_assoc($tampil)) {
                ?>
                        <div class="col-12 col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="d-flex align-items-center justify-content-center p-3 bg-white rounded-top" style="height:120px;">
                                    <img src="../../assets/images/<?php echo htmlspecialchars($data['logo']); ?>"
                                        class="img-fluid"
                                        alt="Logo"
                                        style="max-height:80px; object-fit:contain;">
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold text-dark"><?php echo htmlspecialchars($data['posisi']); ?></h5>
                                    <p class="text-muted small mb-2">
                                        <i class="bi bi-building"></i> <?php echo htmlspecialchars($data['perusahaan']); ?> •
                                        <i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($data['lokasi']); ?>
                                    </p>
                                    <p class="card-text small text-secondary mb-3 flex-grow-1">
                                        <?php echo substr(htmlspecialchars($data['deskripsi']), 0, 120) . '...'; ?>
                                    </p>

                                    <div class="mb-3">
                                        <span class="badge bg-success-subtle text-success border border-success-subtle"><?php echo htmlspecialchars($data['tipe']); ?></span>
                                        <span class="badge bg-light text-dark border"><?php echo htmlspecialchars($data['durasi']); ?></span>
                                        <span class="badge bg-light text-dark border"><?php echo htmlspecialchars($data['work_mode']); ?></span>
                                    </div>

                                    <a href="#" class="btn btn-outline-primary btn-sm w-100 mt-auto">Daftar</a>
                                </div>
                            </div>
                        </div>
                <?php
                    }
                } else {
                    echo '<div class="col-12"><p class="text-muted">Belum ada lowongan saat ini.</p></div>';
                }
                ?>
            </div>
        </div>
    </div>
</div>