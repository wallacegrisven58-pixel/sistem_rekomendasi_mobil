<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'db_connect.php';

$sql_kriteria = "SELECT id_kriteria, nama_kriteria, tipe FROM kriteria";
$result_kriteria = mysqli_query($conn, $sql_kriteria);
$kriteria_list = [];
while ($row = mysqli_fetch_assoc($result_kriteria)) {
    $kriteria_list[] = $row;
}
mysqli_close($conn);

$best_car = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['kriteria_pilihan'])) {
    $kriteria_id = $_POST['kriteria_pilihan'];
    include 'db_connect.php';

    $sql_best_car = "
        SELECT 
            m.nama_mobil,
            p.nilai,
            k.nama_kriteria
        FROM penilaian p
        JOIN mobil m ON p.id_mobil = m.id_mobil
        JOIN kriteria k ON p.id_kriteria = k.id_kriteria
        WHERE p.id_kriteria = '$kriteria_id'
        ORDER BY CASE 
            WHEN k.tipe = 'benefit' THEN p.nilai
            ELSE -p.nilai
        END DESC
        LIMIT 1
    ";
    $result_best_car = mysqli_query($conn, $sql_best_car);
    $best_car = mysqli_fetch_assoc($result_best_car);
    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pilih Kriteria</title>
    <link rel="stylesheet" href="kombinasi_ahp_wp_car_by_criterion.css">
    <link rel="icon" type="img/png" href="logo.png">
</head>
<body>
    <div class="container">
        <h2>Pilih Satu Kriteria Prioritas</h2>
        <form action="kombinasi_ahp_wp_car_by_criterion.php" method="POST">
            <?php foreach ($kriteria_list as $kriteria): ?>
                <div class="form-group">
                    <input type="radio" name="kriteria_pilihan" value="<?php echo $kriteria['id_kriteria']; ?>">
                    <label><?php echo $kriteria['nama_kriteria']; ?></label>
                </div>
            <?php endforeach; ?>
            <input type="submit" value="Tampilkan Hasil">
        </form>
        
        <?php if ($best_car): ?>
            <div style='margin-top: 30px;'>
                <h3>Mobil Terbaik Berdasarkan Kriteria '<?php echo $best_car['nama_kriteria']; ?>'</h3>
                <p>✅ Mobil terbaik adalah: <strong><?php echo $best_car['nama_mobil']; ?></strong> dengan nilai <?php echo $best_car['nilai']; ?>.</p>
            </div>
        <?php endif; ?>

        <a href="kombinasi_ahp_wp.php" class="back-link">Kembali ke Menu</a>
    </div>
</body>
</html>