<?php
class Tugas {
    private $conn;
    private $table = "ba_tugas";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($id_kelas, $judul, $deskripsi, $deadline) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (id_kelas, judul_tugas, deskripsi, deadline) VALUES (?,?,?,?)");
        $stmt->bind_param("isss", $id_kelas, $judul, $deskripsi, $deadline);
        return $stmt->execute();
    }

    public function getByKelas($id_kelas) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id_kelas=?");
        $stmt->bind_param("i", $id_kelas);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
