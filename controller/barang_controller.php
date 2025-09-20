<?php
include __DIR__ . '/../config/routes.php';
include base_project() . "model/barang.php";
class BarangController
{
    private $barang;
    public function __construct()
    {
        $this->barang = new Barang();
    }


    public function getAllBarang()
    {
        $data_barang = $this->barang->getAllBarang();
        return $data_barang;
    }

    public function addBarang()
    {
        if (isset($_POST['submit'])) {
            $nama = $_POST['nama_barang'];
            $harga = $_POST['harga'];
            $this->barang->addBarang($nama, $harga);
            header("Location: index.php?pesan=tambah_sukses");
        }
    }

    public function updateBarang()
    {
        $tampung = $_GET['id_barang'];
        if (isset($_POST['submit'])) {
            $nama = $_POST['nama_barang'];
            $harga = $_POST['harga'];
            $this->barang->ubahBarang($tampung, $nama, $harga);
            header("Location: index.php?pesan=update_sukses");
        } else {
            $barang = $this->barang->editBarang($tampung);
            return $barang;
        }
    }

    public function hapusBarang()
    {
        if (isset($_GET['id_barang'])) {
            $this->barang->hapusBarang($_GET['id_barang']);
            header("Location: index.php");
        }

    }
}