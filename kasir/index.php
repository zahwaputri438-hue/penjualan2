<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">

    <div class="alert alert-info text-center">
        <h4><b>Selamat Datang!</b> Sistem Informasi Kasir ZA</h4>
    </div>

    <div class="row">

        <div class="col-md-4">
            <div class="panel panel-warning">
                <div class="panel-heading">
                    <h1>
                        <i class="glyphicon glyphicon-tags"></i>
                        <span class="pull-right">
                            <?php
                            $barang = mysqli_query($koneksi,"SELECT * FROM barang");
                            echo mysqli_num_rows($barang);
                            ?>
                        </span>
                    </h1>
                    Jumlah Barang
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="panel panel-success">
                <div class="panel-heading">
                    <h1>
                        <i class="glyphicon glyphicon-shopping-cart"></i>
                        <span class="pull-right">
                            <?php
                            $jual = mysqli_query($koneksi,"SELECT * FROM penjualan");
                            echo mysqli_num_rows($jual);
                            ?>
                        </span>
                    </h1>
                    Total Transaksi
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="panel panel-danger">
                <div class="panel-heading">
                    <h1>
                        Rp.
                        <?php
                        $total = mysqli_query($koneksi,"SELECT SUM(total_harga) AS total FROM penjualan");
                        $t = mysqli_fetch_assoc($total);
                        echo number_format($t['total']);
                        ?>
                    </h1>
                    Total Pendapatan
                </div>
            </div>
        </div>

    </div>
  
    <div class="row">
        <div class="col-md-12">

            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4>Riwayat Transaksi Terakhir</h4>
                </div>

                <div class="panel-body">
                    <table class="table table-bordered table-striped">
                        <tr class="text-center">
                            <th width="5%">No</th>
                            <th width="15%">ID Jual</th>
                            <th width="30%">Tanggal</th>
                            <th width="30%">Total</th>
                        </tr>

                        <?php
                        $data = mysqli_query($koneksi,"
                            SELECT * FROM penjualan
                            ORDER BY id_jual DESC
                            LIMIT 10
                        ");
                        $no = 1;
                        while($d = mysqli_fetch_array($data)){
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="text-center"><?= $d['id_jual'] ?></td>
                            <td class="text-center"><?= $d['tgl_jual'] ?></td>
                            <td class="text-right">
                                Rp.<?= number_format($d['total_harga']) ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <div class="row">
        <div class="col-md-12 text-center" style="margin-top:25px;">
            <a href="penjualan_tambah.php" class="btn btn-primary btn-lg">
                <i class="glyphicon glyphicon-plus"></i>
                Transaksi Penjualan
            </a>
        </div>
    </div>

</div>
