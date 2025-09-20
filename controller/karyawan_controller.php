<?php
include __DIR__ . '/../config/routes.php';
include base_project() . "model/karyawan.php";
class KaryawanController
{
    private $karyawan;
    public function __construct()
    {
        $this->karyawan = new Karyawan();
    }


    public function getAllKaryawan()
    {
        $data_karyawan = $this->karyawan->getAllKaryawan();
        return $data_karyawan;
    }

    public function addKaryawan()
    {
        if (isset($_POST['submit'])) {
            $nama = $_POST['nama_karyawan'];
            $bagian = $_POST['bagian'];
            $this->karyawan->addKaryawan($nama, $bagian);
            header("Location: index.php?pesan=tambah_sukses");
        }
    }

    public function updateKaryawan()
    {
        $tampung = $_GET['id_karyawan'];
        if (isset($_POST['submit'])) {
            $nama = $_POST['nama_karyawan'];
            $bagian = $_POST['bagian'];
            $this->karyawan->ubahKaryawan($tampung, $nama, $bagian);
            header("Location: index.php?pesan=update_sukses");
        } else {
            $karyawan = $this->karyawan->editKaryawan($tampung);
            return $karyawan;
        }
    }

    public function hapusKaryawan()
    {
        if (isset($_GET['id_karyawan'])) {
            $this->karyawan->hapusKaryawan($_GET['id_karyawan']);
            header("Location: index.php");
        }

    }
}