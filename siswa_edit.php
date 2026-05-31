<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}
require 'config.php';

$id = $_GET['id'];  // tidak divalidasi
// 🔥 SQL Injection: id langsung di query
$query = "SELECT * FROM students WHERE id = $id";
$res = mysqli_query($conn, $query);
$student = mysqli_fetch_assoc($res);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = $_POST['nim'];
    $name = $_POST['name'];
    $prodi = $_POST['prodi'];

    // 🔥 SQL Injection: UPDATE tanpa sanitasi
    $update = "UPDATE students SET nim='$nim', name='$name', prodi='$prodi' WHERE id=$id";
    mysqli_query($conn, $update);
    header('Location: siswa.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app-container">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h2>🎓 US</h2>
            <p>Akademik</p>
        </div>
        <nav>
            <a href="dashboard.php">📊 Dashboard</a>
            <a href="siswa.php">📋 Mahasiswa</a>
            <a href="logout.php" class="logout-link">🚪 Logout</a>
        </nav>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <h1>Edit Mahasiswa</h1>
        </header>
        <?php if($student): ?>
        <form method="POST" class="form-card">
            <div class="form-group">
                <label>NIM</label>
                <input type="text" name="nim" value="<?= $student['nim']; ?>" required>
            </div>
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name" value="<?= $student['name']; ?>" required>
            </div>
            <div class="form-group">
                <label>Prodi</label>
                <input type="text" name="prodi" value="<?= $student['prodi']; ?>" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="siswa.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
        <?php else: ?>
            <div class="alert">Data tidak ditemukan.</div>
        <?php endif; ?>
    </main>
</div>
</body>
</html>