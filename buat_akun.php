
<?php
include 'config/koneksi.php';

$username = "admin";
$password = password_hash("uca12345", PASSWORD_DEFAULT);

$query = mysqli_query($conn, "INSERT INTO akun (username, password)
VALUES ('$username', '$password')");

if ($query) {
    echo "Akun berhasil dibuat!";
} else {
    echo "Akun gagal dibuat: " . mysqli_error($conn);
}
?>