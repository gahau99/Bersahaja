<?php
session_start();
if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit;
}
$conn = require __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/AuthController.php';
$auth = new AuthController($conn);
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? 'siswa';
    try {
        $auth->register($nama, $email, $password, $role);
        header("Location: login.php?success=1");
        exit;
    } catch (Exception $e) {
        $message = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register - Bersahaja</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
  <div class="bg-white p-8 rounded-2xl shadow w-full max-w-md">
    <h2 class="text-2xl font-bold mb-6 text-center">Daftar Akun</h2>
    <?php if ($message): ?>
        <p class="mb-4 text-red-600"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <form method="POST" action="">
      <label class="block mb-2">Nama</label>
      <input type="text" name="nama" class="w-full mb-4 border rounded p-2" required>
      <label class="block mb-2">Email</label>
      <input type="email" name="email" class="w-full mb-4 border rounded p-2" required>
      <label class="block mb-2">Password</label>
      <input type="password" name="password" class="w-full mb-4 border rounded p-2" required>
      <label class="block mb-2">Role</label>
      <select name="role" class="w-full mb-6 border rounded p-2">
        <option value="siswa">Siswa</option>
        <option value="guru">Guru</option>
      </select>
      <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg">Daftar</button>
    </form>
    <p class="mt-4 text-center text-sm">Sudah punya akun? <a class="text-green-700" href="login.php">Login</a></p>
  </div>
</body>
</html>
