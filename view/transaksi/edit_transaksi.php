<?php
include __DIR__ . '/../../controller/transaksi_controller.php';
$transaksiController = new TransaksiController();
$tambahTransaksi = $transaksiController->updateTransaksi();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">
    <h2>Edit Transaksi</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" required
                value="<?= $tambahBarang['nama_barang'] ?>">
        </div>
        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" required value="<?= $tambahBarang['harga'] ?>">
        </div>
        <button type="submit" name="submit" class="btn btn-primary">💾 Ubah Data</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</body>

</html>