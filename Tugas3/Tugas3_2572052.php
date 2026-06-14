<?php
include 'koneksi.php';
// 2572052 - Keeffe Valent Eldrian

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $asal = $_POST['asal'];
    $komentar = $_POST['komentar'];

    if (empty($nama) || empty($asal) || empty($komentar)) {
        $pesan = "<p style='color:red; font-weight:bold;'>Error: Semua kolom wajib diisi!</p>";
    } else {
        try {
            $sql = "INSERT INTO buku_tamu (nama, asal, komentar) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nama, $asal, $komentar]);
            $pesan = "<p style='color:green; font-weight:bold;'>Sukses: Komentar berhasil ditambahkan!</p>";
        } catch (PDOException $e) {
            $pesan = "<p style='color:red; font-weight:bold;'>Error: " . $e->getMessage() . "</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Tamu - [NRP]</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        .komentar-box { border-bottom: 1px solid #ccc; padding: 10px 0; }
    </style>
</head>
<body>

    <h2>Buku Tamu</h2>

    <?= $pesan; ?>

    <form action="" method="POST">
        Nama: <br>
        <input type="text" name="nama"><br><br>
        
        Asal Kota: <br>
        <input type="text" name="asal"><br><br>
        
        Komentar: <br>
        <textarea name="komentar" rows="4" cols="30"></textarea><br><br>
        
        <button type="submit">Kirim</button>
    </form>

    <hr>

    <h2>Daftar Komentar Tamu</h2>

    <?php
    $sql_tampil = "SELECT * FROM buku_tamu ORDER BY waktu DESC";
    $stmt_tampil = $pdo->query($sql_tampil);
    $total = $stmt_tampil->rowCount();

    echo "<p>Total Jumlah Komentar: <strong>" . $total . "</strong></p>";

    if ($total > 0) {
        while ($row = $stmt_tampil->fetch(PDO::FETCH_ASSOC)) {
            echo "<p class='komentar-box'>";
            echo "<strong>" . htmlspecialchars($row['nama']) . "</strong> dari <strong>" . htmlspecialchars($row['asal']) . "</strong> (" . htmlspecialchars($row['waktu']) . ")<br>";
            echo "<em>\"" . htmlspecialchars($row['komentar']) . "\"</em>";
            echo "</p>";
        }
    } else {
        echo "<p>Belum ada komentar</p>";
    }
    ?>

</body>
</html>