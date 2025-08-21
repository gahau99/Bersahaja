<?php
if (!isset($_SESSION)) { session_start(); }
require_once __DIR__ . '../../../config/config.php';
$conn = require __DIR__ . '../../../config/database.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'guru') {
    header("Location: " . base_url('login.php'));
    exit;
}

$id_guru  = $_SESSION['user']['id'];
$id_kelas = $_GET['id_kelas'] ?? 0;
$message  = "";

// ✅ Cek apakah kelas milik guru login
$cek = $conn->prepare("SELECT * FROM ba_kelas WHERE id=? AND id_guru=?");
$cek->bind_param("ii", $id_kelas, $id_guru);
$cek->execute();
$kelas = $cek->get_result()->fetch_assoc();

if (!$kelas) {
    // Jika tidak ada, langsung stop
    die("Kelas tidak ditemukan atau bukan milik Anda.");
}

// Upload Materi
if (isset($_POST['upload'])) {
    $judul = $_POST['judul'];
    $file_name = null;

    if (!empty($_FILES['file_upload']['name'])) {
        $targetDir = __DIR__ . "/../../uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $file_name = time() . "_" . basename($_FILES['file_upload']['name']);
        $targetFile = $targetDir . $file_name;

        if (move_uploaded_file($_FILES['file_upload']['tmp_name'], $targetFile)) {
            $stmt = $conn->prepare("INSERT INTO ba_materi (id_kelas, judul, file_upload) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $id_kelas, $judul, $file_name);
            $stmt->execute();
            $message = "Materi berhasil ditambahkan.";
        } else {
            $message = "Gagal upload file.";
        }
    } else {
        $message = "Harap pilih file untuk diupload.";
    }
}

// Ambil semua materi di kelas milik guru ini
$stmt = $conn->prepare("
    SELECT m.* 
    FROM ba_materi m
    JOIN ba_kelas k ON m.id_kelas = k.id
    WHERE m.id_kelas=? AND k.id_guru=?
    ORDER BY m.created_at DESC
");
$stmt->bind_param("ii", $id_kelas, $id_guru);
$stmt->execute();
$materi = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Materi Kelas</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6">
  <h2 class="text-2xl font-bold mb-4">Materi Kelas: <?= htmlspecialchars($kelas['nama_kelas']) ?></h2>
  
  <?php if ($message): ?>
    <div class="mb-4 p-3 bg-blue-100 text-blue-700 rounded"><?= $message ?></div>
  <?php endif; ?>

  <!-- Form Upload -->
  <form method="post" enctype="multipart/form-data" class="mb-6">
    <input type="text" name="judul" placeholder="Judul Materi" class="border p-2 rounded w-1/2 mb-2" required>
    <input type="file" name="file_upload" class="block mb-2" required>
    <button type="submit" name="upload" class="bg-green-600 text-white px-4 py-2 rounded">Upload</button>
  </form>

  <!-- Daftar Materi -->
  <ul class="list-disc pl-6">
    <?php foreach ($materi as $m): ?>
      <li>
        <a href="<?= base_url('uploads/' . $m['file_upload']) ?>" target="_blank" class="text-blue-600 underline">
          <?= htmlspecialchars($m['judul']) ?>
        </a>
        <span class="text-gray-500">(<?= $m['created_at'] ?>)</span>
      </li>
    <?php endforeach; ?>
  </ul>
</body>
</html>
