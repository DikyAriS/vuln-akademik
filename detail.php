

<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}
require 'config.php';

$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Query rentan pada parameter id
$student_query = "SELECT * FROM students WHERE id = $id";
$student_res = mysqli_query($conn, $student_query);
$student = mysqli_fetch_assoc($student_res);

// Nilai mahasiswa
$grades = [];
if ($student) {
    $grade_query = "SELECT * FROM grades WHERE student_id = " . $student['id'];
    $grade_res = mysqli_query($conn, $grade_query);
    while ($g = mysqli_fetch_assoc($grade_res)) {
        $grades[] = $g;
    }
}

// Simpan komentar baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    $comment = $_POST['comment'];  // tidak ada sanitasi
    $insert = "INSERT INTO comments (student_id, comment) VALUES ($id, '$comment')";
    mysqli_query($conn, $insert);
    header("Location: detail.php?id=$id");
    exit;
}

// Ambil komentar yang sudah ada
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
    <title>Detail Mahasiswa</title>
</head>
<body>
    <p><a href="siswa.php">← Kembali</a></p>
    <?php if ($student): ?>
        <h2><?= $student['name']; ?></h2>
        <p>NIM : <?= $student['nim']; ?></p>
        <p>Prodi: <?= $student['prodi']; ?></p>

        <h3>Daftar Nilai</h3>
        <table border="1" cellpadding="5">
            <tr><th>Mata Kuliah</th><th>Nilai</th><th>Catatan</th></tr>
            <?php foreach ($grades as $g): ?>
            <tr>
                <td><?= $g['course']; ?></td>
                <td><?= $g['grade']; ?></td>
                <!-- Catatan ditampilkan tanpa sanitasi -> stored XSS jika sudah terlanjur disisipkan -->
                <td><?= $g['notes']; ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <h3>Komentar</h3>
        <?php foreach ($comments as $c): ?>
            <!-- Stored XSS: isi komentar langsung dicetak -->
            <div style="border:1px solid #ccc; margin:5px; padding:5px;">
                <small><?= $c['created_at']; ?></small><br>
                <?= $c['comment']; ?>
            </div>
        <?php endforeach; ?>

        <form method="POST">
            <textarea name="comment" rows="3" cols="50"></textarea><br>
            <button type="submit">Kirim Komentar</button>
        </form>
    <?php else: ?>
        <p>Mahasiswa tidak ditemukan.</p>
    <?php endif; ?>
</body>
</html>