<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'db_connect.php';

// Logika perhitungan SAW (Overall)
$alternatives = [];
$criteria = [];
$criteria_type = [];
$weights = [];
$data = [];

// Ambil kriteria dan bobotnya dari database
$sql_kriteria = "SELECT id_kriteria, nama_kriteria, tipe, bobot FROM kriteria ORDER BY id_kriteria";
$result_kriteria = mysqli_query($conn, $sql_kriteria);
while ($row = mysqli_fetch_assoc($result_kriteria)) {
    $criteria[$row['id_kriteria']] = $row['nama_kriteria'];
    $criteria_type[$row['id_kriteria']] = $row['tipe'];
    $weights[$row['id_kriteria']] = $row['bobot'] / 100;
}

// Ambil mobil dan nilainya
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

// Normalisasi Matriks
$df_normalized = [];
$max_min_values = [];
foreach ($criteria as $id => $nama_kriteria) {
    $column_values = array_column($data, $id);
    if ($criteria_type[$id] == 'benefit') {
        $max_min_values[$id] = max($column_values);
    } else {
        $max_min_values[$id] = min($column_values);
    }
}
foreach ($alternatives as $id_mobil => $nama_mobil) {
    foreach ($criteria as $id_kriteria => $nama_kriteria) {
        if ($criteria_type[$id_kriteria] == 'benefit') {
            $df_normalized[$id_mobil][$id_kriteria] = $data[$id_mobil][$id_kriteria] / $max_min_values[$id_kriteria];
        } else {
            $df_normalized[$id_mobil][$id_kriteria] = $max_min_values[$id_kriteria] / $data[$id_mobil][$id_kriteria];
        }
    }
}

$df_scores = [];
foreach ($alternatives as $id_mobil => $nama_mobil) {
    $skor_akhir = 0;
    foreach ($criteria as $id_kriteria => $nama_kriteria) {
        $skor_akhir += $df_normalized[$id_mobil][$id_kriteria] * $weights[$id_kriteria];
    }
    $df_scores[$id_mobil] = $skor_akhir;
}

arsort($df_scores);
mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ranking SAW</title>
    <link rel="stylesheet" href="kombinasi_ahp_saw_ranking.css?v=2">
    <link rel="icon" type="img/png" href="logo.png">
</head>
<body>
    <div class="container">
        <h2>Ranking Mobil Terbaik (Metode SAW)</h2>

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
                    <?php $rank = 1; foreach ($df_scores as $id_mobil => $skor) { ?>
                    <tr>
                        <td><?php echo $rank++; ?></td>
                        <td><?php echo $alternatives[$id_mobil]; ?></td>
                        <td><?php echo number_format($skor, 3); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <a href="kombinasi_ahp_saw.php" class="back-link">Kembali ke Menu</a>
    </div>
</body>
</html>
