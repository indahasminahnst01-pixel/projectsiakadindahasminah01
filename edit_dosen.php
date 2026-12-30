
<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_akun'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: dosen.php");
    exit;
}

$id = (int) $_GET['id'];
$pesan = "";

// Ambil data dosen
$data = mysqli_query($conn, "SELECT * FROM dosen WHERE id_dosen = $id");
$dosen = mysqli_fetch_assoc($data);

if (!$dosen) {
    die("Data dosen tidak ditemukan.");
}

// Proses update
if (isset($_POST['update'])) {
    $nidn = mysqli_real_escape_string($conn, $_POST['nidn']);
    $nama_dosen = mysqli_real_escape_string($conn, $_POST['nama_dosen']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $no_telepon = mysqli_real_escape_string($conn, $_POST['no_telepon']);
    $id_prodi = (int) $_POST['id_prodi'];

    if ($email == "") {
        $query = mysqli_query($conn, "UPDATE dosen SET
            nidn = '$nidn',
            nama_dosen = '$nama_dosen',
            email = NULL,
            no_telepon = '$no_telepon',
            id_prodi = '$id_prodi'
            WHERE id_dosen = $id");
    } else {
        $query = mysqli_query($conn, "UPDATE dosen SET
            nidn = '$nidn',
            nama_dosen = '$nama_dosen',
            email = '$email',
            no_telepon = '$no_telepon',
            id_prodi = '$id_prodi'
            WHERE id_dosen = $id");
    }

    if ($query) {
        header("Location: dosen.php");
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
    <title>Edit Data Dosen</title>
</head>
<body>

<h2>Edit Data Dosen</h2>

<?php if ($pesan != "") { ?>
    <p style="color:red;"><?php echo $pesan; ?></p>
<?php } ?>

<form method="POST">

    <label>NIDN</label><br>
    <input type="text" name="nidn"
        value="<?php echo htmlspecialchars($dosen['nidn']); ?>" required>
    <br><br>

    <label>Nama Dosen</label><br>
    <input type="text" name="nama_dosen"
        value="<?php echo htmlspecialchars($dosen['nama_dosen']); ?>" required>
    <br><br>

    <label>Email</label><br>
    <input type="email" name="email"
        value="<?php echo htmlspecialchars($dosen['email'] ?? ''); ?>">
    <br><br>

    <label>No. Telepon</label><br>
    <input type="text" name="no_telepon"
        value="<?php echo htmlspecialchars($dosen['no_telepon'] ?? ''); ?>">
    <br><br>

    <label>Program Studi</label><br>
    <select name="id_prodi" required>
        <?php while ($p = mysqli_fetch_assoc($prodi)) { ?>
            <option value="<?php echo $p['id_prodi']; ?>"
                <?php echo ($p['id_prodi'] == $dosen['id_prodi']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($p['nama_prodi']); ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    <button type="submit" name="update">Update Data</button>
    <a href="dosen.php">Kembali</a>

</form>

</body>
</html>
