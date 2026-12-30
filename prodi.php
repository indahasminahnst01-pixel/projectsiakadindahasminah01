
<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_akun'])) {
    header("Location: login.php");
    exit;
}

$query = mysqli_query($conn, "
    SELECT * FROM program_studi
    ORDER BY id_prodi ASC
");

if (!$query) {
    die("Gagal mengambil data: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Program Studi - SIAKAD UCA</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f5f9;
            padding: 30px;
            color: #14213a;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h2 {
            margin-top: 0;
        }

        .tambah {
            display: inline-block;
            background: #14213a;
            color: white;
            padding: 11px 16px;
            border-radius: 5px;
            text-decoration: none;
        }

        .kembali {
            display: inline-block;
            margin-bottom: 20px;
            color: #14213a;
            text-decoration: none;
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

        .edit {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        .hapus {
            color: #dc2626;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container">

    <a href="dashboard.php" class="kembali">
        ← Kembali ke Dashboard
    </a>

    <h2>Data Program Studi</h2>

    <p>Kelola data program studi Universitas Cendekia Abditama.</p>

    <a href="tambah_prodi.php" class="tambah">
        + Tambah Program Studi
    </a>

    <table>

        <thead>
            <tr>
                <th>No</th>
                <th>Kode Prodi</th>
                <th>Nama Program Studi</th>
                <th>Jenjang</th>
                <th>Fakultas</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php
        $no = 1;

        if (mysqli_num_rows($query) > 0):

            while ($row = mysqli_fetch_assoc($query)):
        ?>

            <tr>
                <td><?= $no++ ?></td>

                <td>
                    <?= htmlspecialchars($row['kode_prodi']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['nama_prodi']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['jenjang']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['fakultas']) ?>
                </td>

                <td>
                    <a class="edit"
                       href="edit_prodi.php?id=<?= $row['id_prodi'] ?>">
                       Edit
                    </a>

                    |

                    <a class="hapus"
                       href="hapus_prodi.php?id=<?= $row['id_prodi'] ?>"
                       onclick="return confirm('Yakin ingin menghapus program studi ini?')">
                       Hapus
                    </a>
                </td>
            </tr>

        <?php
            endwhile;

        else:
        ?>

            <tr>
                <td colspan="6" style="text-align:center;">
                    Belum ada data program studi.
                </td>
            </tr>

        <?php endif; ?>

        </tbody>

    </table>

</div>

</body>
</html>
