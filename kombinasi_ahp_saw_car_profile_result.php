<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'db_connect.php';

$mobil_id = $_POST['mobil_pilihan'] ?? null;
$kriteria_data = [];
$mobil_nama = "";

if ($mobil_id) {
    $sql_data = "
        SELECT
            m.nama_mobil,
            k.nama_kriteria,
            p.nilai
        FROM penilaian p
        JOIN mobil m ON p.id_mobil = m.id_mobil
        JOIN kriteria k ON p.id_kriteria = k.id_kriteria
        WHERE m.id_mobil = '" . mysqli_real_escape_string($conn, $mobil_id) . "'
        ORDER BY k.id_kriteria
    ";
    $result = mysqli_query($conn, $sql_data);
    
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $kriteria_data[] = $row;
            $mobil_nama = $row['nama_mobil'];
        }
    }
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hasil Profil Mobil</title>
    <link rel="stylesheet" href="kombinasi_ahp_saw_car_profile_form.css">
    <link rel="icon" type="img/png" href="logo.png">
</head>
<body>
    <div class="container">
        <h2>Skor Kriteria untuk Mobil <?php echo htmlspecialchars($mobil_nama); ?></h2>
        <?php if ($mobil_id && !empty($kriteria_data)): ?>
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
                        <td><?php echo htmlspecialchars($row['nama_kriteria']); ?></td>
                        <td><?php echo htmlspecialchars($row['nilai']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Silakan kembali ke menu dan pilih mobil terlebih dahulu.</p>
        <?php endif; ?>
        <a href="kombinasi_ahp_saw.php" class="back-link">Kembali ke Menu</a>
    </div>
</body>
</html>