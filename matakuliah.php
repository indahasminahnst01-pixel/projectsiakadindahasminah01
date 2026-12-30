
<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_akun'])) {
    header("Location: login.php");
    exit;
}

$query = mysqli_query($conn, "
    SELECT mata_kuliah.*, program_studi.nama_prodi
    FROM mata_kuliah
    JOIN program_studi
    ON mata_kuliah.id_prodi = program_studi.id_prodi
    ORDER BY mata_kuliah.id_matkul ASC
");

if (!$query) {
    die("Query gagal: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mata Kuliah</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f5f9;
            color: #14213a;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            margin-top: 0;
        }

        .tambah {
            display: inline-block;
            background: #14213a;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #14213a;
            color: white;
        }

        td a {
            color: #14213a;
            text-decoration: none;
            font-weight: bold;
        }

        .kembali {
            display: inline-block;
            margin-top: 20px;
            color: #14213a;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Data Mata Kuliah</h2>

    <a class="tambah" href="tambah_matakuliah.php">
        + Tambah Mata Kuliah
    </a>

    <table>
        <tr>
            <th>No</th>
            <th>Kode Mata Kuliah</th>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
            <th>Semester</th>
            <th>Program Studi</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while ($data = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($data['kode_matkul']); ?></td>
            <td><?php echo htmlspecialchars($data['nama_matkul']); ?></td>
            <td><?php echo $data['sks']; ?></td>
            <td><?php echo $data['semester']; ?></td>
            <td><?php echo htmlspecialchars($data['nama_prodi']); ?></td>
            <td>
                <a href="edit_matakuliah.php?id=<?php echo $data['id_matkul']; ?>">Edit</a> |
                <a href="hapus_matakuliah.php?id=<?php echo $data['id_matkul']; ?>"
                   onclick="return confirm('Yakin ingin menghapus mata kuliah ini?')">
                   Hapus
                </a>
            </td>
        </tr>
        <?php } ?>

    </table>

    <a class="kembali" href="dashboard.php">← Kembali ke Dashboard</a>

</div>

</body>
</html>
