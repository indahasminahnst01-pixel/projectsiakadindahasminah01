
<?php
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

// Cek apakah prodi masih digunakan
$cek = mysqli_query($conn, "
    SELECT id_prodi FROM mahasiswa WHERE id_prodi = $id
");

$cek_dosen = mysqli_query($conn, "
    SELECT id_prodi FROM dosen WHERE id_prodi = $id
");

$cek_matkul = mysqli_query($conn, "
    SELECT id_prodi FROM mata_kuliah WHERE id_prodi = $id
");

if (
    mysqli_num_rows($cek) > 0 ||
    mysqli_num_rows($cek_dosen) > 0 ||
    mysqli_num_rows($cek_matkul) > 0
) {
    echo "<script>
        alert('Program studi tidak bisa dihapus karena masih digunakan!');
        window.location='prodi.php';
    </script>";
    exit;
}

$query = mysqli_query($conn, "
    DELETE FROM program_studi WHERE id_prodi = $id
");

if ($query) {
    header("Location: prodi.php");
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>