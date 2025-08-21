<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['user']['role'] ?? 'siswa';
$page = $_GET['page'] ?? 'home'; // default halaman "home"

if ($role === 'guru') {
    switch ($page) {
        case 'kelas':
            require __DIR__ . '/views/guru/kelas.php';
            break;

        case 'tugas':
            require __DIR__ . '/views/guru/tugas.php';
            break;

        case 'materi':
            require __DIR__ . '/views/guru/materi.php';
            break;

        default:
            require __DIR__ . '/views/dashboard/guru.php';
            break;
    }
} else {
    switch ($page) {
        case 'kelas':
            require __DIR__ . '/views/siswa/kelas.php';
            break;

        case 'tugas':
            require __DIR__ . '/views/siswa/tugas.php';
            break;

        case 'materi':
            require __DIR__ . '/views/siswa/materi.php';
            break;

        default:
            require __DIR__ . '/views/dashboard/siswa.php';
            break;
    }
}
