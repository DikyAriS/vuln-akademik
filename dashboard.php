<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}
require 'config.php';

// Statistik
$count_query = "SELECT COUNT(*) as total FROM students";
$count_res = mysqli_query($conn, $count_query);
$total = mysqli_fetch_assoc($count_res)['total'];

$user_query = "SELECT COUNT(*) as total FROM users";
$user_res = mysqli_query($conn, $user_query);
$total_users = mysqli_fetch_assoc($user_res)['total'];

$grade_query = "SELECT COUNT(*) as total FROM grades";
$grade_res = mysqli_query($conn, $grade_query);
$total_grades = mysqli_fetch_assoc($grade_res)['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Akademik</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app-container">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h2>🎓 US</h2>
            <p>Akademik</p>
        </div>
        <nav>
            <a href="dashboard.php" class="active">📊 Dashboard</a>
            <a href="siswa.php">📋 Mahasiswa</a>
            <a href="logout.php" class="logout-link">🚪 Logout</a>
        </nav>
    </aside>
    <!-- Main Content -->
    <main class="main-content">
        <header class="topbar">
            <h1>Dashboard</h1>
            <div class="user-info">
                <span>👤 <?= $_SESSION['username']; ?></span>
            </div>
        </header>
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-icon">👨‍🎓</div>
                <div class="stat-details">
                    <h3><?= $total; ?></h3>
                    <p>Total Mahasiswa</p>
                </div>
            </div>
            <div class="stat-card green">
                <div class="stat-icon">👥</div>
                <div class="stat-details">
                    <h3><?= $total_users; ?></h3>
                    <p>Pengguna Terdaftar</p>
                </div>
            </div>
            <div class="stat-card orange">
                <div class="stat-icon">📝</div>
                <div class="stat-details">
                    <h3><?= $total_grades; ?></h3>
                    <p>Data Nilai</p>
                </div>
            </div>
        </div>
        <div class="recent-section">
            <h2>Aktivitas Terbaru</h2>
            <p>Gunakan menu <strong>Mahasiswa</strong> untuk melihat, mencari, dan mengelola data.</p>
        </div>
    </main>
</div>
</body>
</html>