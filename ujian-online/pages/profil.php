<?php include('../config/db.php'); ?>
<link rel="stylesheet" type="text/css" href="../assets/style.css">

<h2>Profil Sekolah</h2>
<?php
$data = $conn->query("SELECT * FROM profil_sekolah LIMIT 1")->fetch_assoc();
echo "<p><strong>Nama:</strong> {$data['nama_sekolah']}</p>";
echo "<p><strong>Alamat:</strong> {$data['alamat']}</p>";
echo "<p><strong>Kontak:</strong> {$data['kontak']}</p>";
?>
<a href="dashboard.php">Kembali</a>
