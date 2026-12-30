
<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_akun'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: matakuliah.php");
    exit;
}

$id = (int) $_GET['id'];
$pesan = "";

$data = mysqli_query($conn, "SELECT * FROM mata_kuliah WHERE id_matkul = $id");
$matkul = mysqli_fetch_assoc($data);

if (!$matkul) {
    die("Data mata kuliah tidak ditemukan.");
}

if (isset($_POST['update'])) {
    $kode_matkul = mysqli_real_escape_string($conn, $_POST['kode_matkul']);
    $nama_matkul = mysqli_real_escape_string($conn, $_POST['nama_matkul']);
    $sks = (int) $_POST['sks'];
    $semester = (int) $_POST['semester'];
    $id_prodi = (int) $_POST['id_prodi'];

    $query = mysqli_query($conn, "UPDATE mata_kuliah SET
        kode_matkul = '$kode_matkul',
        nama_matkul = '$nama_matkul',
        sks = '$sks',
        semester = '$semester',
        id_prodi = '$id_prodi'
        WHERE id_matkul = $id");

    if ($query) {
        header("Location: matakuliah.php");
        exit;
    } else {
        $pesan = "Gagal mengubah data: " . mysqli_error($conn);
    }
}

$prodi = mysqli_query($conn, "SELECT * FROM program_studi ORDER BY nama_prodi ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mata Kuliah</title>
</head>
<body>

<h2>Edit Data Mata Kuliah</h2>

<?php if ($pesan != "") { ?>
    <p style="color:red;"><?php echo $pesan; ?></p>
<?php } ?>

<form method="POST">

    <label>Kode Mata Kuliah</label><br>
    <input type="text" name="kode_matkul"
        value="<?php echo htmlspecialchars($matkul['kode_matkul']); ?>" required>
    <br><br>

    <label>Nama Mata Kuliah</label><br>
    <input type="text" name="nama_matkul"
        value="<?php echo htmlspecialchars($matkul['nama_matkul']); ?>" required>
    <br><br>

    <label>SKS</label><br>
    <input type="number" name="sks" min="1" max="6"
        value="<?php echo $matkul['sks']; ?>" required>
    <br><br>

    <label>Semester</label><br>
    <input type="number" name="semester" min="1" max="14"
        value="<?php echo $matkul['semester']; ?>" required>
    <br><br>

    <label>Program Studi</label><br>
    <select name="id_prodi" required>
        <?php while ($p = mysqli_fetch_assoc($prodi)) { ?>
            <option value="<?php echo $p['id_prodi']; ?>"
                <?php echo ($p['id_prodi'] == $matkul['id_prodi']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($p['nama_prodi']); ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    <button type="submit" name="update">Update Data</button>
    <a href="matakuliah.php">Kembali</a>

</form>

</body>
</html>
