<?php
include __DIR__ . '/../../config/koneksi.php';

if (!isset($_GET['id'])) {
    header('Location: tambah_lowongan.php');
    exit;
}

$id = intval($_GET['id']);

// ambil data
$q = mysqli_query($koneksi, "SELECT * FROM lowongan WHERE id = $id LIMIT 1");
if (!$q || mysqli_num_rows($q) == 0) {
    header('Location: tambah_lowongan.php');
    exit;
}

$data = mysqli_fetch_assoc($q);

// proses update
if (isset($_POST['submit'])) {
    $posisi     = mysqli_real_escape_string($koneksi, $_POST['posisi']);
    $perusahaan = mysqli_real_escape_string($koneksi, $_POST['perusahaan']);
    $lokasi     = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $deskripsi  = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $tipe       = mysqli_real_escape_string($koneksi, $_POST['tipe']);
    $durasi     = mysqli_real_escape_string($koneksi, $_POST['durasi']);
    $mode       = mysqli_real_escape_string($koneksi, $_POST['work_mode']);

    // handle file upload (opsional)
    $folder = __DIR__ . '/../../assets/images/';
    $nama_baru = $data['logo'];

    if (!empty($_FILES['logo']['name'])) {
        $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
        $nama_baru = uniqid() . '.' . $ext;
        if (!is_dir($folder)) mkdir($folder, 0777, true);
        if (move_uploaded_file($_FILES['logo']['tmp_name'], $folder . $nama_baru)) {
            // hapus file lama
            if ($data['logo']) {
                $old = $folder . $data['logo'];
                if (file_exists($old)) @unlink($old);
            }
        } else {
            echo "<script>alert('Gagal mengunggah logo baru.');</script>";
        }
    }

    $update = "UPDATE lowongan SET posisi='$posisi', perusahaan='$perusahaan', lokasi='$lokasi', deskripsi='$deskripsi', tipe='$tipe', durasi='$durasi', work_mode='$mode', logo='$nama_baru' WHERE id=$id";
    if (mysqli_query($koneksi, $update)) {
        echo "<script>alert('Data berhasil diperbarui'); window.location='tambah_lowongan.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal update: " . mysqli_error($koneksi) . "');</script>";
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include __DIR__ . '/../../includes/header.php'; ?>
    <title>Edit Lowongan</title>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">Edit Lowongan</h5>
                    </div>
                    <div class="card-body">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="mb-2">
                                <label class="form-label">Posisi</label>
                                <input type="text" name="posisi" class="form-control" value="<?php echo htmlspecialchars($data['posisi']); ?>" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Perusahaan</label>
                                <input type="text" name="perusahaan" class="form-control" value="<?php echo htmlspecialchars($data['perusahaan']); ?>" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Lokasi</label>
                                <input type="text" name="lokasi" class="form-control" value="<?php echo htmlspecialchars($data['lokasi']); ?>" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control" rows="3" required><?php echo htmlspecialchars($data['deskripsi']); ?></textarea>
                            </div>
                            <div class="row">
                                <div class="col-6 mb-2">
                                    <label class="form-label">Tipe</label>
                                    <select name="tipe" class="form-select">
                                        <option value="Magang" <?php echo $data['tipe']=='Magang' ? 'selected':''; ?>>Magang</option>
                                        <option value="Fulltime" <?php echo $data['tipe']=='Fulltime' ? 'selected':''; ?>>Fulltime</option>
                                    </select>
                                </div>
                                <div class="col-6 mb-2">
                                    <label class="form-label">Durasi</label>
                                    <input type="text" name="durasi" class="form-control" value="<?php echo htmlspecialchars($data['durasi']); ?>" required>
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Mode Kerja</label>
                                <select name="work_mode" class="form-select">
                                    <option value="On Site" <?php echo $data['work_mode']=='On Site' ? 'selected':''; ?>>On Site</option>
                                    <option value="Remote" <?php echo $data['work_mode']=='Remote' ? 'selected':''; ?>>Remote</option>
                                    <option value="Hybrid" <?php echo $data['work_mode']=='Hybrid' ? 'selected':''; ?>>Hybrid</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Logo Perusahaan (kosongkan jika tidak ingin mengganti)</label>
                                <input type="file" name="logo" class="form-control" accept="image/*">
                                <?php if ($data['logo']): ?>
                                    <img src="../../assets/images/<?php echo htmlspecialchars($data['logo']); ?>" alt="logo" class="img-fluid mt-2" style="max-height:80px;">
                                <?php endif; ?>
                            </div>

                            <button type="submit" name="submit" class="btn btn-warning w-100">Update Lowongan</button>
                        </form>
                        <a href="tambah_lowongan.php" class="btn btn-secondary w-100 mt-2">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
