<?php include('../config/db.php'); ?>
<link rel="stylesheet" type="text/css" href="../assets/style.css">

<h2>Registrasi Siswa</h2>
<form method="POST">
    <input type="text" name="nama" placeholder="Nama Lengkap"><br>
    <input type="text" name="username" placeholder="Username"><br>
    <input type="password" name="password" placeholder="Password"><br>
    <button type="submit" name="daftar">Daftar</button>
</form>
<a href="login.php">Kembali ke Login</a>
<?php
if (isset($_POST['daftar'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $conn->query("INSERT INTO users(nama, username, password, role) VALUES ('$nama','$username','$password','siswa')");
    echo "<p>Pendaftaran berhasil! <a href='login.php'>Login sekarang</a></p>";
}
?>
