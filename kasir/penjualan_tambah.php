<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">
    <br><br>
    <div class="col-md-6 col-md-offset-3">
        <div class="panel">
            <div class="panel-heading">
                <h4>Tambah Data Penjualan</h4>
            </div>
            <div class="panel-body">

                <form method="POST" action="penjualan_aksi.php">

                    <div class="form-group">
                        <label>Tanggal Penjualan</label>
                        <input type="date" name="tgl" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Barang</label>
                        <select name="barang" class="form-control select2" required>
                            <option value="">-- Pilih Barang --</option>
                            <?php
                            $barang = mysqli_query($koneksi,"SELECT * FROM barang");
                            while($b = mysqli_fetch_array($barang)){
                            ?>
                                <option value="<?= $b['id_barang']; ?>">
                                <?= $b['nama_barang']; ?>
                                </option>
                            <?php } ?>
                            </select>

                            <script>
                            $('.select2').select2();
                        </script>  
                    </div>

                    <div class="form-group">
                        <label>Jumlah Beli</label>
                        <input type="number" name="jumlah" class="form-control" min="1" required>
                    </div>

                    <br>
                    <input type="submit" class="btn btn-primary" value="Simpan">
                    <a href="penjualan.php" class="btn btn-default">Kembali</a>

                </form>

            </div>
        </div>
    </div>
</div>
