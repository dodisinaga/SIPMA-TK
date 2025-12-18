<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Cek level user
if (!isset($_SESSION['role']) || $_SESSION['role'] != "mahasiswa") {
    header("location:../index.php");
    exit();
}
include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mahasiswa - Sistem Magang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
        <h4 class="text-center mb-4"><i class="fas fa-user-graduate"></i> Panel Mhs</h4>
        <a href="dashboard.php"><i class="fas fa-home me-2"></i> Dashboard</a>
        <a href="rekomendasi.php"><i class="fas fa-briefcase me-2"></i> Daftar Magang</a>
        <a href="status.php"><i class="fas fa-file-alt me-2"></i> Status & Surat</a>
        <a href="logbook.php"><i class="fas fa-book me-2"></i> Logbook Harian</a>
        <a href="laporan.php"><i class="fas fa-folder-open me-2"></i> Laporan Akhir</a>
        <hr>
        <a href="../logout.php" class="text-white"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </div>

    <div class="w-100 p-4 bg-light">