<?php
session_start();
include '../koneksi.php';

if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit;
}

if ($_SESSION['user_status'] != 1) {
    echo "<script>
        alert('Akses ditolak! Hanya admin yang boleh mengedit user.');
        window.location.href='user.php';
    </script>";
    exit;
}

$id       = $_POST['id'];
$username = $_POST['username'];
$nama     = $_POST['nama'];
$status   = $_POST['status'];
$password = $_POST['password'];

if ($password == "") {

    mysqli_query($koneksi, "
        UPDATE user SET
            username='$username',
            user_nama='$nama',
            user_status='$status'
        WHERE user_id='$id'
    ");

} else {

    $pass = md5($password);
    mysqli_query($koneksi, "
        UPDATE user SET
            username='$username',
            password='$pass',
            user_nama='$nama',
            user_status='$status'
        WHERE user_id='$id'
    ");
}

echo "<script>
    alert('Data user berhasil diperbarui!');
    window.location.href='user.php';
</script>";
?>
