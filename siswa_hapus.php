<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}
require 'config.php';

$id = $_GET['id'];
// 🔥 SQL Injection: id langsung dipakai
$query = "DELETE FROM students WHERE id = $id";
mysqli_query($conn, $query);
header('Location: siswa.php');
exit;