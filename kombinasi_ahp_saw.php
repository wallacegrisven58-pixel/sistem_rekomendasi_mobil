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
    <title>Menu WP</title>
    <link rel="stylesheet" href="kombinasi_ahp_saw.css">
    <link rel="icon" type="img/png" href="logo.png">
</head>
<body>
    <div class="container">
        <h2>Sistem Pemilihan Mobil Rental (Metode Kombinasi AHP Dan SAW)</h2>
        <div class="menu-options">
            <a href="kombinasi_ahp_saw_ranking.php">1. Lihat hasil akhir mobil terbaik (overall)</a>
            <a href="kombinasi_ahp_saw_car_profile_form.php">2. Lihat profil mobil tertentu</a>
            <a href="kombinasi_ahp_saw_by_criterion.php">3. Cari mobil terbaik berdasarkan satu kriteria</a>
        </div>
        <div style="text-align:center; margin-top:30px;">
            <a href="index.php" class="back-link">Kembali</a>
        </div>
    </div>
</body>
</html>