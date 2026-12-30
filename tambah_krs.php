
<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_akun'])) {
    header("Location: login.php");
    exit;
}

$pesan = "";

if (isset($_POST['simpan'])) {
    $no_krs = mysqli_real_escape_string($conn, $_POST['no_krs']);
    $id_mahasiswa = (int) $_POST['id_mahasiswa'];
    $semester_akademik = mysqli_real_escape_string($conn, $_POST['semester_akademik']);
    $tahun_akademik = mysqli_real_escape_string($conn, $_POST['tahun_akademik']);
    $tanggal_pengisian = mysqli_real_escape_string($conn, $_POST['tanggal_pengisian']);
    $status_krs = mysqli_real_escape_string($conn, $_POST['status_krs']);

    $query = mysqli_query($conn, "INSERT INTO krs
        (no_krs, id_mahasiswa, semester_akademik, tahun_akademik, tanggal_pengisian, status_krs)
        VALUES
        ('$no_krs', '$id_mahasiswa', '$semester_akademik', '$tahun_akademik', '$tanggal_pengisian', '$status_krs')");

    if ($query) {
        header("Location: krs.php");
        exit;
    } else {
        $pesan = "Gagal menyimpan: " . mysqli_error($conn);
    }
}

$mahasiswa = mysqli_query($conn, "
    SELECT * FROM mahasiswa ORDER BY nama_mahasiswa ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah KRS</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f5f9;
            color: #14213a;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            margin-top: 0;
        }

        label {
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            margin-bottom: 18px;
            box-sizing: border-box;
        }

        button {
            background: #14213a;
            color: white;
            padding: 11px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        a {
            color: #14213a;
            text-decoration: none;
            margin-left: 10px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Tambah Data KRS</h2>

    <?php if ($pesan != "") { ?>
        <p style="color:red;"><?php echo $pesan; ?></p>
    <?php } ?>

    <form method="POST">

        <label>Nomor KRS</label>
        <input type="text" name="no_krs" required>

        <label>Mahasiswa</label>
        <select name="id_mahasiswa" required>
            <option value="">-- Pilih Mahasiswa --</option>
            <?php while ($m = mysqli_fetch_assoc($mahasiswa)) { ?>
                <option value="<?php echo $m['id_mahasiswa']; ?>">
                    <?php echo htmlspecialchars($m['nim'] . ' - ' . $m['nama_mahasiswa']); ?>
                </option>
            <?php } ?>
        </select>

        <label>Semester Akademik</label>
        <select name="semester_akademik" required>
            <option value="">-- Pilih Semester --</option>
            <option value="Ganjil">Ganjil</option>
            <option value="Genap">Genap</option>
        </select>

        <label>Tahun Akademik</label>
        <input type="text" name="tahun_akademik"
               placeholder="Contoh: 2026/2027" required>

        <label>Tanggal Pengisian</label>
        <input type="date" name="tanggal_pengisian"
               value="<?php echo date('Y-m-d'); ?>" required>

        <label>Status KRS</label>
        <select name="status_krs" required>
            <option value="Draft">Draft</option>
            <option value="Diajukan">Diajukan</option>
            <option value="Disetujui">Disetujui</option>
            <option value="Ditolak">Ditolak</option>
        </select>

        <button type="submit" name="simpan">Simpan KRS</button>
        <a href="krs.php">Kembali</a>

    </form>

</div>

</body>
</html>
