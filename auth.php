<?php
session_start();

if (isset($_SESSION['nama'])) {
    header("Location: dashboard.php");
    exit();
}

require 'koneksi.php';
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['register'])) {
        $nama = trim($_POST['nama']);
        $password = $_POST['password'];

        if (!empty($nama) && strlen($password) >= 6) {
            $stmt_check = $conn->prepare("SELECT id FROM users WHERE nama = ?");
            $stmt_check->bind_param("s", $nama);
            $stmt_check->execute();
            $stmt_check->store_result();

            if ($stmt_check->num_rows == 0) {
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $conn->prepare("INSERT INTO users (nama, password) VALUES (?, ?)");
                $stmt->bind_param("ss", $nama, $hashed_password);
                if ($stmt->execute()) $pesan = "Registrasi Berhasil.";
                $stmt->close();
            } else {
                $pesan = "Nama sudah terdaftar.";
            }
            $stmt_check->close();
        }
    }

    if (isset($_POST['login'])) {
        $nama = trim($_POST['nama']);
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT password FROM users WHERE nama = ?");
        $stmt->bind_param("s", $nama);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($hashed_password);
            $stmt->fetch();
            if (password_verify($password, $hashed_password)) {
                $_SESSION['nama'] = $nama;
                header("Location: dashboard.php");
                exit();
            } else {
                $pesan = "Password salah.";
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login & Register</title>
</head>
<body>
    <?= ($pesan != "") ? "<h3>$pesan</h3>" : "" ?>
    <h2>Registrasi</h2>
    <form method="POST">
        <input type="text" name="nama" placeholder="Nama" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit" name="register">Register</button>
    </form>
    <hr>
    <h2>Login</h2>
    <form method="POST">
        <input type="text" name="nama" placeholder="Nama" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>