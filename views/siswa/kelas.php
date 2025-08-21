<?php
if (!isset($_SESSION)) { session_start(); }
require_once __DIR__ . '../../../config/config.php';
$conn = require __DIR__ . '../../../config/database.php';

// cek login siswa
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'siswa') {
    header("Location: " . base_url('login.php'));
    exit;
}

$id_siswa = $_SESSION['user']['id'];
$message = "";

// ===== JOIN KELAS =====
if (isset($_POST['join'])) {
    $kode = trim($_POST['kode_kelas']);

    // cek apakah kode kelas ada
    $stmt = $conn->prepare("SELECT * FROM ba_kelas WHERE kode_kelas=?");
    $stmt->bind_param("s", $kode);
    $stmt->execute();
    $result = $stmt->get_result();
    $kelas = $result->fetch_assoc();

    if ($kelas) {
        $id_kelas = $kelas['id'];

        // cek apakah sudah join
        $cek = $conn->prepare("SELECT * FROM ba_kelas_siswa WHERE id_kelas=? AND id_siswa=?");
        $cek->bind_param("ii", $id_kelas, $id_siswa);
        $cek->execute();
        $joined = $cek->get_result()->fetch_assoc();

        if ($joined) {
            $message = "Kamu sudah bergabung di kelas ini.";
        } else {
            $insert = $conn->prepare("INSERT INTO ba_kelas_siswa (id_kelas, id_siswa) VALUES (?, ?)");
            $insert->bind_param("ii", $id_kelas, $id_siswa);
            $insert->execute();
            $message = "Berhasil bergabung ke kelas <b>{$kelas['nama_kelas']}</b>!";
        }
    } else {
        $message = "Kode kelas tidak ditemukan!";
    }
}

// ===== DAFTAR KELAS SISWA =====
$sql = "SELECT k.nama_kelas, k.deskripsi, k.kode_kelas, u.nama AS guru, ks.joined_at
        FROM ba_kelas_siswa ks
        JOIN ba_kelas k ON ks.id_kelas = k.id
        LEFT JOIN ba_users u ON k.id_guru = u.id
        WHERE ks.id_siswa=? ORDER BY ks.joined_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_siswa);
$stmt->execute();
$kelas_siswa = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelas Saya - Bersahaja</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
  <nav class="bg-green-600 p-4 text-white flex justify-between">
    <span class="font-bold">Bersahaja</span>
    <div>
      <a href="<?= base_url('dashboard.php') ?>" class="mr-4">Dashboard</a>
      <a href="<?= base_url('profil.php') ?>" class="mr-4">Profil</a>
      <a href="<?= base_url('logout.php') ?>" class="font-semibold">Logout</a>
    </div>
  </nav>

  <div class="flex-1 p-6">
    <div class="bg-white p-6 rounded-2xl shadow w-full max-w-4xl mx-auto">
      <h2 class="text-2xl font-bold mb-6">Kelas Saya</h2>

      <?php if ($message): ?>
        <div class="mb-4 p-3 bg-blue-100 text-blue-700 rounded"><?= $message ?></div>
      <?php endif; ?>

      <!-- Form Gabung Kelas -->
      <form method="post" class="mb-6 flex space-x-2">
        <input type="text" name="kode_kelas" placeholder="Masukkan kode kelas" class="border p-2 flex-1 rounded" required>
        <button type="submit" name="join" class="bg-green-600 text-white px-4 py-2 rounded">Gabung</button>
      </form>

      <!-- Daftar Kelas -->
      <table class="w-full border-collapse">
        <thead>
          <tr class="bg-gray-200">
            <th class="border px-4 py-2 text-left">Nama Kelas</th>
            <th class="border px-4 py-2 text-left">Deskripsi</th>
            <th class="border px-4 py-2">Kode</th>
            <th class="border px-4 py-2">Guru</th>
            <th class="border px-4 py-2">Bergabung</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($kelas_siswa): ?>
            <?php foreach ($kelas_siswa as $row): ?>
              <tr>
                <td class="border px-4 py-2"><?= htmlspecialchars($row['nama_kelas']) ?></td>
                <td class="border px-4 py-2"><?= htmlspecialchars($row['deskripsi']) ?></td>
                <td class="border px-4 py-2 font-mono"><?= htmlspecialchars($row['kode_kelas']) ?></td>
                <td class="border px-4 py-2"><?= htmlspecialchars($row['guru'] ?? '-') ?></td>
                <td class="border px-4 py-2"><?= htmlspecialchars($row['joined_at']) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="5" class="border px-4 py-2 text-center text-gray-500">Belum bergabung kelas.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
