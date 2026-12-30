
<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_akun'])) {
    header("Location: login.php");
    exit;
}

$pesan = "";

if (isset($_POST['simpan'])) {

    $kode = mysqli_real_escape_string($conn, $_POST['kode_prodi']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_prodi']);
    $jenjang = mysqli_real_escape_string($conn, $_POST['jenjang']);
    $fakultas = mysqli_real_escape_string($conn, $_POST['fakultas']);

    $query = mysqli_query($conn, "
        INSERT INTO program_studi
        (kode_prodi, nama_prodi, jenjang, fakultas)
        VALUES
        ('$kode', '$nama', '$jenjang', '$fakultas')
    ");

    if ($query) {
        header("Location: prodi.php");
        exit;
    } else {
        $pesan = "Gagal menyimpan: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Program Studi - SIAKAD UCA</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f5f9;
            padding: 30px;
            color: #14213a;
        }

        .form-box {
            max-width: 550px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h2 {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 25px;
            background: #14213a;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        a {
            color: #14213a;
            text-decoration: none;
        }

        .pesan {
            color: red;
            margin-top: 15px;
        }
    </style>
</head>

<body>

<div class="form-box">

    <h2>Tambah Program Studi</h2>

    <a href="prodi.php">← Kembali ke Program Studi</a>

    <?php if ($pesan != ""): ?>
        <p class="pesan"><?= htmlspecialchars($pesan) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Kode Program Studi</label>
        <input type="text" name="kode_prodi" placeholder="Contoh: TI" required>

        <label>Nama Program Studi</label>
        <input type="text" name="nama_prodi" placeholder="Masukkan nama prodi" required>

        <label>Jenjang</label>
        <select name="jenjang" required>
            <option value="">Pilih Jenjang</option>
            <option value="D3">D3</option>
            <option value="D4">D4</option>
            <option value="S1">S1</option>
            <option value="S2">S2</option>
            <option value="S3">S3</option>
        </select>

        <label>Fakultas</label>
        <input type="text" name="fakultas" placeholder="Masukkan nama fakultas" required>

        <button type="submit" name="simpan">
            Simpan Program Studi
        </button>

    </form>

</div>

</body>
</html>