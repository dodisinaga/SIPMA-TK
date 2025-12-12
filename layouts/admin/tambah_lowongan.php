<?php
include __DIR__ . '/../../config/koneksi.php';

// --- LOGIKA TAMBAH DATA ---
if (isset($_POST['submit'])) {
    // 1. Sanitasi Input (PENTING! Agar tidak kena SQL Injection/Error tanda kutip)
    $posisi     = mysqli_real_escape_string($koneksi, $_POST['posisi']);
    $perusahaan = mysqli_real_escape_string($koneksi, $_POST['perusahaan']);
    $lokasi     = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $deskripsi  = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $tipe       = mysqli_real_escape_string($koneksi, $_POST['tipe']);
    $durasi     = mysqli_real_escape_string($koneksi, $_POST['durasi']);
    $mode       = mysqli_real_escape_string($koneksi, $_POST['work_mode']);

    // 2. Proses Upload Gambar
    $nama_file   = $_FILES['logo']['name'];
    $source      = $_FILES['logo']['tmp_name'];
    $folder      = __DIR__ . '/../../assets/images/';

    // Cek apakah folder ada, jika tidak buat dulu (opsional)
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    // Validasi sederhana: Cek apakah user benar-benar upload file
    if ($nama_file != '') {
        // Rename file agar unik (pake uniqid lebih aman dari rand)
        $ext = pathinfo($nama_file, PATHINFO_EXTENSION);
        $nama_baru = uniqid() . '.' . $ext;

        // Pindahkan file
        if (move_uploaded_file($source, $folder . $nama_baru)) {

            $query = "INSERT INTO lowongan (posisi, perusahaan, lokasi, deskripsi, tipe, durasi, work_mode, logo) 
                      VALUES ('$posisi', '$perusahaan', '$lokasi', '$deskripsi', '$tipe', '$durasi', '$mode', '$nama_baru')";

            $result = mysqli_query($koneksi, $query);

            if ($result) {
                echo "<script>alert('Lowongan berhasil ditambahkan!'); window.location='tambah_lowongan.php';</script>";
            } else {
                echo "<script>alert('Gagal simpan ke database: " . mysqli_error($koneksi) . "');</script>";
            }
        } else {
            echo "<script>alert('Gagal upload gambar.');</script>";
        }
    } else {
        echo "<script>alert('Harap pilih logo perusahaan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <?php include __DIR__ . '/../../includes/header.php'; ?>
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="row">

            <div class="col-12 mb-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Tambah Lowongan</h5>
                    </div>
                    <div class="card-body">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="mb-2">
                                <label class="form-label">Posisi</label>
                                <input type="text" name="posisi" class="form-control" placeholder="Cth: Frontend Intern" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Perusahaan</label>
                                <input type="text" name="perusahaan" class="form-control" placeholder="Cth: Tokopedia" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Lokasi</label>
                                <input type="text" name="lokasi" class="form-control" placeholder="Cth: Jakarta Selatan" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="row">
                                <div class="col-6 mb-2">
                                    <label class="form-label">Tipe</label>
                                    <select name="tipe" class="form-select">
                                        <option value="Magang">Magang</option>
                                        <option value="Fulltime">Fulltime</option>
                                    </select>
                                </div>
                                <div class="col-6 mb-2">
                                    <label class="form-label">Durasi</label>
                                    <input type="text" name="durasi" class="form-control" placeholder="Cth: 6 Bulan" required>
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Mode Kerja</label>
                                <select name="work_mode" class="form-select">
                                    <option value="On Site">On Site</option>
                                    <option value="Remote">Remote</option>
                                    <option value="Hybrid">Hybrid</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Logo Perusahaan</label>
                                <input type="file" name="logo" class="form-control" accept="image/*" required>
                            </div>

                            <button type="submit" name="submit" class="btn btn-primary w-100">Simpan Lowongan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Baris kedua: daftar lowongan -->
        <div class="row">
            <div class="col-12">
                <h4 class="mb-3">Daftar Lowongan Aktif</h4>
                <div class="row">
                    <?php
                    $query = "SELECT * FROM lowongan ORDER BY id DESC";
                    $tampil = mysqli_query($koneksi, $query);

                    while ($data = mysqli_fetch_array($tampil)) {
                    ?>
                        <div class="col-4 mb-4">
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
                                        <?php echo substr(htmlspecialchars($data['deskripsi']), 0, 100) . '...'; ?>
                                    </p>

                                    <div class="mb-3">
                                        <span class="badge bg-success-subtle text-success border border-success-subtle"><?php echo $data['tipe']; ?></span>
                                        <span class="badge bg-light text-dark border"><?php echo $data['durasi']; ?></span>
                                        <span class="badge bg-light text-dark border"><?php echo $data['work_mode']; ?></span>
                                    </div>

                                    <div class="d-grid gap-2 mt-auto">
                                        <a href="edit_lowongan.php?id=<?php echo $data['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="delete_lowongan.php?id=<?php echo $data['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus lowongan ini?');">Hapus</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>