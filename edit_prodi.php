
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_akun'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: prodi.php");
    exit;
}

$id = (int) $_GET['id'];
$pesan = "";

// Ambil data program studi
$data = mysqli_query($conn, "
    SELECT * FROM program_studi
    WHERE id_prodi = $id
");

if (!$data) {
    die("Query gagal: " . mysqli_error($conn));
}

$prodi = mysqli_fetch_assoc($data);

if (!$prodi) {
    die("Data program studi tidak ditemukan.");
}

// Proses update
if (isset($_POST['update'])) {

    $kode = mysqli_real_escape_string($conn, $_POST['kode_prodi']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_prodi']);
    $jenjang = mysqli_real_escape_string($conn, $_POST['jenjang']);
    $fakultas = mysqli_real_escape_string($conn, $_POST['fakultas']);

    $query = mysqli_query($conn, "
        UPDATE program_studi SET
        kode_prodi = '$kode',
        nama_prodi = '$nama',
        jenjang = '$jenjang',
        fakultas = '$fakultas'
        WHERE id_prodi = $id
    ");

    if ($query) {
        header("Location: prodi.php");
        exit;
    } else {
        $pesan = "Gagal mengubah data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Program Studi - SIAKAD UCA</title>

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
}
</style>
</head>

<body>

<div class="form-box">

<h2>Edit Program Studi</h2>

<a href="prodi.php">← Kembali ke Program Studi</a>

<?php if ($pesan != ""): ?>
<p class="pesan"><?= htmlspecialchars($pesan) ?></p>
<?php endif; ?>

<form method="POST">

<label>Kode Program Studi</label>
<input type="text" name="kode_prodi"
value="<?= htmlspecialchars($prodi['kode_prodi']) ?>" required>

<label>Nama Program Studi</label>
<input type="text" name="nama_prodi"
value="<?= htmlspecialchars($prodi['nama_prodi']) ?>" required>

<label>Jenjang</label>
<select name="jenjang" required>
<?php foreach (['D3','D4','S1','S2','S3'] as $j): ?>
<option value="<?= $j ?>"
<?= $prodi['jenjang'] == $j ? 'selected' : '' ?>>
<?= $j ?>
</option>
<?php endforeach; ?>
</select>

<label>Fakultas</label>
<input type="text" name="fakultas"
value="<?= htmlspecialchars($prodi['fakultas']) ?>" required>

<button type="submit" name="update">
Simpan Perubahan
</button>

</form>

</div>

</body>
</html>