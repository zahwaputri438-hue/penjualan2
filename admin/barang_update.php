<?php
session_start();
include '../koneksi.php';

if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit;
}

$id         = $_POST['id'];
$nama       = $_POST['nama'];
$harga_beli = $_POST['harga_beli'];
$harga_jual = $_POST['harga_jual'];
$stok       = $_POST['stok'];

mysqli_query($koneksi, "
    UPDATE barang SET
        nama_barang='$nama',
        harga_beli='$harga_beli',
        harga_jual='$harga_jual',
        stok='$stok'
    WHERE id_barang='$id'
");

echo "<script>
    alert('Data barang berhasil diupdate');
    window.location.href='barang.php';
</script>";
?>
