<?php
session_start();
include '../koneksi.php';

if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit;
}

if ($_SESSION['user_status'] != 1) {
    echo "<script>
        alert('Akses ditolak! Hanya admin yang boleh menghapus user.');
        window.location.href='user.php';
    </script>";
    exit;
}

if (!isset($_GET['id'])) {
    header("location:user.php");
    exit;
}

$id = intval($_GET['id']);

mysqli_query($koneksi, "DELETE FROM user WHERE user_id='$id'");

echo "<script>
    alert('Data user berhasil dihapus.');
    window.location.href='user.php';
</script>";
?>
