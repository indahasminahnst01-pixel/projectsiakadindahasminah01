
<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_akun'])) {
    header("Location: login.php");
    exit;
}

$pesan = "";

if (isset($_POST['simpan'])) {
    $kode_matkul = mysqli_real_escape_string($conn, $_POST['kode_matkul']);
    $nama_matkul = mysqli_real_escape_string($conn, $_POST['nama_matkul']);
    $sks = (int) $_POST['sks'];
    $semester = (int) $_POST['semester'];
    $id_prodi = (int) $_POST['id_prodi'];

    $query = mysqli_query($conn, "INSERT INTO mata_kuliah
        (kode_matkul, nama_matkul, sks, semester, id_prodi)
        VALUES ('$kode_matkul', '$nama_matkul', '$sks', '$semester', '$id_prodi')");

    if ($query) {
        header("Location: matakuliah.php");
        exit;
    } else {
        $pesan = "Gagal menyimpan: " . mysqli_error($conn);
    }
}

$prodi = mysqli_query($conn, "SELECT * FROM program_studi ORDER BY nama_prodi ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mata Kuliah</title>
</head>
<body>

<h2>Tambah Data Mata Kuliah</h2>

<?php if ($pesan != "") { ?>
    <p style="color:red;"><?php echo $pesan; ?></p>
<?php } ?>

<form method="POST">

    <label>Kode Mata Kuliah</label><br>
    <input type="text" name="kode_matkul" required>
    <br><br>

    <label>Nama Mata Kuliah</label><br>
    <input type="text" name="nama_matkul" required>
    <br><br>

    <label>SKS</label><br>
    <input type="number" name="sks" min="1" max="6" required>
    <br><br>

    <label>Semester</label><br>
    <input type="number" name="semester" min="1" max="14" required>
    <br><br>

    <label>Program Studi</label><br>
    <select name="id_prodi" required>
        <option value="">-- Pilih Program Studi --</option>

        <?php while ($p = mysqli_fetch_assoc($prodi)) { ?>
            <option value="<?php echo $p['id_prodi']; ?>">
                <?php echo htmlspecialchars($p['nama_prodi']); ?>
            </option>
        <?php } ?>

    </select>
    <br><br>

    <button type="submit" name="simpan">Simpan</button>
    <a href="matakuliah.php">Kembali</a>

</form>

</body>
</html>
