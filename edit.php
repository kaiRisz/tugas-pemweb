<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['nama']) || $_SESSION['nama'] !== 'admin' || !isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT nama FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_baru = trim($_POST['nama']);
    $pass_baru = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $update = $conn->prepare("UPDATE users SET nama = ?, password = ? WHERE id = ?");
    $update->bind_param("ssi", $nama_baru, $pass_baru, $id);
    
    if ($update->execute()) {
        header("Location: dashboard.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
</head>
<body>
    <h2>Edit Data Pengguna</h2>
    <form method="POST">
        <input type="text" name="nama" value="<?= htmlspecialchars($user['nama']) ?>" required><br><br>
        <input type="password" name="password" placeholder="Password Baru" required><br><br>
        <button type="submit">Simpan Perubahan</button>
        <a href="dashboard.php">Batal</a>
    </form>
</body>
</html>