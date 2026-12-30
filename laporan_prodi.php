
<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_akun'])) {
    header("Location: login.php");
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM v_laporan_prodi");

if (!$query) {
    die("Gagal mengambil laporan: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Program Studi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f5f9;
            margin: 0;
            padding: 30px;
        }
        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            max-width: 1100px;
            margin: auto;
        }
        h2 {
            color: #14213a;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background: #14213a;
            color: white;
            padding: 12px;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        a {
            display: inline-block;
            background: #14213a;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Laporan Program Studi</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Kode Prodi</th>
            <th>Nama Program Studi</th>
            <th>Jenjang</th>
            <th>Fakultas</th>
        </tr>

        <?php
        $no = 1;
        while ($data = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($data['kode_prodi']); ?></td>
            <td><?= htmlspecialchars($data['nama_prodi']); ?></td>
            <td><?= htmlspecialchars($data['jenjang']); ?></td>
            <td><?= htmlspecialchars($data['fakultas']); ?></td>
        </tr>
        <?php } ?>
    </table>

    <a href="dashboard.php">Kembali ke Dashboard</a>
</div>

</body>
</html>
