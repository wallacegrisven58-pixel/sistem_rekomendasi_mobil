<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';


$alternatives = [];
$criteria = [];
$criteria_type = [];
$weights = [];
$data = [];

$sql_kriteria = "SELECT id_kriteria, nama_kriteria, tipe, bobot FROM kriteria ORDER BY id_kriteria";
$result_kriteria = mysqli_query($conn, $sql_kriteria);
while ($row = mysqli_fetch_assoc($result_kriteria)) {
    $criteria[$row['id_kriteria']] = $row['nama_kriteria'];
    $criteria_type[$row['id_kriteria']] = $row['tipe'];
    $weights[$row['id_kriteria']] = $row['bobot'] / 100;
}

$sql_data = "
    SELECT 
        m.id_mobil, 
        m.nama_mobil,
        p.id_kriteria,
        p.nilai
    FROM mobil m
    JOIN penilaian p ON m.id_mobil = p.id_mobil
    ORDER BY m.id_mobil, p.id_kriteria
";
$result_data = mysqli_query($conn, $sql_data);

while ($row = mysqli_fetch_assoc($result_data)) {
    if (!isset($alternatives[$row['id_mobil']])) {
        $alternatives[$row['id_mobil']] = $row['nama_mobil'];
    }
    $data[$row['id_mobil']][$row['id_kriteria']] = $row['nilai'];
}

$scores = [];
foreach ($alternatives as $id_mobil => $nama_mobil) {
    $skor = 1;
    foreach ($criteria as $id_kriteria => $nama_kriteria) {
        $nilai = $data[$id_mobil][$id_kriteria];
        if ($criteria_type[$id_kriteria] == 'cost') {
            $nilai = 1 / $nilai;
        }
        $skor *= pow($nilai, $weights[$id_kriteria]);
    }
    $scores[$id_mobil] = $skor;
}

arsort($scores);
mysqli_close($conn);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Ranking WP</title>
    <link rel="icon" type="img/png" href="logo.png">
    <link rel="stylesheet" href="wp_ranking.css">
</head>
<body>
    <div class="container">
        <h2>Ranking Mobil Terbaik (Metode WP)</h2>
        <div class="result-table-container">
            <table class="result-table">
                <thead>
                    <tr>
                        <th>Peringkat</th>
                        <th>Nama Mobil</th>
                        <th>Skor Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $ranking = 1;
                    foreach ($scores as $id_mobil => $skor) { ?>
                    <tr>
                        <td><?php echo $ranking++; ?></td>
                        <td><?php echo $alternatives[$id_mobil]; ?></td>
                        <td><?php echo number_format($skor, 4); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <a href="weightproduct.php" class="back-link">Kembali ke Menu</a>
    </div>
</body>
</html>