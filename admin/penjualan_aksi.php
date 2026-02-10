<?php
session_start();
include '../koneksi.php';

if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit;
}

$tgl_jual  = $_POST['tgl'];      
$id_barang = $_POST['barang'];   
$jumlah    = $_POST['jumlah'];
$user_id   = $_SESSION['user_id'];

$q = mysqli_query($koneksi, "SELECT harga_jual FROM barang WHERE id_barang='$id_barang'");
$d = mysqli_fetch_assoc($q);
$harga = $d['harga_jual'];

$total_harga = $harga * $jumlah;

mysqli_query($koneksi, "
    INSERT INTO penjualan (id_barang, tgl_jual, total_harga, user_id)
    VALUES ('$id_barang', '$tgl_jual', '$total_harga', '$user_id')
");

mysqli_query($koneksi, "
    UPDATE barang 
    SET stok = stok - $jumlah
    WHERE id_barang='$id_barang'
");

header("location:penjualan.php");
?>
