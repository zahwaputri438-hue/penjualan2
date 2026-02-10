<?php
session_start();
include '../koneksi.php';

if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit;
}

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM barang WHERE id_barang='$id'");

echo "<script>
    alert('Barang berhasil dihapus');
    window.location.href='barang.php';
</script>";
?>
