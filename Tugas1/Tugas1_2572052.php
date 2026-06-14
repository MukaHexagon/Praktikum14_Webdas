<?php
// 2572052 - Keeffe Valent Eldrian
include 'config.php';

if (isset($_POST['simpan'])) {
    $sql = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, stok) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    $stmt->execute([
        $_POST['judul'], 
        $_POST['penulis'], 
        $_POST['penerbit'], 
        $_POST['tahun_terbit'], 
        $_POST['stok']
    ]);
    
    header("Location: Tugas1_NRP.php"); 
    exit;
}

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : "";
$kolom = isset($_GET['kolom']) ? $_GET['kolom'] : "semua";
$sql_tampil = "SELECT * FROM buku";
$params = [];

if (!empty($keyword)) {
    if ($kolom == 'semua') {
        $sql_tampil .= " WHERE judul LIKE ? OR penulis LIKE ? OR penerbit LIKE ? OR tahun_terbit LIKE ?";
        $params = ["%$keyword%", "%$keyword%", "%$keyword%", "%$keyword%"];
    } else {
        $sql_tampil .= " WHERE $kolom LIKE ?";
        $params = ["%$keyword%"];
    }
}

$stmt_tampil = $pdo->prepare($sql_tampil);
$stmt_tampil->execute($params);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan - [NRP]</title>
    <style>
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        body { font-family: sans-serif; margin: 20px; }
    </style>
</head>
<body>

    <h2>Tambah Buku</h2>
    
    <form action="" method="POST">
        Judul: <br>
        <input type="text" name="judul" required><br><br>
        
        Penulis: <br>
        <input type="text" name="penulis" required><br><br>
        
        Penerbit: <br>
        <input type="text" name="penerbit" required><br><br>
        
        Tahun Terbit: <br>
        <input type="number" name="tahun_terbit" required><br><br>
        
        Stok: <br>
        <input type="number" name="stok" required><br><br>
        
        <button type="submit" name="simpan">Simpan</button>
    </form>

    <hr>

    <h2>Daftar Buku</h2>

    <form action="" method="GET">
        Cari Data: 
        <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>">
        
        <select name="kolom">
            <option value="semua" <?= ($kolom == 'semua') ? 'selected' : '' ?>>Semua Kolom</option>
            <option value="judul" <?= ($kolom == 'judul') ? 'selected' : '' ?>>Judul</option>
            <option value="penulis" <?= ($kolom == 'penulis') ? 'selected' : '' ?>>Penulis</option>
            <option value="penerbit" <?= ($kolom == 'penerbit') ? 'selected' : '' ?>>Penerbit</option>
            <option value="tahun_terbit" <?= ($kolom == 'tahun_terbit') ? 'selected' : '' ?>>Tahun Terbit</option>
        </select>

        <button type="submit" name="cari">Cari</button>
        <a href="Tugas1_NRP.php">Reset</a>
    </form>

    <br>

    <table>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Penerbit</th>
            <th>Tahun</th>
            <th>Stok</th>
        </tr>
        
        <?php
        $no = 1;
        while ($row = $stmt_tampil->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($row['judul']) . "</td>";
            echo "<td>" . htmlspecialchars($row['penulis']) . "</td>";
            echo "<td>" . htmlspecialchars($row['penerbit']) . "</td>";
            echo "<td>" . htmlspecialchars($row['tahun_terbit']) . "</td>";
            echo "<td>" . htmlspecialchars($row['stok']) . "</td>";
            echo "</tr>";
        }
        ?>
    </table>

</body>
</html>