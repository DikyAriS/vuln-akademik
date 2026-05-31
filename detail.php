<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}
require 'config.php';

$id = isset($_GET['id']) ? $_GET['id'] : 0;

// 🔥 SQL Injection pada id
$student_query = "SELECT * FROM students WHERE id = $id";
$student_res = mysqli_query($conn, $student_query);
$student = mysqli_fetch_assoc($student_res);

// Ambil nilai
$grades = [];
if ($student) {
    $grade_query = "SELECT * FROM grades WHERE student_id = " . $student['id'];
    $grade_res = mysqli_query($conn, $grade_query);
    while ($g = mysqli_fetch_assoc($grade_res)) {
        $grades[] = $g;
    }
}

// Tambah komentar (rentan)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    $comment = $_POST['comment'];  // tidak sanitasi
    $insert = "INSERT INTO comments (student_id, comment) VALUES ($id, '$comment')";
    mysqli_query($conn, $insert);
    header("Location: detail.php?id=$id");
    exit;
}

// Tambah nilai baru (rentan)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['course'])) {
    $course = $_POST['course'];
    $grade_val = $_POST['grade'];
    $notes = $_POST['notes'];     // tidak sanitasi
    $insert_grade = "INSERT INTO grades (student_id, course, grade, notes) VALUES ($id, '$course', '$grade_val', '$notes')";
    mysqli_query($conn, $insert_grade);
    header("Location: detail.php?id=$id");
    exit;
}

// Ambil komentar
$comments = [];
if ($student) {
    $comment_query = "SELECT * FROM comments WHERE student_id = $id ORDER BY created_at DESC";
    $comment_res = mysqli_query($conn, $comment_query);
    while ($c = mysqli_fetch_assoc($comment_res)) {
        $comments[] = $c;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mahasiswa</title>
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
            <h1>Detail Mahasiswa</h1>
        </header>
        <?php if ($student): ?>
            <div class="profile-header">
                <div class="profile-avatar">👤</div>
                <div class="profile-info">
                    <h2><?= $student['name']; ?></h2>
                    <p><strong>NIM:</strong> <?= $student['nim']; ?></p>
                    <p><strong>Program Studi:</strong> <?= $student['prodi']; ?></p>
                </div>
            </div>

            <div class="section-card">
                <h3>📖 Daftar Nilai</h3>
                <table class="data-table">
                    <thead><tr><th>Mata Kuliah</th><th>Nilai</th><th>Catatan</th></tr></thead>
                    <tbody>
                    <?php foreach ($grades as $g): ?>
                        <tr>
                            <td data-label="Mata Kuliah"><?= $g['course']; ?></td>
                            <td data-label="Nilai"><?= $g['grade']; ?></td>
                            <!-- 🔥 Stored XSS: notes langsung dicetak tanpa sanitasi -->
                            <td data-label="Catatan"><?= $g['notes']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>

                <h4>Tambah Nilai</h4>
                <form method="POST" class="inline-form">
                    <input type="text" name="course" placeholder="Mata Kuliah" required>
                    <input type="text" name="grade" placeholder="Nilai (A, B+)" required>
                    <input type="text" name="notes" placeholder="Catatan">
                    <button type="submit" class="btn btn-sm">Simpan</button>
                </form>
            </div>

            <div class="section-card">
                <h3>💬 Komentar Dosen</h3>
                <?php foreach ($comments as $c): ?>
                    <div class="comment-box">
                        <div class="comment-meta">📅 <?= $c['created_at']; ?></div>
                        <!-- 🔥 Stored XSS: komentar langsung dicetak tanpa sanitasi -->
                        <div class="comment-text"><?= $c['comment']; ?></div>
                    </div>
                <?php endforeach; ?>

                <form method="POST" class="comment-form">
                    <textarea name="comment" rows="3" placeholder="Tulis komentar..."></textarea>
                    <button type="submit" class="btn">Kirim Komentar</button>
                </form>
            </div>
        <?php else: ?>
            <div class="alert">Mahasiswa tidak ditemukan.</div>
        <?php endif; ?>
    </main>
</div>
</body>
</html>