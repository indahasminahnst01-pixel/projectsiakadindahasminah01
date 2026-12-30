
<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_akun'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: jadwal.php");
    exit;
}

$id = (int) $_GET['id'];

$query = mysqli_query($conn, "DELETE FROM jadwal WHERE id_jadwal = $id");

if ($query) {
    header("Location: jadwal.php");
    exit;
} else {
    echo "Gagal menghapus jadwal: " . mysqli_error($conn);
}
?>
