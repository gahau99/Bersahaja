<?php
class Kelas {
    private $conn;
    private $table = "ba_kelas";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $sql = "SELECT * FROM {$this->table}";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id=? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($nama, $deskripsi, $kode, $id_guru) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (nama_kelas, deskripsi, kode_kelas, id_guru) VALUES (?,?,?,?)");
        $stmt->bind_param("sssi", $nama, $deskripsi, $kode, $id_guru);
        return $stmt->execute();
    }
}
