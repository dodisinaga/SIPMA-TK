<?php include 'header.php'; ?>

<h3>Dashboard Dosen Pembimbing</h3>
<p>Selamat Datang, <b><?php echo $_SESSION['nama']; ?></b>.</p>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card bg-primary text-white shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Mahasiswa Bimbingan Aktif</h5>
                <?php
                $id_dosen = $_SESSION['id_user'];
                // Hitung mahasiswa yang di-assign ke dosen ini dan statusnya Aktif
                $query = mysqli_query($koneksi, "SELECT * FROM magang WHERE id_dosen='$id_dosen' AND status_magang='Aktif'");
                $jml = mysqli_num_rows($query);
                ?>
                <h1 class="display-4 fw-bold"><?php echo $jml; ?></h1>
                <p>Mahasiswa sedang melaksanakan Magang</p>
                <a href="bimbingan.php" class="btn btn-light btn-sm text-success">Lihat Detail <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

</div> </div>
</body>
</html>