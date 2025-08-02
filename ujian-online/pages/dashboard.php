<?php include('../config/db.php');
if (!isset($_SESSION['user'])) header('Location: login.php');

$user = $_SESSION['user'];
?>
<link rel="stylesheet" type="text/css" href="../assets/style.css">

<h2>Dashboard - Selamat Datang <?= $user['nama']; ?></h2>
<p>Anda login sebagai: <?= $user['role']; ?></p>

<ul>
    <li><a href="profil.php">Profil Sekolah</a></li>
    <li><a href="panduan.php">Panduan Ujian</a></li>
    <?php if ($user['role'] == 'admin'): ?>
        <li><a href="users.php">Daftar User</a></li>
        <li><a href="soal.php">Kelola Soal</a></li>
    <?php else: ?>
        <li><a href="tes.php">Mulai Ujian</a></li>
        <li><a href="hasil.php">Lihat Hasil</a></li>
    <?php endif; ?>
    <li><a href="logout.php">Logout</a></li>
</ul>
