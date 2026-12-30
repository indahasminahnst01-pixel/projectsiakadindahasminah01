
<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_akun'])) {
    header("Location: login.php");
    exit;
}

$query = mysqli_query($conn, "
    SELECT krs.*, mahasiswa.nim, mahasiswa.nama_mahasiswa
    FROM krs
    JOIN mahasiswa ON krs.id_mahasiswa = mahasiswa.id_mahasiswa
    ORDER BY krs.id_krs DESC
");

if (!$query) {
    die("Query gagal: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data KRS</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f5f9;
            color: #14213a;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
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

    <h2>Data Kartu Rencana Studi (KRS)</h2>

    <a class="tambah" href="tambah_krs.php">+ Tambah KRS</a>

    <table>
        <tr>
            <th>No</th>
            <th>Nomor KRS</th>
            <th>NIM</th>
            <th>Nama Mahasiswa</th>
            <th>Semester Akademik</th>
            <th>Tahun Akademik</th>
            <th>Tanggal Pengisian</th>
            <th>Status KRS</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while ($data = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($data['no_krs']); ?></td>
            <td><?php echo htmlspecialchars($data['nim']); ?></td>
            <td><?php echo htmlspecialchars($data['nama_mahasiswa']); ?></td>
            <td><?php echo htmlspecialchars($data['semester_akademik']); ?></td>
            <td><?php echo htmlspecialchars($data['tahun_akademik']); ?></td>
            <td><?php echo htmlspecialchars($data['tanggal_pengisian']); ?></td>
            <td><?php echo htmlspecialchars($data['status_krs']); ?></td>
            <td>
                <a href="edit_krs.php?id=<?php echo $data['id_krs']; ?>">Edit</a> |
                <a href="hapus_krs.php?id=<?php echo $data['id_krs']; ?>"
                   onclick="return confirm('Yakin ingin menghapus KRS ini?')">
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
