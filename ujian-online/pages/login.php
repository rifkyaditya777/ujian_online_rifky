<?php include('../config/db.php'); ?>
<link rel="stylesheet" type="text/css" href="../assets/style.css">

<h2>Login</h2>
<form method="POST">
    <input type="text" name="username" placeholder="Username"><br>
    <input type="password" name="password" placeholder="Password"><br>
    <button type="submit" name="login">Login</button>
</form>
<a href="register.php">Daftar sebagai siswa</a>
<?php
if (isset($_POST['login'])) {
    $u = $_POST['username'];
    $p = md5($_POST['password']);

    $q = $conn->query("SELECT * FROM users WHERE username='$u' AND password='$p'");
    if ($q->num_rows > 0) {
        $data = $q->fetch_assoc();
        $_SESSION['user'] = $data;
        header("Location: dashboard.php");
    } else {
        echo "<p style='color:red;'>Username atau Password salah!</p>";
    }
}
?>
