<?php
require_once __DIR__ . '/../models/Kelas.php';

class KelasController {
    private $kelas;

    public function __construct($db) {
        $this->kelas = new Kelas($db);
    }

    public function index() {
        return $this->kelas->getAll();
    }

    public function detail($id) {
        return $this->kelas->getById($id);
    }

    public function create($nama, $deskripsi, $kode, $id_guru) {
        return $this->kelas->create($nama, $deskripsi, $kode, $id_guru);
    }
}
