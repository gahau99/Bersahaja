<?php
if (!isset($_SESSION)) { session_start(); }
require_once __DIR__ . '../../../config/config.php'; // ✅ load BASE_URL

// cek role
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'guru') {
    header("Location: " . base_url('login.php')); // ✅ pakai base_url
    exit;
}

$nama = $_SESSION['user']['nama'] ?? 'Guru';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Guru - Bersahaja</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
  <nav class="bg-green-600 p-4 text-white flex justify-between">
    <span class="font-bold">Bersahaja</span>
    <div>
      <!-- ✅ Link pakai base_url -->
      <a href="<?= base_url('dashboard.php') ?>" class="mr-4">Dashboard</a>
      <a href="<?= base_url('profil.php') ?>" class="mr-4">Profil</a>
      <a href="<?= base_url('logout.php') ?>" class="font-semibold">Logout</a>
    </div>
  </nav>
  <div class="flex-1 flex items-center justify-center">
    <div class="bg-white p-8 rounded-2xl shadow w-full max-w-2xl text-center">
      <h2 class="text-2xl font-bold mb-4">Selamat datang, <?= htmlspecialchars($nama) ?>!</h2>
      <p class="mb-6">Anda login sebagai <span class="font-semibold">guru</span>.</p>
      <div class="grid grid-cols-2 gap-4">
  <a href="dashboard.php?page=kelas" class="bg-green-600 px-4 py-2 rounded text-white">Kelola Kelas</a>
  <a href="dashboard.php?page=materi" class="bg-green-600 px-4 py-2 rounded text-white">Kelola materi</a>
<a href="dashboard.php?page=tugas" class="bg-green-600 px-4 py-2 rounded text-white">Kelola Tugas</a>
</div>
    </div>
  </div>
</body>
</html>
