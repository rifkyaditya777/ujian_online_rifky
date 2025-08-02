<?php include('../config/db.php'); ?>
<link rel="stylesheet" type="text/css" href="../assets/style.css">

<h2>Daftar User</h2>
<table border="1" cellpadding="5">
    <tr><th>Nama</th><th>Username</th><th>Role</th></tr>
    <?php
    $users = $conn->query("SELECT * FROM users");
    while ($u = $users->fetch_assoc()) {
        echo "<tr><td>{$u['nama']}</td><td>{$u['username']}</td><td>{$u['role']}</td></tr>";
    }
    ?>
</table>
<a href="dashboard.php">Kembali</a>
