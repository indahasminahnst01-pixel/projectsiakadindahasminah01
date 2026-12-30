
<?php
include 'config/koneksi.php';

session_start();

if (!isset($_SESSION['id_akun'])) {
    header("Location: login.php");
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM mahasiswa");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - SIAKAD UCA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f5f9;
            color: #14213a;
        }

        header {
            background: #14213a;
            color: white;
            padding: 22px 7%;
        }

        .container {
            padding: 40px 7%;
        }

        .back {
            display: inline-block;
            margin-bottom: 25px;
            color: #14213a;
            text-decoration: none;
        }

        h1 {
            margin-bottom: 10px;
        }

        .table-box {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-top: 25px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            text-align: left;
            white-space: nowrap;
        }

        th {
            background: #14213a;
            color: white;
        }

        tr:hover {
            background: #f8f8f8;
        }
    </style>
</head>

<body>

<header>
    <h2>SIAKAD UCA | Data Mahasiswa</h2>
</header>

<div class="container">

    <a href="dashboard.php" class="back">← Kembali ke Dashboard</a>

    <h1>Data Mahasiswa</h1>
    <p>Daftar mahasiswa Universitas Cendekia Abditama.</p>

    <div class="table-box">

        <table>
            <thead>
                <tr>
                    <?php
                    $jumlah_kolom = mysqli_num_fields($query);

                    while ($field = mysqli_fetch_field($query)) {
                        echo "<th>" . htmlspecialchars($field->name) . "</th>";
                    }
                    ?>
                </tr>
            </thead>

            <tbody>
                <?php if (mysqli_num_rows($query) > 0): ?>

                    <?php while ($data = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <?php foreach ($data as $isi): ?>
                                <td>
                                    <?= htmlspecialchars((string)($isi ?? '-')) ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="<?= $jumlah_kolom ?>">
                            Belum ada data mahasiswa.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>

</div>

</body>
</html>