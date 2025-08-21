<?php
// controllers/AuthController.php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $conn;
    private $userModel;

    public function __construct($db) {
        $this->conn = $db;
        $this->userModel = new User($db);
    }

    public function register($nama, $email, $password, $role = 'siswa') {
        $nama = trim($nama);
        $email = trim($email);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Format email tidak valid.");
        }
        if (strlen($password) < 6) {
            throw new Exception("Password minimal 6 karakter.");
        }
        if (!in_array($role, ['guru','siswa'], true)) {
            $role = 'siswa';
        }
        if ($this->userModel->findByEmail($email)) {
            throw new Exception("Email sudah terdaftar.");
        }
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $ok = $this->userModel->create($nama, $email, $hashed, $role);
        if (!$ok) {
            throw new Exception("Registrasi gagal. Coba lagi.");
        }
        return true;
    }

    public function login($email, $password) {
        $email = trim($email);
        $user = $this->userModel->findByEmail($email);
        if (!$user) {
            throw new Exception("Email tidak ditemukan.");
        }
        if (!password_verify($password, $user['password'])) {
            throw new Exception("Password salah.");
        }
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $_SESSION['user'] = [
            'id'    => $user['id'],
            'nama'  => $user['nama'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ];
        header("Location: /Bersahaja/dashboard.php");
        exit;
    }

    public function logout() {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        session_unset();
        session_destroy();
        header("Location: /Bersahaja/login.php");
        exit;
    }
}
