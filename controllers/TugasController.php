<?php
require_once __DIR__ . '/../models/Tugas.php';

class TugasController {
    private $tugas;

    public function __construct($db) {
        $this->tugas = new Tugas($db);
    }

    public function create($id_kelas, $judul, $deskripsi, $deadline) {
        return $this->tugas->create($id_kelas, $judul, $deskripsi, $deadline);
    }

    public function getByKelas($id_kelas) {
        return $this->tugas->getByKelas($id_kelas);
    }
}
