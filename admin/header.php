<html>
<head>
    <title>Sistem Informasi Penjualan</title>
    <link rel="stylesheet" type="text/css" href="../asset/css/bootstrap.css">
    <script type="text/javascript" src="../asset/js/jquery.js"></script>
    <script type="text/javascript" src="../asset/js/bootstrap.js"></script>
</head>
<body style="background: #f0f0f0">
<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
}
?>

<nav class="navbar navbar-inverse" style="border-radius: 0px;">
    <div class="container-fluid">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#menu" aria-expanded="false">
                <span class="sr-only"></span>
            </button>
            <a class="navbar-brand" href="index.php">Penjualan</a>
        </div>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="nav navbar-nav">
                <li class="active">
                    <a href="index.php">
                        <i class="glyphicon glyphicon-home"></i> Dashboard
                    </a>
                </li>

                <li>
                    <a href="user.php">
                        <i class="glyphicon glyphicon-user"></i> User
                    </a>
                </li>

                <li>
                    <a href="barang.php">
                        <i class="glyphicon glyphicon-tags"></i> Barang
                    </a>
                </li>

                <li>
                    <a href="penjualan.php">
                        <i class="glyphicon glyphicon-shopping-cart"></i> Penjualan
                    </a>
                </li>

                <li><a href="laporan.php"><i class="glyphicon glyphicon-list-alt">
                        </i> Laporan</a>
                </li>

                <li>
                    <a href="logout.php">
                        <i class="glyphicon glyphicon-log-out"></i> Logout
                    </a>
                </li>
            </ul>

            <ul class="nav navbar-nav navbar-right">
                <li>
                    <p class="navbar-text">
                        Halo, <b><?= $_SESSION['username']; ?></b>
                    </p>
                </li>
            </ul>
        </div>
    </div>
</nav>
</body>
</html>
