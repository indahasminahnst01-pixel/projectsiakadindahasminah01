
<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_akun'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: krs.php");
    exit;
}

$id = (int) $_GET['id'];
$pesan = "";

$data = mysqli_query($conn, "SELECT * FROM krs WHERE id_krs = $id");
$krs = mysqli_fetch_assoc($data);

if (!$krs) {
    die("Data KRS tidak ditemukan.");
}

if (isset($_POST['update'])) {
    $no_krs = mysqli_real_escape_string($conn, $_POST['no_krs']);
    $id_mahasiswa = (int) $_POST['id_mahasiswa'];
    $semester_akademik = mysqli_real_escape_string($conn, $_POST['semester_akademik']);
    $tahun_akademik = mysqli_real_escape_string($conn, $_POST['tahun_akademik']);
    $tanggal_pengisian = mysqli_real_escape_string($conn, $_POST['tanggal_pengisian']);
    $status_krs = mysqli_real_escape_string($conn, $_POST['status_krs']);

    $query = mysqli_query($conn, "UPDATE krs SET
        no_krs = '$no_krs',
        id_mahasiswa = '$id_mahasiswa',
        semester_akademik = '$semester_akademik',
        tahun_akademik = '$tahun_akademik',
        tanggal_pengisian = '$tanggal_pengisian',
        status_krs = '$status_krs'
        WHERE id_krs = $id");

    if ($query) {
        header("Location: krs.php");
        exit;
    } else {
        $pesan = "Gagal mengubah data: " . mysqli_error($conn);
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
    <title>Edit KRS</title>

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

    <h2>Edit Data KRS</h2>

    <?php if ($pesan != "") { ?>
        <p style="color:red;"><?php echo $pesan; ?></p>
    <?php } ?>

    <form method="POST">

        <label>Nomor KRS</label>
        <input type="text" name="no_krs"
            value="<?php echo htmlspecialchars($krs['no_krs']); ?>" required>

        <label>Mahasiswa</label>
        <select name="id_mahasiswa" required>
            <?php while ($m = mysqli_fetch_assoc($mahasiswa)) { ?>
                <option value="<?php echo $m['id_mahasiswa']; ?>"
                    <?php echo ($m['id_mahasiswa'] == $krs['id_mahasiswa']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($m['nim'] . ' - ' . $m['nama_mahasiswa']); ?>
                </option>
            <?php } ?>
        </select>

        <label>Semester Akademik</label>
        <select name="semester_akademik" required>
            <option value="Ganjil" <?php echo ($krs['semester_akademik'] == 'Ganjil') ? 'selected' : ''; ?>>Ganjil</option>
            <option value="Genap" <?php echo ($krs['semester_akademik'] == 'Genap') ? 'selected' : ''; ?>>Genap</option>
        </select>

        <label>Tahun Akademik</label>
        <input type="text" name="tahun_akademik"
            value="<?php echo htmlspecialchars($krs['tahun_akademik']); ?>" required>

        <label>Tanggal Pengisian</label>
        <input type="date" name="tanggal_pengisian"
            value="<?php echo htmlspecialchars($krs['tanggal_pengisian']); ?>" required>

        <label>Status KRS</label>
        <select name="status_krs" required>
            <option value="Draft" <?php echo ($krs['status_krs'] == 'Draft') ? 'selected' : ''; ?>>Draft</option>
            <option value="Diajukan" <?php echo ($krs['status_krs'] == 'Diajukan') ? 'selected' : ''; ?>>Diajukan</option>
            <option value="Disetujui" <?php echo ($krs['status_krs'] == 'Disetujui') ? 'selected' : ''; ?>>Disetujui</option>
            <option value="Ditolak" <?php echo ($krs['status_krs'] == 'Ditolak') ? 'selected' : ''; ?>>Ditolak</option>
        </select>

        <button type="submit" name="update">Update KRS</button>
        <a href="krs.php">Kembali</a>

    </form>

</div>

</body>
</html>
