<?php
$hostname = "localhost";
$username = "root";
$password = "";
$dbname   = "db_sipma-tk";

$koneksi = mysqli_connect($hostname, $username, $password, $dbname);
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
} else {
    // echo "Koneksi database berhasil";
}   
