
<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_akun'])) {
    header("Location: login.php");
    exit;
}

$query = mysqli_query($conn, "
    SELECT jadwal.*,
           mata_kuliah.kode_matkul,
           mata_kuliah.nama_matkul,
           dosen.nama_dosen
    FROM jadwal
    JOIN mata_kuliah ON jadwal.id_matkul = mata_kuliah.id_matkul
    JOIN dosen ON jadwal.id_dosen = dosen.id_dosen
    ORDER BY
        FIELD(jadwal.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'),
        jadwal.jam_mulai ASC
");

if (!$query) {
    die("Query gagal: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Jadwal Kuliah</title>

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

    <h2>Data Jadwal Kuliah</h2>

    <a class="tambah" href="tambah_jadwal.php">+ Tambah Jadwal</a>

    <table>
        <tr>
            <th>No</th>
            <th>Kode MK</th>
            <th>Mata Kuliah</th>
            <th>Dosen</th>
            <th>Hari</th>
            <th>Jam Mulai</th>
            <th>Jam Selesai</th>
            <th>Ruangan</th>
            <th>Tahun Akademik</th>
            <th>Semester</th>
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
            <td><?php echo htmlspecialchars($data['nama_dosen']); ?></td>
            <td><?php echo htmlspecialchars($data['hari']); ?></td>
            <td><?php echo htmlspecialchars($data['jam_mulai']); ?></td>
            <td><?php echo htmlspecialchars($data['jam_selesai']); ?></td>
            <td><?php echo htmlspecialchars($data['ruang']); ?></td>
            <td><?php echo htmlspecialchars($data['tahun_akademik']); ?></td>
            <td><?php echo htmlspecialchars($data['semester_akademik']); ?></td>
            <td>
                <a href="edit_jadwal.php?id=<?php echo $data['id_jadwal']; ?>">Edit</a> |
                <a href="hapus_jadwal.php?id=<?php echo $data['id_jadwal']; ?>"
                   onclick="return confirm('Yakin ingin menghapus jadwal ini?')">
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
