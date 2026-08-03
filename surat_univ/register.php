<?php
session_start();
include('koneksi.php');

// Jika sudah login, langsung lempar ke index.php
if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['register'])) {
    $username     = mysqli_real_escape_string($koneksi, $_POST['username']);
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $password     = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Cek apakah username sudah pernah terdaftar
    $cek_username = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username'");
    
    if (mysqli_num_rows($cek_username) > 0) {
        $error = "Username sudah digunakan! Silahkan pilih username lain.";
    } else {
        // Daftarkan user baru dengan role default 'user'
        $query_daftar = mysqli_query($koneksi, "INSERT INTO user (username, password, nama_lengkap, role) 
                                                VALUES ('$username', '$password', '$nama_lengkap', 'user')");
        
        if ($query_daftar) {
            echo "<script>alert('Pendaftaran Berhasil! Silahkan Login.'); window.location='login.php';</script>";
            exit;
        } else {
            $error = "Gagal mendaftar: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Sistem Penomoran Surat</title>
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
            min-height: 100vh;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            /* Background Gambar & Dark Overlay */
            background: linear-gradient(rgba(15, 23, 42, 0.65), rgba(15, 23, 42, 0.65)), 
                        url('unmal.jpeg') no-repeat center center/cover;
            padding: 20px 0;
        }

        /* Glassmorphism Card */
        .glass-card {
            width: 100%;
            max-width: 440px;
            padding: 35px 35px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
            color: #ffffff;
            text-align: center;
        }

        /* Icon Header */
        .logo-icon {
            width: 65px;
            height: 65px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 18px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            font-size: 28px;
            color: #ffffff;
            margin-bottom: 12px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .title {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .subtitle {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.75);
            margin-bottom: 22px;
        }

        /* Form Styling */
        .form-group {
            text-align: left;
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 6px;
            color: #f1f5f9;
        }

        .form-control {
            width: 100%;
            padding: 11px 15px;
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

        /* Button Green Accent */
        .btn-register {
            width: 100%;
            padding: 12px;
            background: #22c55e;
            border: none;
            border-radius: 10px;
            color: #ffffff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(34, 197, 94, 0.4);
        }

        .btn-register:hover {
            background: #16a34a;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(34, 197, 94, 0.6);
        }

        /* Error Alert */
        .error-msg {
            background: rgba(220, 38, 38, 0.85);
            border: 1px solid #f87171;
            color: #ffffff;
            padding: 10px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        /* Login Link Footer */
        .login-link {
            margin-top: 18px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.8);
        }

        .login-link a {
            color: #ffffff;
            font-weight: 600;
            text-decoration: none;
            border-bottom: 1px solid transparent;
            transition: border 0.3s ease;
        }

        .login-link a:hover {
            border-bottom: 1px solid #ffffff;
        }
    </style>
</head>
<body>

<div class="glass-card">
    <!-- Header Icon & Title -->
    <div class="logo-icon">
        <i class="fa-solid fa-user-plus"></i>
    </div>
    <div class="title">Daftar Akun Baru</div>
    <div class="subtitle">Sistem Informasi Penomoran Surat</div>

    <!-- Alert jika error -->
    <?php if(isset($error)) { ?>
        <div class="error-msg">
            <i class="fa-solid fa-circle-exclamation me-1"></i> <?= $error; ?>
        </div>
    <?php } ?>

    <!-- Form Register -->
    <form action="" method="POST">
        <div class="form-group">
            <label for="nama_lengkap">Nama Lengkap</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" placeholder="Ketik nama lengkap" required autocomplete="off">
        </div>

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" class="form-control" placeholder="Ketik username baru" required autocomplete="off">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="Ketik password" required>
        </div>

        <button type="submit" name="register" class="btn-register">Daftar Sekarang</button>
    </form>

    <div class="login-link">
        Sudah punya akun? <a href="login.php">Masuk di sini</a>
    </div>
</div>

</body>
</html>