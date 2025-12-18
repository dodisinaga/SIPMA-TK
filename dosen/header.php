<?php
session_start();
if ($_SESSION['role'] != "dosen") {
    header("location:../index.php");
}
include '../koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <?php include '../includes/header.php'; ?>
    <title>Dosen - Sistem Magang</title>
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
        <h4 class="text-center mb-4"><i class="fas fa-chalkboard-teacher"></i> Dosen</h4>
        <a href="dashboard.php"><i class="fas fa-home me-2"></i> Dashboard</a>
        <a href="bimbingan.php"><i class="fas fa-users me-2"></i> Data Bimbingan</a>
        <hr>
        <a href="../logout.php" class="text-black"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </div>

    <div class="w-100 p-4 bg-light">