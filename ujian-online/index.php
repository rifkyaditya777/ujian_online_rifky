<?php
session_start();

// Jika user sudah login, arahkan ke dashboard
if (isset($_SESSION['user'])) {
    header("Location: pages/dashboard.php");
    exit;
}

// Jika belum login, arahkan ke halaman login
header("Location: pages/login.php");
exit;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="assets/style.css">

</head>
<body>
    
</body>
</html>
