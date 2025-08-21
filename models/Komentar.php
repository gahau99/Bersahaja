<?php
class Komentar {
    private $conn;
    private $table = "ba_komentar";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function add($id_kelas, $id_user, $isi) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (id_kelas, id_user, isi) VALUES (?,?,?)");
        $stmt->bind_param("iis", $id_kelas, $id_user, $isi);
        return $stmt->execute();
    }

    public function getByKelas($id_kelas) {
        $stmt = $this->conn->prepare("SELECT k.*, u.nama FROM {$this->table} k JOIN ba_users u ON k.id_user=u.id WHERE id_kelas=? ORDER BY k.created_at DESC");
        $stmt->bind_param("i", $id_kelas);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
