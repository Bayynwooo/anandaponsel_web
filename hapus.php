<?php

include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi,
"DELETE FROM tb_produk WHERE id_produk='$id'");

header("location:index.php");

?>