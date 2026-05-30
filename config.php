<?php
$host = 'localhost';
$user = 'phpmyadmin';
$pass = 'kaii88';          // sesuaikan password MySQL Anda
$db   = 'akademik';

// Buat koneksi tanpa error handling khusus (sederhana)
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die('Koneksi gagal: ' . mysqli_connect_error());
}
?>