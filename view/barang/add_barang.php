<?php
include __DIR__ . '/../../controller/barang_controller.php';
$barangController = new BarangController();
$barangController->addBarang();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Tambah Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">
    <h2>Tambah Barang</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" required>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">💾 Simpan Data</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</body>

</html>