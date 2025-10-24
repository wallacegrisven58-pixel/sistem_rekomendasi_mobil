<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Menu Utama SAW</title>
    <link rel="stylesheet" href="saw.css">
    <link rel="icon" type="img/png" href="logo.png">

</head>
<body>
    <div class="container">
        <h2>Sistem Pemilihan Mobil Rental Menggunakan Metode SAW</h2>
        <div class="menu-options">
            <a href="saw_ranking.php">1. Lihat hasil akhir mobil terbaik (overall)</a>
            <a href="car_profile_form.php">2. Lihat profil mobil tertentu</a>
            <a href="best_car_by_criterion.php">3. Cari mobil terbaik berdasarkan satu kriteria</a>
        </div>
        <div style="text-align:center; margin-top:30px;">
            <a href="index.php" class="back-button">Kembali ke menu</a>
        </div>
    </div>
</body>
</html>