<?php
if (!isset($_SESSION)) { session_start(); }
require_once __DIR__ . '../../../config/config.php';
$conn = require __DIR__ . '../../../config/database.php';

// cek login
if (!isset($_SESSION['user'])) {
    header("Location: " . base_url('login.php'));
    exit;
}

$message = "";

// ===== CREATE =====
if (isset($_POST['add'])) {
    $nama = $_POST['nama_kelas'];
    $deskripsi = $_POST['deskripsi'];
    $kode = strtoupper(substr(md5(time()), 0, 6)); // kode random
    $id_guru = $_SESSION['user']['id'];

    $stmt = $conn->prepare("INSERT INTO ba_kelas (nama_kelas, deskripsi, kode_kelas, id_guru, created_at) 
                            VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("sssi", $nama, $deskripsi, $kode, $id_guru);
    $stmt->execute();
    $message = "Kelas berhasil ditambahkan!";
}

// ===== UPDATE =====
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama_kelas'];
    $deskripsi = $_POST['deskripsi'];

    $stmt = $conn->prepare("UPDATE ba_kelas SET nama_kelas=?, deskripsi=? WHERE id=?");
    $stmt->bind_param("ssi", $nama, $deskripsi, $id);
    $stmt->execute();
    $message = "Kelas berhasil diupdate!";
}

// ===== DELETE =====
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM ba_kelas WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $message = "Kelas berhasil dihapus!";
}

// ===== READ =====
$result = $conn->query("SELECT k.*, u.nama AS nama_guru 
                        FROM ba_kelas k 
                        LEFT JOIN ba_users u ON k.id_guru = u.id 
                        ORDER BY k.created_at DESC");
$kelas = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Kelas - Bersahaja</title>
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
      <h2 class="text-2xl font-bold mb-6">Kelola Kelas</h2>

      <?php if ($message): ?>
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded"><?= $message ?></div>
      <?php endif; ?>

      <!-- Form Tambah -->
      <form method="post" class="mb-6 space-y-3">
        <input type="text" name="nama_kelas" placeholder="Nama kelas" class="border p-2 w-full rounded" required>
        <textarea name="deskripsi" placeholder="Deskripsi" class="border p-2 w-full rounded" required></textarea>
        <button type="submit" name="add" class="bg-green-600 text-white px-4 py-2 rounded">Tambah Kelas</button>
      </form>

      <!-- Tabel -->
      <table class="w-full border-collapse">
        <thead>
          <tr class="bg-gray-200">
            <th class="border px-4 py-2 text-left">Nama Kelas</th>
            <th class="border px-4 py-2 text-left">Deskripsi</th>
            <th class="border px-4 py-2">Kode</th>
            <th class="border px-4 py-2">Guru</th>
            <th class="border px-4 py-2">Dibuat</th>
            <th class="border px-4 py-2">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($kelas): ?>
            <?php foreach ($kelas as $row): ?>
              <tr>
                <td class="border px-4 py-2"><?= htmlspecialchars($row['nama_kelas']) ?></td>
                <td class="border px-4 py-2"><?= htmlspecialchars($row['deskripsi']) ?></td>
                <td class="border px-4 py-2 font-mono"><?= htmlspecialchars($row['kode_kelas']) ?></td>
                <td class="border px-4 py-2"><?= htmlspecialchars($row['nama_guru'] ?? '-') ?></td>
                <td class="border px-4 py-2"><?= htmlspecialchars($row['created_at']) ?></td>
                <td class="border px-4 py-2">
                  <!-- Form Edit -->
                  <form method="post" class="inline">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <input type="text" name="nama_kelas" value="<?= htmlspecialchars($row['nama_kelas']) ?>" class="border p-1 rounded mb-1 w-full">
                    <input type="text" name="deskripsi" value="<?= htmlspecialchars($row['deskripsi']) ?>" class="border p-1 rounded mb-1 w-full">
                    <button type="submit" name="update" class="bg-blue-600 text-white px-2 py-1 rounded">Update</button>
                  </form>

                  <!-- Tombol Hapus -->
                  <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus kelas ini?')" class="bg-red-600 text-white px-2 py-1 rounded ml-2">Hapus</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="border px-4 py-2 text-center text-gray-500">Belum ada kelas.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
