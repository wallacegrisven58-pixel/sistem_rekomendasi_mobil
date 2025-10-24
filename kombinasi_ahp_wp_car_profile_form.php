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
    <link rel="stylesheet" href="kombinasi_ahp_wp_car_profile_form.css">
    <link rel="icon" type="img/png" href="logo.png">
</head>
<body>
    <div class="container">
        <h2>Lihat Profil Mobil (Metode WP)</h2>
        <form action="kombinasi_ahp_wp_car_profile_result.php" method="POST">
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
            <input type="submit" value="Tampilkan Profil">
        </form>
        <a href="kombinasi_ahp_wp.php" class="back-link">Kembali</a>
    </div>
</body>
</html>