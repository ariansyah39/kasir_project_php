<?php
include_once base_project() . "config/database.php";

class Transaksi
{
    private $database;

    public function __construct()
    {
        $this->database = new Database();
    }

    public function getAllTransaksi()
    {

        $query = "SELECT * FROM transaksi INNER JOIN karyawan on transaksi.id_karyawan = karyawan.id_karyawan";
        $result = $this->database->con->query($query);
        return $result;
    }

    public function updateTransaksi($id, $id_kasir, $nama, $tanggal, $nama_transaksi, $total_harga)
    {
        $stmt = $this->database->con->prepare("UPDATE transaksi SET id_karyawan = ?, nama_karyawan = ?, tanggal_transaksi = ?, nama_transaksi = ?, total_harga = ? WHERE id_transaksi = ?");
        $stmt->bind_param("isdsii", $id_kasir, $nama, $tanggal, $nama_transaksi, $total_harga, $id);
        return $stmt->execute();
    }

    public function getTransaksiById($id)
    {
        $stmt = $this->database->con->prepare("SELECT * FROM transaksi WHERE id_transaksi = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function addTransaksi($id_kasir, $tanggal, $nama_transaksi, $total_harga)
    {
        $add = $this->database->con->prepare("INSERT INTO transaksi (id_karyawan, tanggal_transaksi, nama_transaksi, total_harga) VALUES (?, ?, ?, ?)");
        $add->bind_param("idsi", $id_kasir, $tanggal, $nama_transaksi, $total_harga);
        $add->execute();
    }

    public function deleteTransaksi($id)
    {
        $hapus = $this->database->con->prepare("DELETE FROM transaksi WHERE id_transaksi = ?");
        $hapus->bind_param("i", $id);
        return $hapus->execute();
    }

    public function editTransaksi($id)
    {
        $sql = "SELECT * FROM transaksi WHERE id_transaksi = $id";
        $result = $this->database->con->query($sql);
        return $result->fetch_assoc();
    }

    public function ubahTransaksi($id, $id_kasir, $nama, $tanggal, $nama_transaksi, $total_harga)
    {
        $ubah = $this->database->con->prepare("UPDATE transaksi SET id_karyawan = ?, nama_karyawan = ?, tanggal_transaksi = ?, nama_transaksi = ?, total_harga = ? WHERE id_transaksi = ?");
        $ubah->bind_param("isdsii", $id_kasir, $nama, $tanggal, $nama_transaksi, $total_harga, $id);
        return $ubah->execute();
    }

    public function hapusTransaksi($id)
    {
        $hapus = "DELETE FROM transaksi WHERE id_transaksi = $id";
        $this->database->con->query($hapus);
    }
}

?>