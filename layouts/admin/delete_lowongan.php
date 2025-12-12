<?php
include __DIR__ . '/../../config/koneksi.php';

if (!isset($_GET['id'])) {
    header('Location: tambah_lowongan.php');
    exit;
}

$id = intval($_GET['id']);

// ambil nama file logo terlebih dulu
$q = mysqli_query($koneksi, "SELECT logo FROM lowongan WHERE id = $id LIMIT 1");
if ($q && mysqli_num_rows($q) > 0) {
    $row = mysqli_fetch_assoc($q);
    $logo = $row['logo'];

    // hapus record
    mysqli_query($koneksi, "DELETE FROM lowongan WHERE id = $id");

    // hapus file logo jika ada
    $file = __DIR__ . '/../../assets/images/' . $logo;
    if ($logo && file_exists($file)) {
        @unlink($file);
    }
}

header('Location: tambah_lowongan.php');
exit;

?>
