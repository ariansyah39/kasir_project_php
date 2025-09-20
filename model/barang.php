<?php
include_once base_project() . "config/database.php";

class Barang
{
    private $database;

    public function __construct()
    {
        $this->database = new Database();
    }

    public function getAllBarang()
    {

        $query = "SELECT * FROM barang";
        $result = $this->database->con->query($query);
        return $result;
    }

    public function updateKaryawan($id, $nama, $harga)
    {
        $stmt = $this->database->con->prepare("UPDATE barang SET nama_barang = ?, harga = ? WHERE id_barang = ?");
        $stmt->bind_param("sii", $nama, $harga, $id);
        return $stmt->execute();
    }

    public function getBarangById($id)
    {
        $stmt = $this->database->con->prepare("SELECT * FROM barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function addBarang($nama, $harga)
    {
        $add = $this->database->con->prepare("INSERT INTO barang (nama_barang, harga)VALUES (?,?)");
        $add->bind_param("si", $nama, $harga);
        $add->execute();
    }

    public function deleteBarang($id)
    {
        $hapus = $this->database->con->prepare("DELETE FROM barang WHERE id_barang = ?");
        $hapus->bind_param("i", $id);
        return $hapus->execute();
    }

    public function editBarang($id)
    {
        $sql = "SELECT * FROM barang WHERE id_barang = $id";
        $result = $this->database->con->query($sql);
        return $result->fetch_assoc();
    }

    public function ubahBarang($id, $nama, $harga)
    {
        $ubah = $this->database->con->prepare("UPDATE barang SET nama_barang = ?, harga = ? WHERE id_barang = ?");
        $ubah->bind_param("sii", $nama, $harga, $id);
        return $ubah->execute();
    }

    public function hapusBarang($id)
    {
        $hapus = "DELETE FROM barang WHERE id_barang = $id";
        $this->database->con->query($hapus);
    }
}

?>