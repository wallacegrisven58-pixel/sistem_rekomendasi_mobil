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
    <title>Menu Utama AHP</title>
    <link rel="stylesheet" href="ahp.css">
    <link rel="icon" type="img/png" href="logo.png">
</head>
<body>
    <div class="container">
        <h2>Sistem Pemilihan Mobil Rental (Metode AHP)</h2>
        <div class="menu-options">
            <a href="ahp_ranking.php">1. Lihat ranking mobil terbaik secara keseluruhan</a>
            <a href="ahp_car_profile_form.php">2. Lihat profil mobil tertentu</a>
            <a href="ahp_best_car_by_criterion.php">3. Cari mobil terbaik berdasarkan satu kriteria</a>
        </div>
        <div style="text-align:center; margin-top:30px;">
            <a href="index.php" class="back-button">Kembali</a>
        </div>
    </div>
</body>
</html>