<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'db_connect.php';

$mobil_id = $_POST['mobil_pilihan'];
$sql_data = "
    SELECT
        m.nama_mobil,
        k.nama_kriteria,
        p.nilai
    FROM penilaian p
    JOIN mobil m ON p.id_mobil = m.id_mobil
    JOIN kriteria k ON p.id_kriteria = k.id_kriteria
    WHERE m.id_mobil = '$mobil_id'
    ORDER BY k.id_kriteria
";
$result = mysqli_query($conn, $sql_data);
$kriteria_data = [];
$mobil_nama = "";
while ($row = mysqli_fetch_assoc($result)) {
    $kriteria_data[] = $row;
    $mobil_nama = $row['nama_mobil'];
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hasil Profil Mobil</title>
    <link rel="stylesheet" href="saw.css">
        <link rel="icon" type="img/png" href="logo.png">

</head>
<body>
    <div class="container">
        <h2>Skor Kriteria untuk Mobil <?php echo $mobil_nama; ?></h2>
        <table>
            <thead>
                <tr>
                    <th>Kriteria</th>
                    <th>Nilai</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kriteria_data as $row): ?>
                <tr>
                    <td><?php echo $row['nama_kriteria']; ?></td>
                    <td><?php echo $row['nilai']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <a href="saw.php" class="back-link">Kembali ke Menu</a>
    </div>
</body>
</html>