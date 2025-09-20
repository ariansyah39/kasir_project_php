<?php
include_once base_project() . "config/database.php";

class Karyawan
{
    private $database;

    public function __construct()
    {
        $this->database = new Database();
    }

    public function getAllKaryawan()
    {

        $query = "SELECT * FROM karyawan";
        $result = $this->database->con->query($query);
        return $result;
    }

    public function updateKaryawan($id, $nama, $bagian)
    {
        $stmt = $this->database->con->prepare("UPDATE karyawan SET nama_karyawan = ?, bagian = ? WHERE id_karyawan = ?");
        $stmt->bind_param("ssi", $nama, $bagian, $id);
        return $stmt->execute();
    }

    public function getKaryawanById($id)
    {
        $stmt = $this->database->con->prepare("SELECT * FROM karyawan WHERE id_karyawan = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function addKaryawan($nama, $bagian)
    {
        $add = $this->database->con->prepare("INSERT INTO karyawan (nama_karyawan, bagian)VALUES (?,?)");
        $add->bind_param("ss", $nama, $bagian);
        $add->execute();
    }

    public function deleteKaryawan($id)
    {
        $hapus = $this->database->con->prepare("DELETE FROM karyawan WHERE id_karyawan = ?");
        $hapus->bind_param("i", $id);
        return $hapus->execute();
    }

    public function editKaryawan($id)
    {
        $sql = "SELECT * FROM karyawan WHERE id_karyawan = $id";
        $result = $this->database->con->query($sql);
        return $result->fetch_assoc();
    }

    public function ubahKaryawan($id, $nama, $bagian)
    {
        $ubah = $this->database->con->prepare("UPDATE karyawan SET nama_karyawan = ?, bagian = ? WHERE id_karyawan = ?");
        $ubah->bind_param("ssi", $nama, $bagian, $id);
        return $ubah->execute();
    }

    public function hapusKaryawan($id)
    {
        $hapus = "DELETE FROM karyawan WHERE id_karyawan = $id";
        $this->database->con->query($hapus);
    }
}

?>