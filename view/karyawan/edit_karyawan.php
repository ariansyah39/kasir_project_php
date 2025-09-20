<?php
include "../../config/routes.php";
include base_project() . 'model/karyawan.php';

$karyawan = new Karyawan();

// Ambil ID dari GET dulu; kalau tidak ada, coba dari POST (hidden input)
$id = filter_input(INPUT_GET, 'id_karyawan', FILTER_VALIDATE_INT);
if (!$id) {
    $id = filter_input(INPUT_POST, 'id_karyawan', FILTER_VALIDATE_INT);
}

if (!$id) {
    die("❌ ID karyawan tidak ditemukan di URL.");
}

// Ambil data
$data = $karyawan->getKaryawanById($id);
if (!$data) {
    die("❌ Data karyawan dengan ID $id tidak ditemukan di database.");
}

// Submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_karyawan']);
    $bagian = trim($_POST['bagian']);

    if ($karyawan->updateKaryawan($id, $nama, $bagian)) {
        header("Location: index.php?pesan=update_sukses");
        exit();
    } else {
        echo "<div class='alert alert-danger'>Gagal mengupdate data.</div>";
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Edit Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">
    <h2>Edit Karyawan</h2>
    <form method="POST">
        <!-- penting: bawa ID saat POST -->
        <input type="hidden" name="id_karyawan" value="<?= (int) $id ?>">

        <div class="mb-3">
            <label>Nama Karyawan</label>
            <input type="text" name="nama_karyawan" class="form-control"
                value="<?= htmlspecialchars($data['nama_karyawan']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Bagian</label>
            <input type="text" name="bagian" class="form-control" value="<?= htmlspecialchars($data['bagian']) ?>"
                required>
        </div>

        <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</body>

</html>