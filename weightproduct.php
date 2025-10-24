<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$host = "localhost";
$user = "root";
$pass = "";
$db = "db_mobil_rental";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Menu WP</title>
        <link rel="icon" type="img/png" href="logo.png">
        <link rel="stylesheet" href="weightproduct.css">
</head>
<body>
    <div class="container">
        <h2>Sistem Pemilihan Mobil Rental (Metode Weight Product)</h2>
        <div class="menu-options">
             <a href="wp_ranking.php">1. Lihat hasil akhir mobil terbaik (overall)</a>
            <a href="wp_car_profile_form.php">2. Lihat profil mobil tertentu</a>
            <a href="wp_best_car_by_criterion.php">3. Cari mobil terbaik berdasarkan satu kriteria</a>
</div>
    <a href="index.php" class="back-button">Back to menu</a>
</div>
</body>
</html>