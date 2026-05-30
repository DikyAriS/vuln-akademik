<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}
require 'config.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$students = [];

// Query rentan dengan LIKE
if (!empty($search)) {
    $query = "SELECT * FROM students WHERE name LIKE '%$search%' OR nim LIKE '%$search%'";
} else {
    $query = "SELECT * FROM students";
}
$result = mysqli_query($conn, $query);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $students[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Mahasiswa</title>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>
    <p><a href="dashboard.php">← Dashboard</a></p>
    
    <form method="GET" action="">
        <input type="text" name="search" placeholder="Cari nama atau NIM" value="<?= $search; ?>">
        <button type="submit">Cari</button>
    </form>

    <!-- Reflected XSS: keyword langsung dicetak tanpa sanitasi -->
    <?php if (!empty($search)): ?>
        <p>Hasil pencarian untuk: <?= $search; ?></p>
    <?php endif; ?>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>NIM</th><th>Nama</th><th>Prodi</th><th>Aksi</th>
        </tr>
        <?php foreach ($students as $s): ?>
        <tr>
            <td><?= $s['nim']; ?></td>
            <td><?= $s['name']; ?></td>
            <td><?= $s['prodi']; ?></td>
            <td><a href="detail.php?id=<?= $s['id']; ?>">Detail</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>