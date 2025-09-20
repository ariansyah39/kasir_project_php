<?php
include __DIR__ . '/../../controller/karyawan_controller.php';
$karyawanController = new KaryawanController();
$data_karyawan = $karyawanController->getAllKaryawan();
$karyawanController->hapusKaryawan();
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

    <h2>Data Karyawan</h2>
    <a href="../karyawan/add_karyawan.php" class="btn btn-primary">Tambah Data</a>
    <table>
        <tr>
            <th>ID Karyawan</th>
            <th>Nama Karyawan</th>
            <th>Bagian</th>
            <th>Aksi</th>
        </tr>
        <?php
        foreach ($data_karyawan as $karyawan)
        :
            ?>
            <tr>
                <td><?= $karyawan['id_karyawan']; ?></td>
                <td><?= $karyawan['nama_karyawan']; ?></td>
                <td><?= $karyawan['bagian']; ?></td>
                <td>
                    <a href="../karyawan/edit_karyawan_1.php?id_karyawan=<?= (int) $karyawan['id_karyawan'] ?>"
                        class="btn btn-warning">Edit</a>
                    <a href="../karyawan/index.php?id_karyawan=<?= (int) $karyawan['id_karyawan'] ?>"
                        class="btn btn-danger">Hapus</a>
                </td>
            </tr>
            <?php
        endforeach;
        ?>
    </table>

</body>

</html>