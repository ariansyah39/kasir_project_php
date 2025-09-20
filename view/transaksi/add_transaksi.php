<?php
include __DIR__ . '/../../controller/transaksi_controller.php';
$transaksiController = new TransaksiController();
$simpanTransaksi = $transaksiController->addTransaksi();
$simpan = $simpanTransaksi[0];
$ambil = $simpanTransaksi[1];

?>

<!DOCTYPE html>
<html>

<head>
    <title>Tambah Transaksi</title>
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
            padding: 20px;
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

<body class="container mt-4">
    <h2>Tambah Transaksi</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Nama Karyawan</label>
            <select class="form-select form-select-lg mb-3" aria-label="Large select example" name="id_karyawan">
                <option selected>Pilih Data Karyawan</option>
                <?php foreach ($simpan as $karyawan): ?>
                    <option value="<?= $karyawan['id_karyawan'] ?>"><?= $karyawan['nama_karyawan'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="tanggal_transaksi">Tanggal Transaksi</label>
            <input type="date" name="tanggal_transaksi" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="nama_transaksi">Nama Transaksi</label>
            <input type="text" name="nama_transaksi" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Pilih Barang</label>
            <br>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#barangModal"
                onclick="tambahBarang()">+ Tambah
                Barang</button>

            <table id="barangTable">
                <th>No.</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Aksi</th>
                <tbody id="barangBody">
                    <tr class="item-barang">
                        <td class="nomor_barang">1</td>
                        <td><select class="form-select form-select-lg mb-3" aria-label="Large select example"
                                name="id_barang[]" onchange="updateBaris(this)">
                                <option selected>Pilih Data Barang</option>
                                <?php foreach ($ambil as $barang): ?>
                                    <option value="<?= $barang['id_barang'] ?>" data-price="<?= $barang['harga'] ?>">
                                        <?= $barang['nama_barang'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select></td>
                        <td class="harga_barang">
                            <input type="number" name="harga_barang[]" class="form-control" readonly>
                        </td>
                        <td class="jumlah_barang">
                            <div class="mb-3">
                                <input type="number" name="jumlah[]" class="form-control" min="1" value="1"
                                    onchange="updateTotal(this)" required>
                            </div>
                        </td>
                        <td class="subtotal_barang"><input type="number" name="subtotal[]" class="form-control"
                                readonly></td>
                        <td><button type="button" class="btn btn-danger btn-sm"
                                onclick="hapusBaris(this)">Hapus</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="mb-3">
            <label for="total_harga">Total Harga</label>
            <input type="number" name="total_harga" id="total_harga" class="form-control" readonly>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">💾 Simpan Data</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
    <script>
        //Tambah Baris Baru
        function tambahBarang() {
            let tbody = document.getElementById('barangBody');
            let newRow = document.querySelector('.item-barang').cloneNode(true);

            //Reset Nilai Di Baris
            newRow.querySelector("select").selectedIndex = 0;
            newRow.querySelector("input[name='harga_barang[]']").value = 0;
            newRow.querySelector("input[name='jumlah[]']").value = 1;
            newRow.querySelector("input[name='subtotal[]']").value = 0;

            tbody.appendChild(newRow);
            updateNomor();

        }

        //Hapus Baris
        function hapusBaris(btn) {
            let tbody = document.getElementById('barangBody');
            if (tbody.rows.length > 1) {
                btn.closest("tr").remove();
                updateNomor();
                updateTotal();
            }
        }

        //Update nomor urut
        function updateNomor() {
            let rows = document.querySelectorAll("#barangBody .item-barang");
            rows.forEach((row, index) => {
                row.querySelector(".nomor_barang").textContent = index + 1;
            });
        }

        function updateBaris(el) {
            let row = el.closest("tr");
            let select = row.querySelector("select");
            let option = select.options[select.selectedIndex];
            let price = parseInt(option?.getAttribute("data-price")) || 0;
            let qty = parseInt(row.querySelector("input[name='jumlah[]']").value) || 0;

            row.querySelector("input[name='harga_barang[]']").value = price;
            row.querySelector("input[name='subtotal[]']").value = (price * qty);

            updateTotal();
        }

        function updateTotal() {
            let total = 0;
            document.querySelectorAll("#barangBody .item-barang").forEach(row => {
                let subtotalText = row.querySelector("input[name='subtotal[]']").value;
                console.log(subtotalText);
                let subtotal = parseInt(subtotalText) || 0;
                total += subtotal;
            });
            document.getElementById("total_harga").value = total;
        }
    </script>
</body>

</html>