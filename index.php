    <?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "inventory_kimia";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// ===== Ambil semua data inventori untuk tampilan awal =====
$all_result = $conn->query("SELECT * FROM chemicals");  

// ===== Cek apakah ada pencarian =====
$search = "";
$search_result = [];
if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = $_GET['search'];
    $stmt = $conn->prepare("SELECT nama_senyawa, lokasi, suhu_penyimpanan FROM chemicals WHERE nama_senyawa = ?");
$stmt->bind_param("s", $search);

    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $search_result[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Inventori Kimia</title>
    <style>
        body { font-family: Arial; margin: 20px; text-align: center; }
        table { border-collapse: collapse; margin: 20px auto; width: 80%; }
        th, td { border: 1px solid black; padding: 8px; text-align: center; }
        th { background: #ddd; }
        input { padding: 5px; width: 200px; }
        button { padding: 5px 10px; }
        h2 { margin-top: 40px; }
    </style>
</head>
<body>

<h1>📦 Inventori Bahan Kimia</h1>

<!-- Form Pencarian -->
<form method="get">
    <input type="text" name="search" placeholder="Cari nama senyawa..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Cari</button>
</form>

<?php if ($search != ""): ?>
    <h2>Hasil pencarian untuk: "<?= htmlspecialchars($search) ?>"</h2>
    <?php if (count($search_result) > 0): ?>
        <table>
            <tr>
                <th>Nama Senyawa</th>
                <th>Lokasi</th>
                <th>Suhu Penyimpanan</th>
            </tr>
            <?php foreach ($search_result as $row): ?>
            <tr>
                <td><?= $row['nama_senyawa'] ?></td>
                <td><?= $row['lokasi'] ?></td>
                <td><?= $row['suhu_penyimpanan'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>Data tidak ditemukan.</p>
    <?php endif; ?>
<?php else: ?>
    <h2>Seluruh Inventori</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama Senyawa</th>
            <th>Jumlah</th>
            <th>Satuan</th>
            <th>Lokasi</th>
            <th>Suhu Penyimpanan</th>
            <th>Tingkat Bahaya</th>
        </tr>
        <?php if ($all_result->num_rows > 0): ?>
            <?php while ($row = $all_result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['nama_senyawa'] ?></td>
                <td><?= $row['jumlah'] ?></td>
                <td><?= $row['satuan'] ?></td>
                <td><?= $row['lokasi'] ?></td>
                <td><?= $row['suhu_penyimpanan'] ?></td>
                <td><?= $row['tingkat_bahaya'] ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7">Belum ada data</td></tr>
        <?php endif; ?>
    </table>
<?php endif; ?>

</body>
</html>

