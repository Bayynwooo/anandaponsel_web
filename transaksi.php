<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi,
"SELECT * FROM tb_produk WHERE id_produk='$id'");

$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>Transaksi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<h3>Transaksi Penjualan</h3>

<form action="proses_transaksi.php" method="POST">

<input type="hidden" name="id_produk"
value="<?= $d['id_produk']; ?>">

<input type="hidden" name="harga"
value="<?= $d['harga']; ?>">

<div class="mb-3">
<label>Produk</label>
<input type="text"
class="form-control"
value="<?= $d['nama_produk']; ?>"
readonly>
</div>

<div class="mb-3">
<label>Jumlah Beli</label>
<input type="number"
name="jumlah"
class="form-control"
required>
</div>

<button class="btn btn-primary">
Simpan
</button>

</form>

</div>

</body>
</html>