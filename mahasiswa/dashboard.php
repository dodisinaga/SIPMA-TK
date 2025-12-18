<?php include 'header.php'; ?>

<h3>Dashboard Mahasiswa</h3>
<div class="alert alert-info">
    Selamat Datang, <b><?php echo $_SESSION['nama']; ?></b>. <br>
    Silakan pilih menu <b>"Daftar Magang"</b> untuk memulai pengajuan.
</div>

<?php
$id_mhs = $_SESSION['id_user'];
$cek_magang = mysqli_query($koneksi, "SELECT * FROM magang WHERE id_mahasiswa='$id_mhs'");
$jumlah = mysqli_num_rows($cek_magang);

if($jumlah == 0) {
    echo '<div class="card bg-warning text-dark"><div class="card-body">Anda belum mengajukan magang.</div></div>';
} else {
    $data_magang = mysqli_fetch_array($cek_magang);
    echo '<div class="card bg-success text-white"><div class="card-body">Status Magang: <b>'.$data_magang['status_magang'].'</b></div></div>';
}
?>

</div> </div>
</body>
</html>