<?php
include __DIR__ . '/../../controller/transaksi_controller.php';
$transaksiController = new TransaksiController();
$data_transaksi = $transaksiController->getAllTransaksi();
$transaksi_data = $data_transaksi[1];
$karyawan_data = $data_transaksi[0];
$transaksiController->hapusTransaksi();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        table {
            width: 70%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="../karyawan/index.php">Karyawan</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="../barang/index.php">Barang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../transaksi/index.php">Transaksi</a>
                    </li>
                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>

    <h2>Data Transaksi</h2>
    <a href="../transaksi/add_transaksi.php" class="btn btn-primary">Tambah Data Transaksi</a>
    <table>
        <tr>
            <th>ID Transaksi</th>
            <th>ID Karyawan</th>
            <th>Nama Karyawan</th>
            <th>Tanggal Transaksi</th>
            <th>Nama Transaksi</th>
            <th>Total Harga</th>
            <th>Aksi</th>
        </tr>
        <?php
        foreach ($transaksi_data as $transaksi)
        :
            ?>
            <tr>
                <td><?= $transaksi['id_transaksi']; ?></td>
                <td><?= $transaksi['id_karyawan']; ?></td>
                <td><?= $transaksi['nama_karyawan']; ?></td>
                <td><?= $transaksi['tanggal_transaksi']; ?></td>
                <td><?= $transaksi['nama_transaksi']; ?></td>
                <td><?= $transaksi['total_harga']; ?></td>
                <td>
                    <a href="../transaksi/edit_transaksi.php?id_transaksi=<?= (int) $transaksi['id_transaksi'] ?>"
                        class="btn btn-warning">Edit</a>
                    <a href="../transaksi/index.php?id_transaksi=<?= (int) $transaksi['id_transaksi'] ?>"
                        class="btn btn-danger">Hapus</a>
                </td>
            </tr>
            <?php
        endforeach;
        ?>
    </table>

</body>

</html>