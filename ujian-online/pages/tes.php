<?php
include('../config/db.php');
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['user']['id'];
$cekTes = $conn->query("SELECT * FROM tes WHERE id_user = $id_user");

if ($cekTes->num_rows > 0) {
    // Sudah pernah ikut ujian
    $hasil = $cekTes->fetch_assoc();
    echo "<h2>Ujian Sudah Dikerjakan</h2>";
    echo "<p>Skor Anda: <b>{$hasil['skor']}</b></p>";
    echo "<p>Tanggal Ujian: {$hasil['waktu']}</p>";
    echo "<a href='dashboard.php'>Kembali ke Dashboard</a>";
} else {
    // Belum pernah ikut ujian
    echo "<h2>Mulai Ujian</h2>";
    ?>
    <form method="POST">
    <?php
    $soal = $conn->query("SELECT * FROM soal");
    if ($soal->num_rows > 0) {
        while ($s = $soal->fetch_assoc()) {
            echo "<p><b>{$s['pertanyaan']}</b></p>";
            foreach (['a', 'b', 'c', 'd'] as $opt) {
                $teks = $s["pilihan_$opt"];
                echo "<label><input type='radio' name='jawaban[{$s['id']}]' value='$opt'> $teks</label><br>";
            }
            echo "<br>";
        }
        echo '<button type="submit" name="submit">Kirim Jawaban</button>';
    } else {
        echo "<p>Tidak ada soal tersedia.</p>";
    }
    ?>
    </form>
    <?php
    // Proses kirim jawaban
    if (isset($_POST['submit'])) {
        if (!isset($_POST['jawaban'])) {
            echo "<p style='color:red;'>Anda belum menjawab satu pun soal!</p>";
        } else {
            $score = 0;
            foreach ($_POST['jawaban'] as $id_soal => $jawaban) {
                $cek = $conn->query("SELECT * FROM soal WHERE id=$id_soal")->fetch_assoc();
                if ($jawaban == $cek['jawaban']) {
                    $score += 10;
                }
            }

            $jawaban_serial = json_encode($_POST['jawaban']);
            $conn->query("INSERT INTO tes(id_user, jawaban, skor, waktu) VALUES($id_user, '$jawaban_serial', $score, NOW())");

            // Redirect ulang agar halaman refresh dan tombol hilang
            header("Location: tes.php");
            exit;
        }
    }
}
?>
<a href="dashboard.php">Kembali</a>
<link rel="stylesheet" type="text/css" href="../assets/style.css">