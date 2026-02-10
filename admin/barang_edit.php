<?php
include 'header.php';
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id'");
$d = mysqli_fetch_array($data);
?>

<div class="container">
    <br><br>
    <div class="col-md-5 col-md-offset-3">
        <div class="panel">
            <div class="panel-heading">
                <h4>Edit Data Barang</h4>
            </div>
            <div class="panel-body">
                <form method="POST" action="barang_update.php">

                    <input type="hidden" name="id" value="<?= $d['id_barang']; ?>">

                    <div class="form-group">
                        <label>Nama Barang</label>
                        <input type="text" name="nama" class="form-control"
                               value="<?= $d['nama_barang']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Harga Beli</label>
                        <input type="number" name="harga_beli" class="form-control"
                               value="<?= $d['harga_beli']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Harga Jual</label>
                        <input type="number" name="harga_jual" class="form-control"
                               value="<?= $d['harga_jual']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" name="stok" class="form-control"
                               value="<?= $d['stok']; ?>" required>
                    </div>

                    <br>
                    <input type="submit" class="btn btn-primary" value="Update">
                    <a href="barang.php" class="btn btn-default">Kembali</a>

                </form>
            </div>
        </div>
    </div>
</div>
