<?php
session_start();
// Proteksi halaman: Jika belum login, lempar kembali ke login.php
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include('koneksi.php');

$error = '';
$success = '';

if (isset($_POST['update_password'])) {
    $username       = $_SESSION['username'];
    $password_lama  = $_POST['password_lama'];
    $password_baru  = $_POST['password_baru'];
    $konfirmasi_pass= $_POST['konfirmasi_password'];

    // Ambil data user saat ini
    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username'");
    $data  = mysqli_fetch_array($query);

    // Verifikasi password lama
    if ($data && password_verify($password_lama, $data['password'])) {
        if ($password_baru === $konfirmasi_pass) {
            // Hash password baru
            $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
            $update = mysqli_query($koneksi, "UPDATE user SET password='$password_hash' WHERE username='$username'");

            if ($update) {
                $success = "Password berhasil diperbarui!";
            } else {
                $error = "Gagal memperbarui password!";
            }
        } else {
            $error = "Konfirmasi password baru tidak cocok!";
        }
    } else {
        $error = "Password lama kamu salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password - Sistem Penomoran Surat</title>
    <!-- Google Font (Poppins) & FontAwesome -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        /* Mencegah scroll pada halaman */
        html, body {
            height: 100vh;
            width: 100vw;
            overflow: hidden; 
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            /* Latar belakang sama seperti Login */
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #0f172a 100%);
            padding: 20px;
        }

        /* Glassmorphism Card Style */
        .glass-card {
            width: 100%;
            max-width: 420px;
            padding: 30px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            color: #ffffff;
            text-align: center;
        }

        .logo-icon {
            width: 55px;
            height: 55px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 16px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            font-size: 24px;
            color: #fde047; /* Warna kunci emas */
            margin-bottom: 12px;
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        .title {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .subtitle {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 20px;
            font-weight: 400;
        }

        .form-group {
            text-align: left;
            margin-bottom: 12px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 5px;
            color: #f1f5f9;
        }

        .form-control {
            width: 100%;
            padding: 9px 13px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            color: #ffffff;
            font-size: 13px;
            outline: none;
            transition: all 0.3s ease;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: #ffffff;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.2);
        }

        .btn-submit {
            width: 100%;
            padding: 10px;
            background: #ef4444;
            border: none;
            border-radius: 10px;
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
        }

        .btn-submit:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }

        .btn-back {
            display: inline-block;
            width: 100%;
            padding: 9px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 10px;
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 500;
            text-decoration: none;
            margin-top: 8px;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.25);
            color: #ffffff;
        }

        .alert-msg {
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 14px;
            text-align: left;
        }

        .alert-error {
            background: rgba(220, 38, 38, 0.85);
            border: 1px solid #f87171;
            color: #ffffff;
        }

        .alert-success {
            background: rgba(22, 163, 74, 0.85);
            border: 1px solid #4ade80;
            color: #ffffff;
        }
    </style>
</head>
<body>

<div class="glass-card">
    <div class="logo-icon">
        <i class="fa-solid fa-key"></i>
    </div>
    <div class="title">Ganti Password</div>
    <div class="subtitle">Keamanan Akun E-Penomoran Surat</div>

    <!-- Alert Notifikasi Error -->
    <?php if(!empty($error)) { ?>
        <div class="alert-msg alert-error">
            <i class="fa-solid fa-circle-exclamation me-1"></i> <?= $error; ?>
        </div>
    <?php } ?>

    <!-- Alert Notifikasi Sukses -->
    <?php if(!empty($success)) { ?>
        <div class="alert-msg alert-success">
            <i class="fa-solid fa-circle-check me-1"></i> <?= $success; ?>
        </div>
    <?php } ?>

    <form action="" method="POST">
        <div class="form-group">
            <label for="password_lama">Password Saat Ini</label>
            <input type="password" id="password_lama" name="password_lama" class="form-control" placeholder="Masukkan password lama" required>
        </div>

        <div class="form-group">
            <label for="password_baru">Password Baru</label>
            <input type="password" id="password_baru" name="password_baru" class="form-control" placeholder="Masukkan password baru" required>
        </div>

        <div class="form-group">
            <label for="konfirmasi_password">Konfirmasi Password Baru</label>
            <input type="password" id="konfirmasi_password" name="konfirmasi_password" class="form-control" placeholder="Ulangi password baru" required>
        </div>

        <button type="submit" name="update_password" class="btn-submit">Simpan Password Baru</button>
        <a href="index.php" class="btn-back"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Dashboard</a>
    </form>
</div>

</body>
</html>