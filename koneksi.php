<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "ananda_ponsel"
);

if(!$koneksi){
    die("Koneksi gagal");
}

?>