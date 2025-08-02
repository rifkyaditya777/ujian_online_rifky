<?php include('../config/db.php'); ?>
<link rel="stylesheet" type="text/css" href="../assets/style.css">

<h2>Kelola Soal</h2>

<a href="dashboard.php">Kembali</a>
<form method="POST">
    <textarea name="pertanyaan" placeholder="Pertanyaan"></textarea><br>
    <input type="text" name="a" placeholder="Pilihan A"><br>
    <input type="text" name="b" placeholder="Pilihan B"><br>
    <input type="text" name="c" placeholder="Pilihan C"><br>
    <input type="text" name="d" placeholder="Pilihan D"><br>
    <input type="text" name="jawaban" placeholder="Jawaban (a/b/c/d)"><br>
    <button name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
    $conn->query("INSERT INTO soal(pertanyaan,pilihan_a,pilihan_b,pilihan_c,pilihan_d,jawaban) VALUES (
        '{$_POST['pertanyaan']}',
        '{$_POST['a']}',
        '{$_POST['b']}',
        '{$_POST['c']}',
        '{$_POST['d']}',
        '{$_POST['jawaban']}')");
    echo "<p>Soal berhasil disimpan!</p>";
}

$soal = $conn->query("SELECT * FROM soal");
while ($s = $soal->fetch_assoc()) {
    echo "<hr><b>{$s['pertanyaan']}</b><br>";
    echo "a. {$s['pilihan_a']}<br>";
    echo "b. {$s['pilihan_b']}<br>";
    echo "c. {$s['pilihan_c']}<br>";
    echo "d. {$s['pilihan_d']}<br>";
    echo "Jawaban: <b>{$s['jawaban']}</b>";
}
?>
