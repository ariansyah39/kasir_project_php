<?php
include __DIR__ . '/../config/routes.php';
include_once base_project() . "model/transaksi.php";
include_once base_project() . "model/karyawan.php";
include_once base_project() . "model/barang.php";
class TransaksiController
{
    private $transaksi;
    private $karyawan;
    private $barang;
    public function __construct()
    {
        $this->transaksi = new Transaksi();
        $this->karyawan = new Karyawan();
        $this->barang = new Barang();
    }


    public function getAllTransaksi()
    {
        $data_kasir = $this->karyawan->getAllKaryawan();
        $data_transaksi = $this->transaksi->getAllTransaksi();
        return [$data_kasir, $data_transaksi];
    }

    public function addTransaksi()
    {
        $simpan = $this->karyawan->getAllKaryawan();
        $ambil = $this->barang->getAllBarang();
        if (isset($_POST['submit'])) {
            $id_kasir = $_POST['id_karyawan'];
            $tanggal = $_POST['tanggal_transaksi'];
            $nama_transaksi = $_POST['nama_transaksi'];
            $total_harga = $_POST['total_harga'];
            $this->transaksi->addTransaksi($id_kasir, $tanggal, $nama_transaksi, $total_harga);
            header("Location: index.php?pesan=tambah_sukses");
        } else {
            return [$simpan, $ambil];
        }
    }

    public function updateTransaksi()
    {
        $tampung = $_GET['id_transaksi'];
        if (isset($_POST['submit'])) {
            $id_kasir = $_POST['id_kasir'];
            $nama = $_POST['nama_karyawan'];
            $tanggal = $_POST['tanggal_transaksi'];
            $nama_transaksi = $_POST['nama_transaksi'];
            $total_harga = $_POST['total_harga'];
            $this->transaksi->updateTransaksi($tampung, $id_kasir, $nama, $tanggal, $nama_transaksi, $total_harga);
            header("Location: index.php?pesan=update_sukses");
        } else {
            $transaksi = $this->transaksi->editTransaksi($tampung);
            return $transaksi;
        }
    }

    public function hapusTransaksi()
    {
        if (isset($_GET['id_transaksi'])) {
            $this->transaksi->hapusTransaksi($_GET['id_transaksi']);
            header("Location: index.php");
        }

    }
}