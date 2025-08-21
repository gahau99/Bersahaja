<?php
session_start();
require_once __DIR__ . '/config/config.php'; // ✅ load base_url()

if (!isset($_SESSION['user'])) {
    header("Location: " . base_url('login.php')); // ✅ pakai base_url
    exit;
}

$u = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Profil - Bersahaja</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
  <div class="bg-white p-8 rounded-2xl shadow w-full max-w-lg">
    <h2 class="text-2xl font-bold mb-6">Profil</h2>
    <div class="space-y-2">
      <div><span class="font-semibold">Nama:</span> <?= htmlspecialchars($u['nama']) ?></div>
      <div><span class="font-semibold">Email:</span> <?= htmlspecialchars($u['email']) ?></div>
      <div><span class="font-semibold">Role:</span> <?= htmlspecialchars($u['role']) ?></div>
    </div>
    <div class="mt-6 flex gap-3">
      <!-- ✅ Link pakai base_url -->
      <a href="<?= base_url('dashboard.php') ?>" class="px-4 py-2 bg-gray-200 rounded">Kembali</a>
      <a href="<?= base_url('logout.php') ?>" class="px-4 py-2 bg-red-600 text-white rounded">Logout</a>
    </div>
  </div>
</body>
</html>
