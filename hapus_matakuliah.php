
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

// Cek apakah mata kuliah masih digunakan dalam KRS
$cek_krs = mysqli_query($conn, "
    SELECT * FROM detail_krs
    WHERE id_matkul = $id
");

// Cek apakah mata kuliah masih digunakan dalam jadwal
$cek_jadwal = mysqli_query($conn, "
    SELECT * FROM jadwal
    WHERE id_matkul = $id
");

if (!$cek_krs || !$cek_jadwal) {
    die("Gagal memeriksa data: " . mysqli_error($conn));
}

if (mysqli_num_rows($cek_krs) > 0 || mysqli_num_rows($cek_jadwal) > 0) {
    echo "<script>
        alert('Mata kuliah tidak bisa dihapus karena masih digunakan dalam KRS atau jadwal.');
        window.location='matakuliah.php';
    </script>";
    exit;
}

$query = mysqli_query($conn, "
    DELETE FROM mata_kuliah
    WHERE id_matkul = $id
");

if ($query) {
    header("Location: matakuliah.php");
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>
