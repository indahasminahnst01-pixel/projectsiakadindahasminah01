
<?php
session_start();
include 'config/koneksi.php';

$pesan = "";

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM akun WHERE username='$username'");
    $data = mysqli_fetch_assoc($query);

    if ($data && password_verify($password, $data['password'])) {

        $_SESSION['id_akun'] = $data['id_akun'];
        $_SESSION['username'] = $data['username'];

        header("Location: dashboard.php");
        exit;

    } else {
        $pesan = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SIAKAD UCA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #14213a;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            background: white;
            width: 380px;
            padding: 40px 30px;
            border-radius: 12px;
            text-align: center;
            color: #14213a;
        }

        .logo {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            border: 2px solid #14213a;
            display: grid;
            place-items: center;
            margin: 0 auto 20px;
            font-weight: bold;
            font-size: 20px;
        }

        h2 {
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 25px;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 13px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #14213a;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #263e65;
        }

        .pesan {
            color: red;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .kembali {
            display: block;
            margin-top: 20px;
            color: #14213a;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="login-box">

    <div class="logo">UCA</div>

    <h2>Login Sistem Akademik</h2>

    <p class="subtitle">
        Universitas Cendekia Abditama
    </p>

    <?php if ($pesan != ""): ?>
        <div class="pesan">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <input
            type="text"
            name="username"
            placeholder="Masukkan Username"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Masukkan Password"
            required
        >

        <button type="submit" name="login">
            MASUK
        </button>

    </form>

    <a href="index.php" class="kembali">
        Kembali ke Beranda
    </a>

</div>

</body>
</html>
