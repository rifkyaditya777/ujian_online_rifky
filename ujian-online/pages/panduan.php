<?php include('../config/db.php'); ?>
<link rel="stylesheet" type="text/css" href="../assets/style.css">

<h2>Panduan Ujian</h2>
<?php
$data = $conn->query("SELECT * FROM panduan LIMIT 1")->fetch_assoc();
echo "<div>{$data['isi']}</div>";
?>
<a href="dashboard.php">Kembali</a>
