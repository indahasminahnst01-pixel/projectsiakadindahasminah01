
<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_akun'])) {
    header("Location: login.php");
    exit;
}

$query = mysqli_query($conn, "
    SELECT dosen.*, program_studi.nama_prodi
    FROM dosen
    JOIN program_studi
    ON dosen.id_prodi = program_studi.id_prodi
    ORDER BY dosen.id_dosen ASC
");

if (!$query) {
    die("Gagal mengambil data: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Dosen - SIAKAD UCA</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f3f5f9;
    padding: 30px;
    color: #14213a;
}

.container {
    max-width: 1100px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
}

h2 {
    margin-top: 0;
}

a {
    text-decoration: none;
}

.kembali {
    display: inline-block;
    margin-bottom: 20px;
    color: #14213a;
}

.tambah {
    display: inline-block;
    background: #14213a;
    color: white;
    padding: 11px 16px;
    border-radius: 5px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
}

th, td {
    padding: 13px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}

th {
    background: #14213a;
    color: white;
}

.edit {
    color: #2563eb;
    font-weight: bold;
}

.hapus {
    color: #dc2626;
    font-weight: bold;
}
</style>
</head>

<body>

<div class="container">

<a href="dashboard.php" class="kembali">
← Kembali ke Dashboard
</a>

<h2>Data Dosen</h2>

<p>Kelola data dosen Universitas Cendekia Abditama.</p>

<a href="tambah_dosen.php" class="tambah">
+ Tambah Dosen
</a>

<table>

<thead>
<tr>
<th>No</th>
<th>NIDN</th>
<th>Nama Dosen</th>
<th>Email</th>
<th>No. Telepon</th>
<th>Program Studi</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;

if (mysqli_num_rows($query) > 0):
while ($row = mysqli_fetch_assoc($query)):
?>

<tr>
<td><?= $no++ ?></td>
<td><?= htmlspecialchars($row['nidn']) ?></td>
<td><?= htmlspecialchars($row['nama_dosen']) ?></td>
<td><?= htmlspecialchars($row['email'] ?? '') ?></td>
<td><?= htmlspecialchars($row['no_telepon'] ?? '') ?></td>
<td><?= htmlspecialchars($row['nama_prodi']) ?></td>

<td>
<a class="edit" href="edit_dosen.php?id=<?= $row['id_dosen'] ?>">Edit</a>
|
<a class="hapus"
href="hapus_dosen.php?id=<?= $row['id_dosen'] ?>"
onclick="return confirm('Yakin ingin menghapus dosen ini?')">
Hapus
</a>
</td>
</tr>

<?php
endwhile;
else:
?>

<tr>
<td colspan="7" style="text-align:center;">
Belum ada data dosen.
</td>
</tr>

<?php endif; ?>

</tbody>
</table>

</div>

</body>
</html>
