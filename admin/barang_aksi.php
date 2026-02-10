<?php
session_start();
include '../koneksi.php';

if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit;
}

$nama       = $_POST['nama'];
$harga_beli = $_POST['harga_beli'];
$harga_jual = $_POST['harga_jual'];
$stok       = $_POST['stok'];

mysqli_query($koneksi, "
    INSERT INTO barang (nama_barang, harga_beli, harga_jual, stok)
    VALUES ('$nama', '$harga_beli', '$harga_jual', '$stok')
");

echo "<script>
    alert('Barang berhasil ditambahkan');
    window.location.href='barang.php';
</script>";
?>
