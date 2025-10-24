<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'db_connect.php';

$sql_mobil = "SELECT * FROM mobil";
$result_mobil = mysqli_query($conn, $sql_mobil);
$mobil_list = [];
while ($row = mysqli_fetch_assoc($result_mobil)) {
    $mobil_list[] = $row;
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pilih Mobil</title>
    <link rel="stylesheet" href="wp_car_profile.css">
    <link rel="icon" type="img/png" href="logo.png">
</head>
<body>
    <div class="container">
        <h2>Lihat Profil Mobil</h2>
        <form action="wp_car_profile_result.php" method="POST">
            <div class="form-group">
                <label for="mobil_pilihan">Pilih Mobil:</label>
                <select name="mobil_pilihan" id="mobil_pilihan" required>
                    <?php foreach ($mobil_list as $mobil): ?>
                        <option value="<?php echo $mobil['id_mobil']; ?>">
                            <?php echo $mobil['nama_mobil']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="button-container">
                <input type="submit" value="Tampilkan Profil" class="profile-button">
                <a href="weightproduct.php" class="back-link">Kembali ke Menu</a>
            </div>
        </form>
    </div>
</body>
</html>