<?php
include '../koneksi.php';

$id = $_GET['id'];

// Cegah Admin menghapus dirinya sendiri yang sedang login
session_start();
if ($id == $_SESSION['id_user']) {
    echo "<script>alert('Anda tidak bisa menghapus akun sendiri!'); window.location='users.php';</script>";
    exit();
}

$hapus = mysqli_query($koneksi, "DELETE FROM users WHERE id_user='$id'");

if ($hapus) {
    echo "<script>alert('User Berhasil Dihapus'); window.location='users.php';</script>";
} else {
    echo "Gagal menghapus user.";
}
