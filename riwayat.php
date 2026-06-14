<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Riwayat Penjualan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-4">

<h3>Riwayat Penjualan</h3>

<a href="index.php" class="btn btn-secondary mb-3">
Kembali
</a>
<a href="cetak.php" class="btn btn-success mb-3">
    Cetak Laporan
</a>

<table class="table table-bordered">

<tr>
    <th>No</th>
    <th>Produk</th>
    <th>Harga</th>
    <th>Jumlah</th>
    <th>Total</th>
    <th>Tanggal</th>
</tr>

<?php

$no=1;

$data = mysqli_query($koneksi,
"SELECT * FROM tb_transaksi ORDER BY id_transaksi DESC");

while($d=mysqli_fetch_array($data)){

?>

<tr>

<td><?= $no++ ?></td>
<td><?= $d['nama_produk'] ?></td>
<td><?= $d['harga'] ?></td>
<td><?= $d['jumlah'] ?></td>
<td><?= $d['total'] ?></td>
<td><?= $d['tanggal'] ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>