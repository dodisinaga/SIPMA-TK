<?php
session_start();
// Cek jika bukan admin, tendang keluar
if ($_SESSION['role'] != "admin") {
    header("location:../index.php");
}
include '../koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <?php include '../includes/header.php'; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar { min-height: 100vh; background-color: #3d8b5eff; color: white; }
        .sidebar a { color: #cfd2d6; text-decoration: none; display: block; padding: 10px 20px; }
        .sidebar a:hover { background-color: rgba(255, 255, 255, 0.15); color: white; border-radius: 10px; }
        .active { background-color: #0d6efd; color: white !important; }
    </style>
</head>
<body>

<div class="d-flex">
    <div class="sidebar p-3" style="width: 250px;">
        <h4 class="text-center mb-4 text-white fw-bold">Admin Panel</h4>
        <a href="dashboard.php"><i class="fas fa-home me-2"></i> Dashboard</a>
        <a href="perusahaan.php"><i class="fas fa-building me-2"></i> Data Perusahaan</a>
        <a href="users.php"><i class="fas fa-users me-2"></i> Data User</a>
        <a href="verifikasi.php"><i class="fas fa-check-circle me-2"></i> Verifikasi Magang</a>
        <a href="plotting.php"><i class="fas fa-chalkboard-teacher me-2"></i> Plotting Dosen</a>
        <hr>
        <a href="../logout.php" class="text-black"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </div>

    <div class="w-100 p-4 bg-light">