<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Data Penjualan</h4>
        </div>
        <div class="panel-body">

            <a href="penjualan_tambah.php" class="btn btn-sm btn-info pull-right">
                Tambah Penjualan
            </a>
            <br><br>

            <table class="table table-bordered table-striped">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                    <th>Kasir</th>
                    <th>Aksi</th>
                </tr>

                <?php
                $no = 1;
                $data = mysqli_query($koneksi, "
                    SELECT penjualan.*, barang.nama_barang, user.user_nama
                    FROM penjualan
                    JOIN barang ON penjualan.id_barang = barang.id_barang
                    JOIN user ON penjualan.user_id = user.user_id
                    ORDER BY id_jual DESC
                ");

                while ($d = mysqli_fetch_array($data)) {
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $d['tgl_jual']; ?></td>
                    <td><?= $d['nama_barang']; ?></td>
                    <td><?= $d['id_jual']; ?></td>
                    <td><?= "Rp ".number_format($d['total_harga']); ?></td>
                    <td><?= $d['user_nama']; ?></td>

                    <td>
                        <a href="penjualan_invoice.php?id=<?php echo $d['id_jual']; ?>" target="_blank"class="btn btn-sm btn-warning">Invoice</a>
                        <a href="penjualan_hapus.php?id=<?php echo $d['id_jual']; ?>" class="btn btn-sm btn-danger">Hapus</a>
                    </td>

                </tr>
                
                <?php } ?>
            </table>

        </div>
    </div>
</div>
