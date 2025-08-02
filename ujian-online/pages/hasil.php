<?php include('../config/db.php'); ?>
<link rel="stylesheet" type="text/css" href="../assets/style.css">

<h2>Hasil Tes</h2>
<?php
$id_user = $_SESSION['user']['id'];
$hasil = $conn->query("SELECT * FROM tes WHERE id_user=$id_user ORDER BY waktu DESC");

if ($hasil->num_rows == 0) {
    echo "<p>Belum ada hasil tes.</p>";
} else {
    while ($h = $hasil->fetch_assoc()) {
        echo "<p>Skor: <b>{$h['skor']}</b> | Waktu: {$h['waktu']}</p>";
    }
}
?>
<a href="dashboard.php">Kembali</a>
