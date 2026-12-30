
<?php
session_start();

if (!isset($_SESSION['id_akun'])) {
    header("Location: login.php");
    exit;
}

$username = htmlspecialchars($_SESSION['username']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard SIAKAD UCA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f3f5f9;
            color: #14213a;
        }

        header {
            background: #14213a;
            color: white;
            padding: 17px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo {
            border: 2px solid #e8c878;
            color: #e8c878;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            display: grid;
            place-items: center;
            font-weight: bold;
        }

        .brand h3 {
            font-size: 16px;
        }

        .brand p {
            font-size: 11px;
            letter-spacing: 3px;
            color: #e8c878;
            margin-top: 3px;
        }

        .logout {
            background: #e8c878;
            color: #14213a;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: bold;
            transition: 0.3s;
        }

        .logout:hover {
            background: white;
        }

        .container {
            padding: 35px 7%;
        }

        /* HERO DENGAN FOTO KAMPUS */
        .hero {
            min-height: 350px;
            border-radius: 15px;
            overflow: hidden;
            display: flex;
            align-items: center;
            padding: 45px;
            color: white;

            background:
                linear-gradient(
                    90deg,
                    rgba(10, 24, 48, 0.90),
                    rgba(10, 24, 48, 0.40)
                ),
                url('assets/images/kampus.webp') center center / cover no-repeat;

            box-shadow: 0 5px 20px rgba(0,0,0,0.12);
        }

        .hero-content {
            max-width: 650px;
        }

        .hero-label {
            display: inline-block;
            background: #e8c878;
            color: #14213a;
            padding: 7px 15px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 18px;
        }

        .hero h1 {
            font-size: 34px;
            margin-bottom: 15px;
            line-height: 1.3;
        }

        .hero p {
            color: #eeeeee;
            line-height: 1.8;
            font-size: 15px;
        }

        .section-title {
            margin: 38px 0 20px;
        }

        .section-title h2 {
            font-size: 22px;
            margin-bottom: 6px;
        }

        .section-title p {
            color: #777;
            font-size: 14px;
        }

        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .menu a {
            display: block;
            background: white;
            padding: 25px;
            border-radius: 12px;
            color: #14213a;
            text-decoration: none;
            border: 1px solid #e8ebf1;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
            transition: 0.3s;
        }

        .menu a:hover {
            transform: translateY(-5px);
            border-color: #e8c878;
            box-shadow: 0 8px 20px rgba(20,33,58,0.10);
        }

        .menu-icon {
            width: 45px;
            height: 45px;
            background: #eef1f7;
            border-radius: 10px;
            display: grid;
            place-items: center;
            font-size: 23px;
            margin-bottom: 17px;
        }

        .menu h3 {
            font-size: 17px;
            margin-bottom: 9px;
        }

        .menu p {
            color: #777;
            font-size: 13px;
            line-height: 1.6;
        }

        .report-menu a {
            border-left: 4px solid #e8c878;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #777;
            font-size: 12px;
            margin-top: 15px;
        }

        @media (max-width: 600px) {
            header {
                padding: 15px 5%;
            }

            .brand h3 {
                font-size: 12px;
            }

            .hero {
                padding: 30px 22px;
                min-height: 300px;
            }

            .hero h1 {
                font-size: 26px;
            }

            .container {
                padding: 25px 5%;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="brand">
        <div class="logo">UCA</div>
        <div>
            <h3>UNIVERSITAS CENDEKIA</h3>
            <p>ABDITAMA</p>
        </div>
    </div>

    <a href="logout.php" class="logout">Keluar ↗</a>
</header>

<div class="container">

    <section class="hero">
        <div class="hero-content">

            <span class="hero-label">
                SISTEM INFORMASI AKADEMIK
            </span>

            <h1>
                Selamat Datang,<br>
                <?= $username ?>!
            </h1>

            <p>
                Selamat datang di Dashboard Sistem Informasi Akademik
                Universitas Cendekia Abditama. Kelola berbagai informasi
                dan kebutuhan akademik dengan mudah melalui sistem ini.
            </p>

        </div>
    </section>

    <div class="section-title">
        <h2>Menu Akademik</h2>
        <p>Pilih menu untuk mengelola data akademik universitas.</p>
    </div>

    <div class="menu">

        <a href="mahasiswa.php">
            <div class="menu-icon">🎓</div>
            <h3>Data Mahasiswa</h3>
            <p>Melihat dan mengelola informasi data mahasiswa.</p>
        </a>

        <a href="dosen.php">
            <div class="menu-icon">👨‍🏫</div>
            <h3>Data Dosen</h3>
            <p>Melihat dan mengelola informasi dosen.</p>
        </a>

        <a href="prodi.php">
            <div class="menu-icon">🏛️</div>
            <h3>Program Studi</h3>
            <p>Mengelola informasi program studi universitas.</p>
        </a>

        <a href="matakuliah.php">
            <div class="menu-icon">📚</div>
            <h3>Mata Kuliah</h3>
            <p>Melihat dan mengelola daftar mata kuliah.</p>
        </a>

        <a href="krs.php">
            <div class="menu-icon">📝</div>
            <h3>Kartu Rencana Studi</h3>
            <p>Mengelola data pengambilan mata kuliah mahasiswa.</p>
        </a>

        <a href="jadwal.php">
            <div class="menu-icon">🗓️</div>
            <h3>Jadwal Perkuliahan</h3>
            <p>Melihat dan mengelola jadwal kegiatan perkuliahan.</p>
        </a>

    </div>

    <div class="section-title">
        <h2>Laporan Akademik</h2>
        <p>Lihat informasi dan rekapitulasi data akademik.</p>
    </div>

    <div class="menu report-menu">

        <a href="laporan_prodi.php">
            <div class="menu-icon">📊</div>
            <h3>Laporan Program Studi</h3>
            <p>Melihat rekapitulasi data program studi.</p>
        </a>

        <a href="laporan_krs.php">
            <div class="menu-icon">📋</div>
            <h3>Laporan KRS</h3>
            <p>Melihat rekapitulasi kartu rencana studi mahasiswa.</p>
        </a>

        <a href="laporan_jadwal.php">
            <div class="menu-icon">📅</div>
            <h3>Laporan Jadwal</h3>
            <p>Melihat rekapitulasi jadwal perkuliahan.</p>
        </a>

    </div>

</div>

<footer>
    © 2026 UNIVERSITAS CENDEKIA ABDITAMA
    <br><br>
    Sistem Informasi Akademik
</footer>

</body>
</html>
