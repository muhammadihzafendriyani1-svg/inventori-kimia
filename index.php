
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
    $stmt = $conn->prepare("SELECT * FROM chemicals WHERE nama_senyawa LIKE ?");
    $searchLike = "%".$search."%";
    $stmt->bind_param("s", $searchLike);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $search_result[] = $row;
    }
    $is_array = true;
    $data = $search_result;
} else {
    $is_array = false;
    $data = $all_result;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sistem Penjelasan & Inventori Kimia</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: Arial; background-color: #f5f8ff; margin: 0; padding: 0; }
        h1 { background-color: #2b59c3; color: white; padding: 15px; text-align: center; }
        form { text-align: center; margin-top: 20px; }
        input[type="text"] {
            padding: 8px; width: 250px; border: 1px solid #aaa; border-radius: 5px;
        }
        button {
            padding: 8px 15px; border: none; border-radius: 5px;
            background-color: #2b59c3; color: white; cursor: pointer;
        }
        button:hover { background-color: #1f4496; }
        table {
            width: 90%; border-collapse: collapse; margin: 30px auto; background: white;
        }
        th, td {
            border: 1px solid #ddd; padding: 10px; text-align: center;
        }
        th { background-color: #2b59c3; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .no-data { text-align: center; color: red; font-weight: bold; }
    </style>
</head>
<body>

<h1>🧪 Sistem Penjelasan & Inventori Kimia</h1>

<form method="get">
    <input type="text" name="search" placeholder="Cari nama senyawa..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Cari</button>
</form>

<?php
if ($search != "") {
    echo "<h3 style='text-align:center;'>Hasil pencarian untuk: <em>".htmlspecialchars($search)."</em></h3>";
    if (count($data) > 0) {
        echo "<table>
                <tr>
                    <th>Nama Senyawa</th>
                    <th>Rumus</th>
                    <th>Unsur Pembentuk</th>
                    <th>Reaksi Pembentukan</th>
                    <th>Keterangan</th>
                    <th>Kegunaan</th>
                    <th>Tingkat Bahaya</th>
                </tr>";
        foreach ($data as $row) {
            echo "<tr>
                    <td>{$row['nama_senyawa']}</td>
                    <td>{$row['rumus']}</td>
                    <td>{$row['unsur_pembentuk']}</td>
                    <td>{$row['reaksi_pembentukan']}</td>
                    <td>{$row['keterangan']}</td>
                    <td>{$row['kegunaan']}</td>
                    <td>{$row['tingkat_bahaya']}</td>
                </tr>";
        }
        echo "</table>";
    } else {
        echo "<p class='no-data'>❌ Data tidak ditemukan</p>";
    }
} else {
    if ($data->num_rows > 0) {
        echo "<table>
                <tr>
                    <th>Nama Senyawa</th>
                    <th>Rumus</th>
                    <th>Unsur Pembentuk</th>
                    <th>Reaksi Pembentukan</th>
                    <th>Keterangan</th>
                    <th>Kegunaan</th>
                    <th>Tingkat Bahaya</th>
                </tr>";
        while ($row = $data->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['nama_senyawa']}</td>
                    <td>{$row['rumus']}</td>
                    <td>{$row['unsur_pembentuk']}</td>
                    <td>{$row['reaksi_pembentukan']}</td>
                    <td>{$row['keterangan']}</td>
                    <td>{$row['kegunaan']}</td>
                    <td>{$row['tingkat_bahaya']}</td>
                </tr>";
        }
        echo "</table>";
    } else {
        echo "<p class='no-data'>Belum ada data</p>";
    }
}
?>

</body>
</html>

