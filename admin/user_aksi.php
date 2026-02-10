<?php
session_start();
include '../koneksi.php';

if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit;
}

if ($_SESSION['user_status'] != 1) {
    echo "<script>
        alert('Akses ditolak! Hanya admin yang boleh menambah user.');
        window.location.href='user.php';
    </script>";
    exit;
}

$username = $_POST['username'];
$password = $_POST['password'];
$nama     = $_POST['nama'];
$status   = $_POST['status'];

$password_md5 = md5($password);

mysqli_query($koneksi, "
    INSERT INTO user (username, password, user_nama, user_status)
    VALUES ('$username', '$password_md5', '$nama', '$status')
");

echo "<script>
    alert('User baru berhasil ditambahkan');
    window.location.href='user.php';
</script>";
?>
