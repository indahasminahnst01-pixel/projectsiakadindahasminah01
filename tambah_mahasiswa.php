
<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_akun'])) {
    header("Location: login.php");
    exit;
}

$pesan = "";

if (isset($_POST['simpan'])) {
    $nim = mysqli_real_escape_string($conn, $_POST['nim']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_mahasiswa']);
    $jk = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal_lahir']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $angkatan = (int) $_POST['angkatan'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $id_prodi = (int) $_POST['id_prodi'];

    $query = mysqli_query($conn, "
        INSERT INTO mahasiswa
        (nim, nama_mahasiswa, jenis_kelamin, tanggal_lahir, email, angkatan, status, id_prodi)
        VALUES
        ('$nim', '$nama', '$jk', '$tanggal', '$email', '$angkatan', '$status', '$id_prodi')
    ");

    if ($query) {
        header("Location: mahasiswa.php");
        exit;
    } else {
        $pesan = "Gagal menyimpan: " . mysqli_error($conn);
    }
}

$prodi = mysqli_query($conn, "SELECT * FROM program_studi");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa - SIAKAD UCA</title>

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

    <h2>Tambah Data Mahasiswa</h2>
    <a href="mahasiswa.php">← Kembali ke Data Mahasiswa</a>

    <?php if ($pesan != ""): ?>
        <p class="pesan"><?= htmlspecialchars($pesan) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>NIM</label>
        <input type="text" name="nim" required>

        <label>Nama Mahasiswa</label>
        <input type="text" name="nama_mahasiswa" required>

        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" required>
            <option value="">Pilih Jenis Kelamin</option>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select>

        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir">

        <label>Email</label>
        <input type="email" name="email">

        <label>Angkatan</label>
        <input type="number" name="angkatan" min="2000" max="2100" required>

        <label>Status</label>
        <select name="status" required>
            <option value="Aktif">Aktif</option>
            <option value="Cuti">Cuti</option>
            <option value="Lulus">Lulus</option>
            <option value="Nonaktif">Nonaktif</option>
        </select>

        <label>Program Studi</label>
        <select name="id_prodi" required>
            <option value="">Pilih Program Studi</option>

            <?php while ($row = mysqli_fetch_assoc($prodi)): ?>
                <option value="<?= $row['id_prodi'] ?>">
                    <?= htmlspecialchars($row['nama_prodi']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit" name="simpan">Simpan Mahasiswa</button>

    </form>

</div>

</body>
</html>