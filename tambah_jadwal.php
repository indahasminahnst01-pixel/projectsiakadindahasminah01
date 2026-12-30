
<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_akun'])) {
    header("Location: login.php");
    exit;
}

$pesan = "";

if (isset($_POST['simpan'])) {
    $id_matkul = (int) $_POST['id_matkul'];
    $id_dosen = (int) $_POST['id_dosen'];
    $hari = mysqli_real_escape_string($conn, $_POST['hari']);
    $jam_mulai = mysqli_real_escape_string($conn, $_POST['jam_mulai']);
    $jam_selesai = mysqli_real_escape_string($conn, $_POST['jam_selesai']);
    $ruang = mysqli_real_escape_string($conn, $_POST['ruang']);
    $tahun_akademik = mysqli_real_escape_string($conn, $_POST['tahun_akademik']);
    $semester_akademik = mysqli_real_escape_string($conn, $_POST['semester_akademik']);

    $query = mysqli_query($conn, "INSERT INTO jadwal
        (id_matkul, id_dosen, hari, jam_mulai, jam_selesai, ruang, tahun_akademik, semester_akademik)
        VALUES
        ('$id_matkul', '$id_dosen', '$hari', '$jam_mulai', '$jam_selesai', '$ruang', '$tahun_akademik', '$semester_akademik')");

    if ($query) {
        header("Location: jadwal.php");
        exit;
    } else {
        $pesan = "Gagal menyimpan: " . mysqli_error($conn);
    }
}

$matkul = mysqli_query($conn, "SELECT * FROM mata_kuliah ORDER BY nama_matkul ASC");
$dosen = mysqli_query($conn, "SELECT * FROM dosen ORDER BY nama_dosen ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Jadwal Kuliah</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f5f9;
            color: #14213a;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            margin-top: 0;
        }

        label {
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            margin-bottom: 18px;
            box-sizing: border-box;
        }

        button {
            background: #14213a;
            color: white;
            padding: 11px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        a {
            color: #14213a;
            text-decoration: none;
            margin-left: 10px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Tambah Jadwal Kuliah</h2>

    <?php if ($pesan != "") { ?>
        <p style="color:red;"><?php echo $pesan; ?></p>
    <?php } ?>

    <form method="POST">

        <label>Mata Kuliah</label>
        <select name="id_matkul" required>
            <option value="">-- Pilih Mata Kuliah --</option>
            <?php while ($m = mysqli_fetch_assoc($matkul)) { ?>
                <option value="<?php echo $m['id_matkul']; ?>">
                    <?php echo htmlspecialchars($m['kode_matkul'] . ' - ' . $m['nama_matkul']); ?>
                </option>
            <?php } ?>
        </select>

        <label>Dosen</label>
        <select name="id_dosen" required>
            <option value="">-- Pilih Dosen --</option>
            <?php while ($d = mysqli_fetch_assoc($dosen)) { ?>
                <option value="<?php echo $d['id_dosen']; ?>">
                    <?php echo htmlspecialchars($d['nama_dosen']); ?>
                </option>
            <?php } ?>
        </select>

        <label>Hari</label>
        <select name="hari" required>
            <option value="">-- Pilih Hari --</option>
            <option value="Senin">Senin</option>
            <option value="Selasa">Selasa</option>
            <option value="Rabu">Rabu</option>
            <option value="Kamis">Kamis</option>
            <option value="Jumat">Jumat</option>
            <option value="Sabtu">Sabtu</option>
        </select>

        <label>Jam Mulai</label>
        <input type="time" name="jam_mulai" required>

        <label>Jam Selesai</label>
        <input type="time" name="jam_selesai" required>

        <label>Ruangan</label>
        <input type="text" name="ruang" placeholder="Contoh: Lab Komputer 1" required>

        <label>Tahun Akademik</label>
        <input type="text" name="tahun_akademik"
               placeholder="Contoh: 2026/2027" required>

        <label>Semester Akademik</label>
        <select name="semester_akademik" required>
            <option value="">-- Pilih Semester --</option>
            <option value="Ganjil">Ganjil</option>
            <option value="Genap">Genap</option>
        </select>

        <button type="submit" name="simpan">Simpan Jadwal</button>
        <a href="jadwal.php">Kembali</a>

    </form>

</div>

</body>
</html>
