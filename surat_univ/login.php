<?php
// Set durasi cookie session (30 hari)
$duration = 30 * 24 * 60 * 60;
session_set_cookie_params([
    'lifetime' => $duration,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();

include('koneksi.php');

// AUTO LOGIN MENGGUNAKAN COOKIE (Jika session habis tapi cookie tersimpan)
if (!isset($_SESSION['username']) && isset($_COOKIE['user_id']) && isset($_COOKIE['user_key'])) {
    $cookie_id  = $_COOKIE['user_id'];
    $cookie_key = $_COOKIE['user_key'];

    $q_cookie = mysqli_query($koneksi, "SELECT * FROM user WHERE id_user='$cookie_id'");
    $d_cookie = mysqli_fetch_array($q_cookie);

    if ($d_cookie && hash('sha256', $d_cookie['username']) === $cookie_key) {
        $_SESSION['id_user']  = $d_cookie['id_user'];
        $_SESSION['username'] = $d_cookie['username'];
        $_SESSION['nama']     = $d_cookie['nama_lengkap'];
        $_SESSION['role']     = $d_cookie['role'];
    }
}

// Jika sudah login, langsung dialihkan ke halaman utama
if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Ambil data user berdasarkan username
    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username'");
    $data  = mysqli_fetch_array($query);

    // Verifikasi password hash
    if ($data && password_verify($password, $data['password'])) {
        // Simpan Data User ke Session
        $_SESSION['id_user']  = $data['id_user'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['nama']     = $data['nama_lengkap'];
        $_SESSION['role']     = $data['role'];

        // Buat Cookie Permanen selama 30 hari (Stay Logged In)
        setcookie('user_id', $data['id_user'], time() + $duration, '/');
        setcookie('user_key', hash('sha256', $data['username']), time() + $duration, '/');

        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Penomoran Surat</title>
    <!-- Font Google (Poppins) & FontAwesome -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            height: 100vh;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            /* Gambar Background dengan Overlay Gelap */
            background: linear-gradient(rgba(15, 23, 42, 0.65), rgba(15, 23, 42, 0.65)), 
                        url('unmal.jpeg') no-repeat center center/cover;
            position: relative;
        }

        /* Glassmorphism Card Style */
        .glass-card {
            width: 100%;
            max-width: 420px;
            padding: 40px 35px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
            color: #ffffff;
            text-align: center;
        }

        /* Icon Header Logo */
        .logo-icon {
            width: 70px;
            height: 70px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 18px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            font-size: 32px;
            color: #ffffff;
            margin-bottom: 15px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .title {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .subtitle {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.75);
            margin-bottom: 25px;
            font-weight: 400;
        }

        /* Form Inputs */
        .form-group {
            text-align: left;
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 8px;
            color: #f1f5f9;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 10px;
            color: #ffffff;
            font-size: 14px;
            outline: none;
            transition: all 0.3s ease;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.28);
            border-color: #ffffff;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.2);
        }

        /* Style Khusus Link Lupa Password */
        .forgot-link-wrapper {
            text-align: right;
            margin-top: -8px;
            margin-bottom: 15px;
        }

        .forgot-link-wrapper a {
            color: rgba(255, 255, 255, 0.8);
            font-size: 12px;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .forgot-link-wrapper a:hover {
            color: #38bdf8;
            text-decoration: underline;
        }

        /* Button Red/Primary Accent */
        .btn-submit {
            width: 100%;
            padding: 13px;
            background: #22c55e;
            border: none;
            border-radius: 10px;
            color: #ffffff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(34, 197, 94, 0.4);
        }

        .btn-submit:hover {
            background: #16a34a;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(34, 197, 94, 0.6);
        }

        /* Alert Error */
        .error-msg {
            background: rgba(220, 38, 38, 0.85);
            border: 1px solid #f87171;
            color: #ffffff;
            padding: 10px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        /* Footer Link */
        .register-link {
            margin-top: 20px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.8);
        }

        .register-link a {
            color: #ffffff;
            font-weight: 600;
            text-decoration: none;
            border-bottom: 1px solid transparent;
            transition: border 0.3s ease;
        }

        .register-link a:hover {
            border-bottom: 1px solid #ffffff;
        }
    </style>
</head>
<body>

<div class="glass-card">
    <!-- Header Icon & Title -->
    <div class="logo-icon">
        <i class="fa-solid fa-envelope-open-text"></i>
    </div>
    <div class="title">Sistem Informasi</div>
    <div class="subtitle">PENOMORAN SURAT</div>

    <!-- Alert jika error -->
    <?php if(isset($error)) { ?>
        <div class="error-msg">
            <i class="fa-solid fa-circle-exclamation me-1"></i> <?= $error; ?>
        </div>
    <?php } ?>

    <!-- Form Login -->
    <form action="" method="POST">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan Username" required autocomplete="off">
        </div>

        <div class="form-group" style="margin-bottom: 12px;">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan Password" required>
        </div>

        <!-- LINK LUPA PASSWORD -->
        <div class="forgot-link-wrapper">
            <a href="lupa-password.php"><i class="fa-solid fa-key me-1"></i>Lupa Password?</a>
        </div>

        <button type="submit" name="login" class="btn-submit">Masuk</button>
    </form>

    <div class="register-link">
        Belum punya akun? <a href="register.php">Daftar</a>
    </div>
</div>

</body>
</html>