<?php

include 'koneksi.php';

$nama_produk = $_POST['nama_produk'];
$provider    = $_POST['provider'];
$harga       = $_POST['harga'];
$stok        = $_POST['stok'];

mysqli_query($koneksi,"
INSERT INTO tb_produk
(nama_produk,provider,harga,stok)
VALUES
('$nama_produk','$provider','$harga','$stok')
");

header("location:index.php");

?>