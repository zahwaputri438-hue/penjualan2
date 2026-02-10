<?php
include '../koneksi.php';

if (isset($_GET['id'])) {
    $id_jual = $_GET['id'];

    $hapus = mysqli_query($koneksi, "
        DELETE FROM penjualan 
        WHERE id_jual = '$id_jual'
    ");

    if ($hapus) {
        echo "<script>
            alert('Data penjualan berhasil dibatalkan!');
            window.location='penjualan.php';
        </script>";
    }
}
?>
