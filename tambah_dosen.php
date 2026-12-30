
<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_akun'])) {
    header("Location: login.php");
    exit;
}

$pesan = "";

if (isset($_POST['simpan'])) {
    $nidn = mysqli_real_escape_string($conn, $_POST['nidn']);
    $nama_dosen = mysqli_real_escape_string($conn, $_POST['nama_dosen']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $no_telepon = mysqli_real_escape_string($conn, $_POST['no_telepon']);
    $id_prodi = (int) $_POST['id_prodi'];

    if ($email == "") {
        $email = NULL;
    }

    if ($email === NULL) {
        $query = mysqli_query($conn, "INSERT INTO dosen
            (nidn, nama_dosen, email, no_telepon, id_prodi)
            VALUES ('$nidn', '$nama_dosen', NULL, '$no_telepon', '$id_prodi')");
    } else {
        $query = mysqli_query($conn, "INSERT INTO dosen
            (nidn, nama_dosen, email, no_telepon, id_prodi)
            VALUES ('$nidn', '$nama_dosen', '$email', '$no_telepon', '$id_prodi')");
    }

    if ($query) {
        header("Location: dosen.php");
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
    <title>Tambah Dosen</title>
</head>
<body>

<h2>Tambah Data Dosen</h2>

<?php if ($pesan != "") { ?>
    <p style="color:red;"><?php echo $pesan; ?></p>
<?php } ?>

<form method="POST">
    <label>NIDN</label><br>
    <input type="text" name="nidn" required><br><br>

    <label>Nama Dosen</label><br>
    <input type="text" name="nama_dosen" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email"><br><br>

    <label>No. Telepon</label><br>
    <input type="text" name="no_telepon"><br><br>

    <label>Program Studi</label><br>
    <select name="id_prodi" required>
        <option value="">-- Pilih Program Studi --</option>
        <?php while ($p = mysqli_fetch_assoc($prodi)) { ?>
            <option value="<?php echo $p['id_prodi']; ?>">
                <?php echo htmlspecialchars($p['nama_prodi']); ?>
            </option>
        <?php } ?>
    </select><br><br>

    <button type="submit" name="simpan">Simpan</button>
    <a href="dosen.php">Kembali</a>
</form>

</body>
</html>
