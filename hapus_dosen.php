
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

// Cek apakah dosen masih digunakan di jadwal
$cek = mysqli_query($conn, "SELECT * FROM jadwal WHERE id_dosen = $id");

if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('Data dosen tidak bisa dihapus karena masih digunakan dalam jadwal.');
        window.location='dosen.php';
    </script>";
    exit;
}

// Hapus data dosen
$query = mysqli_query($conn, "DELETE FROM dosen WHERE id_dosen = $id");

if ($query) {
    header("Location: dosen.php");
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>
