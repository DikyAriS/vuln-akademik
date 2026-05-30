<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}
require 'config.php';

// Statistik jumlah mahasiswa
$count_query = "SELECT COUNT(*) as total FROM students";
$count_res = mysqli_query($conn, $count_query);
$total = mysqli_fetch_assoc($count_res)['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <h2>Dashboard Akademik</h2>
    <p>Selamat datang, <strong><?= $_SESSION['username']; ?></strong> | <a href="logout.php">Logout</a></p>
    <p>Total mahasiswa terdaftar: <strong><?= $total; ?></strong></p>
    <ul>
        <li><a href="siswa.php">Daftar Mahasiswa</a></li>
    </ul>
</body>
</html>