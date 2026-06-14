<?php

session_start();

if(!isset($_SESSION['username'])){
    header("location:login.php");
    exit;
}

include 'koneksi.php';
$jml_produk = mysqli_num_rows(
    mysqli_query($koneksi,"SELECT * FROM tb_produk")
);

$total_stok = mysqli_fetch_assoc(
    mysqli_query($koneksi,"SELECT SUM(stok) as total FROM tb_produk")
);

$jml_provider = mysqli_num_rows(
    mysqli_query($koneksi,
    "SELECT DISTINCT provider FROM tb_produk")
);
$omzet = mysqli_fetch_assoc(
    mysqli_query($koneksi,
    "SELECT SUM(total) as omzet FROM tb_transaksi")
);
$data_grafik = mysqli_fetch_assoc(
    mysqli_query($koneksi,
    "SELECT SUM(total) as total_penjualan FROM tb_transaksi")
);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ponsel ANANDA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">

        <a class="navbar-brand" href="#">
            <i>Ananda Ponsel</i> 
        </a>

        <div>

            <a href="riwayat.php"
            class="btn btn-light btn-sm">
                Riwayat
            </a>

            <a href="logout.php"
            class="btn btn-danger btn-sm">
                Logout
            </a>

        </div>

    </div>
</nav>

<div class="container container-custom mt-4">
    <div class="alert alert-success">
    Selamat Datang,
    <b><?= $_SESSION['username']; ?></b>
</div>
<h2 class="fw-bold text-dark mb-4">
    📱 Dashboard Ananda Ponsel
</h2>


    <div class="row mb-4">

    <div class="col-md-3 text-center">
      <div class="card bg-primary text-white">
            <div class="card-body">
                <h5><i class="bi bi-box"></i> Total Produk</h5>
                <hr>
                <h2><?= $jml_produk ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 text-center">
        <div class="card bg-success text-white">
            <div class="card-body">
               <h5><i class="bi bi-archive"></i> Total Stok</h5>
                <hr>
                <h2><?= $total_stok['total'] ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 text-center">
        <div class="card bg-info text-white">
            <div class="card-body">
             <h5><i class="bi bi-broadcast"></i> Provider</h5>
                <hr>
                <h2><?= $jml_provider ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 text-center">
   <div class="card bg-danger text-white">
        <div class="card-body">
          <h5><i class="bi bi-cash-stack"></i> Omzet</h5>
            <hr>
            <h2>
                Rp <?= $omzet['omzet'] ?? 0 ?>
            </h2>
        </div>
    </div>
</div>

</div>
</div>

<div class="card mt-4">
    <div class="card-body">

        <h4>Grafik Penjualan</h4>

        <canvas id="grafikPenjualan"></canvas>

    </div>
</div>

<form method="GET" class="mb-3">
    <form method="GET" class="mb-3">
    <div class="row">
        <div class="col-md-4">
            <input type="text"
                   name="cari"
                   class="form-control"
                   placeholder="Cari produk...">
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary">
                Cari
            </button>
        </div>
    </div>
</form>

   <div class="d-flex justify-content-between mb-5">

    <a href="tambah.php" class="btn btn-success btn-xs">
        Tambah Produk +
    </a>
    <a href="riwayat.php" class="btn btn-success btn-xs">
    Riwayat Penjualan
</a>

    

</div>

    <table class="table table-striped table-hover table-bordered text-center">
        <tr>
            <th>No</th>
            <th>Produk</th>
            <th>Provider</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no=1;
       if(isset($_GET['cari'])){

    $cari = $_GET['cari'];

    $data = mysqli_query($koneksi,
    "SELECT * FROM tb_produk
     WHERE nama_produk LIKE '%$cari%'");

}else{

    $data = mysqli_query($koneksi,
    "SELECT * FROM tb_produk");

}

        while($d=mysqli_fetch_array($data)){
        ?>

        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['nama_produk'] ?></td>
            <td><?= $d['provider'] ?></td>
            <td><?= $d['harga'] ?></td>
            <td><?= $d['stok'] ?></td>
            <td>
    <a href="edit.php?id=<?= $d['id_produk'] ?>" class="btn btn-warning btn-xs">
        Edit
    </a>

    <a href="hapus.php?id=<?= $d['id_produk'] ?>"
       class="btn btn-danger btn-xs"
       onclick="return confirm('Yakin hapus data?')">
       Hapus
    </a>
    <a href="transaksi.php?id=<?= $d['id_produk'] ?>" class="btn btn-success btn-xs">
    Jual
</a>
</td>
        </tr>
        <?php } ?>

    </table>

</div>
<footer class="text-center mt-5 mb-3">

    © <?= date('Y'); ?>
    Ananda Ponsel

</footer>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>

const ctx = document.getElementById('grafikPenjualan');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Omzet'],
        datasets: [{
            label: 'Total Penjualan',
            data: [<?= $data_grafik['total_penjualan'] ?? 0 ?>]
        }]
    }
});

</script>
</body>
</html>