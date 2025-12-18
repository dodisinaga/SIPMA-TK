<?php include 'header.php'; ?>

<div class="div card-body" >
    <h3>Dashboard</h3>
    <p>Selamat Datang, <b><?php echo $_SESSION['nama']; ?></b></p>
</div>

<div class="row mt-4 bg-light">
    <div class="col-md-4">
        <div class="card bg-danger shadow mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Mahasiswa</h5>
                <?php
                $mhs = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM users WHERE role='mahasiswa'"));
                echo "<h1>$mhs</h1>";
                ?>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card  bg-warning shadow mb-3">
            <div class="card-body">
                <h5 class="card-title">Perusahaan Mitra</h5>
                <?php
                $pt = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM perusahaan"));
                echo "<h1>$pt</h1>";
                ?>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-black bg-info shadow mb-3">
            <div class="card-body   ">
                <h5 class="card-title ">Perlu Verifikasi</h5>
                <?php
                $pending = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM magang WHERE status_magang='Pending'"));
                echo "<h1>$pending</h1>";
                ?>
            </div>
        </div>
    </div>
</div>

</div>
</div>
</body>

</html>