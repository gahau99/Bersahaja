<?php
if (!isset($_SESSION)) { session_start(); }
require_once __DIR__ . '../../config/config.php';
$conn = require __DIR__ . '../../config/database.php';

$id_materi = $_GET['id'] ?? 0;
$user_id = $_SESSION['user']['id'] ?? 0;

// Ambil materi
$stmt = $conn->prepare("SELECT * FROM ba_materi WHERE id=?");
$stmt->bind_param("i", $id_materi);
$stmt->execute();
$materi = $stmt->get_result()->fetch_assoc();

// Tambah komentar
if (isset($_POST['komentar'])) {
    $text = trim($_POST['isi']);
    if ($text) {
        $stmt = $conn->prepare("INSERT INTO ba_komentar (id_materi, id_user, komentar) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $id_materi, $user_id, $text);
        $stmt->execute();
    }
}

// Ambil komentar
$sql = "SELECT k.komentar, k.created_at, u.nama 
        FROM ba_komentar k 
        JOIN ba_users u ON k.id_user = u.id 
        WHERE k.id_materi=? ORDER BY k.created_at ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_materi);
$stmt->execute();
$komentar = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($materi['judul']) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6">
  <h2 class="text-2xl font-bold mb-4"><?= htmlspecialchars($materi['judul']) ?></h2>
  <?php if ($materi['file_upload']): ?>
    <a href="<?= base_url('uploads/' . $materi['file_upload']) ?>" download class="text-blue-600 underline">Download File</a>
  <?php endif; ?>

  <hr class="my-4">

  <h3 class="text-xl font-bold mb-2">Komentar</h3>
  <form method="post" class="mb-4 flex space-x-2">
    <input type="text" name="isi" placeholder="Tulis komentar..." class="border p-2 flex-1 rounded" required>
    <button type="submit" name="komentar" class="bg-green-600 text-white px-4 py-2 rounded">Kirim</button>
  </form>

  <?php foreach ($komentar as $k): ?>
    <div class="mb-2 p-3 bg-gray-100 rounded">
      <strong><?= htmlspecialchars($k['nama']) ?>:</strong>
      <p><?= htmlspecialchars($k['komentar']) ?></p>
      <small class="text-gray-500"><?= $k['created_at'] ?></small>
    </div>
  <?php endforeach; ?>
</body>
</html>
