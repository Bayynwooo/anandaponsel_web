<?php

include 'koneksi.php';

$id_produk = $_POST['id_produk'];
$harga = $_POST['harga'];
$jumlah = $_POST['jumlah'];

$produk = mysqli_fetch_array(
mysqli_query($koneksi,
"SELECT * FROM tb_produk WHERE id_produk='$id_produk'")
);

$total = $harga * $jumlah;

mysqli_query($koneksi,"
INSERT INTO tb_transaksi
(nama_produk,harga,jumlah,total)
VALUES
(
'".$produk['nama_produk']."',
'$harga',
'$jumlah',
'$total'
)
");

mysqli_query($koneksi,"
UPDATE tb_produk
SET stok = stok - $jumlah
WHERE id_produk='$id_produk'
");

header("location:index.php");

?>