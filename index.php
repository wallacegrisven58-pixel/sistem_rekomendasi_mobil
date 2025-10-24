<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "db_mobil_rental");

$sql_mobil = "SELECT * FROM mobil";
$result_mobil = mysqli_query($conn, $sql_mobil);
$mobil_data = [];
while ($row = mysqli_fetch_assoc($result_mobil)) {
    $mobil_data[] = $row;
}
mysqli_close($conn);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard | Website Rental Mobil</title>
    <link rel="stylesheet" href="index_style.css">
        <link rel="icon" type="img/png" href="logo.png">
</head>
<body>
    <div class="header">
        <h1>Website Rental Mobil</h1>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main-container">
        <div class="car-list-section">
            <h2>Daftar Mobil</h2>
            <div class="car-grid">
                <?php foreach ($mobil_data as $mobil): ?>
                    <div class="car-card">
                        <img src="<?php echo $mobil['gambar']; ?>" alt="<?php echo $mobil['nama_mobil']; ?>">
                        <p><?php echo $mobil['nama_mobil']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="method-section">
            <h2>Pilih Metode Rekomendasi</h2>
            <div class="menu-options">
                <a href="saw.php" class="saw-link">1. SAW - Simple Additive Weighting</a>
                <a href="weightproduct.php" class="wp-link">2. WP - Weighted Product</a>
                <a href="ahp.php" class="ahp-link">3. AHP - Analytic Hierarchy Process</a>
                <a href="kombinasi_ahp_wp.php" class="komb-wp-link">4. AHP + WP - Kombinasi</a>
                <a href="kombinasi_ahp_saw.php" class="komb-saw-link">5. AHP + SAW - Kombinasi</a>
            </div>
        </div>
    </div>
</body>
</html>