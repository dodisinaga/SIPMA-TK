<?php
include '../koneksi.php';
$id = $_GET['id'];
$hapus = mysqli_query($koneksi, "DELETE FROM perusahaan WHERE id_perusahaan='$id'");

if ($hapus) {
    echo "<script>alert('Data Terhapus'); window.location='perusahaan.php';</script>";
}
?>