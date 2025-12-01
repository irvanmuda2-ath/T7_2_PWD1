<?php
class Hewan {
    private $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "petshop");
        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }

    public function tambahData($gambar, $nama, $umur, $makanan, $harga_hewan, $harga_obat, $harga_salon) {
        $sql = "INSERT INTO hewan (gambar, nama_hewan, umur, makanan, harga_hewan, harga_obat, harga_salon)
                VALUES ('$gambar', '$nama', $umur, '$makanan', $harga_hewan, $harga_obat, $harga_salon)";
        return $this->conn->query($sql);
    }

    public function tampilData() {
        return $this->conn->query("SELECT * FROM hewan");
    }
}
?>