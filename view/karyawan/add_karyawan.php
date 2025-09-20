<?php
include __DIR__ . '/../../controller/karyawan_controller.php';
$karyawanController = new KaryawanController();
$karyawanController->addKaryawan();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Tambah Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">
    <h2>Tambah Karyawan</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Nama Karyawan</label>
            <input type="text" name="nama_karyawan" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Bagian</label>
            <input type="text" name="bagian" class="form-control" required>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">💾 Simpan Data</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</body>

</html>