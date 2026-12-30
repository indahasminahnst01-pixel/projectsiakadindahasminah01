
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

// Hapus KRS
// Detail KRS akan ikut terhapus karena relasi ON DELETE CASCADE
$query = mysqli_query($conn, "
    DELETE FROM krs
    WHERE id_krs = $id
");

if ($query) {
    header("Location: krs.php");
    exit;
} else {
    echo "Gagal menghapus KRS: " . mysqli_error($conn);
}
?>
