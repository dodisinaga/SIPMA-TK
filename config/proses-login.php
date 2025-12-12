<?php
require 'koneksi.php';

//login
if(isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM user WHERE email='$email' AND password='$password'";
    $result = mysqli_query($koneksi, $query);

    if(mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        session_start();
        $_SESSION['email'] = $row['email'];
        $_SESSION['role'] = $row['role'];

        if($row['role'] === 'admin') {
            header('Location:../layouts/admin/index.php');
            exit();
        } elseif($row['role'] === 'user') {
            header('Location: ../layouts/mahasiswa/index.php');
            exit();
        }
    } else {
        echo "<script>alert('Email atau password salah!'); window.location.href='../layouts/auth/login.php';</script>";
    }
}





?>