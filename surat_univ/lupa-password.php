<?php
session_start();
include('koneksi.php');

$pesan = "";
$tipe  = "";

if (isset($_POST['reset'])) {
    $username      = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password_baru = $_POST['password_baru'];
    $konfirmasi    = $_POST['konfirmasi_password'];

    // Cek apakah username terdaftar di tabel 'user'
    $cek_user = mysqli_query($koneksi, "SELECT * FROM user WHERE username = '$username'");

    if (mysqli_num_rows($cek_user) > 0) {
        if ($password_baru === $konfirmasi) {
            // Hash password baru sesuai metode di login.php
            $password_hashed = password_hash($password_baru, PASSWORD_DEFAULT);

            // Update password milik akun username tersebut di tabel 'user'
            $update = mysqli_query($koneksi, "UPDATE user SET password = '$password_hashed' WHERE username = '$username'");

            if ($update) {
                echo "<script>
                        alert('Password berhasil diperbarui! Silakan login kembali.');
                        window.location.href = 'login.php';
                      </script>";
                exit;
            } else {
                $pesan = "Gagal memperbarui password di sistem!";
                $tipe  = "danger";
            }
        } else {
            $pesan = "Konfirmasi password tidak cocok!";
            $tipe  = "warning";
        }
    } else {
        $pesan = "Username tidak ditemukan!";
        $tipe  = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Sistem Penomoran Surat</title>
    <!-- Font & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * { font-family: 'Poppins', sans-serif; }
        body {
            min-height: 100vh;
            background: linear-gradient(rgba(15, 23, 42, 0.65), rgba(15, 23, 42, 0.65)), 
                        url('unmal.jpeg') no-repeat center center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
            padding: 35px;
            width: 100%;
            max-width: 420px;
            color: white;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: white !important;
            border-radius: 10px;
            padding: 12px;
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.28);
            border-color: #ffffff;
            box-shadow: none;
        }
        .form-control::placeholder { color: rgba(255, 255, 255, 0.6); }
        .btn-reset {
            background: #22c55e;
            color: white;
            font-weight: 600;
            border-radius: 10px;
            padding: 12px;
            border: none;
            width: 100%;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(34, 197, 94, 0.4);
        }
        .btn-reset:hover { 
            background: #16a34a; 
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <div class="glass-card">
        <div class="text-center mb-4">
            <i class="fa-solid fa-key fs-1 text-info mb-2"></i>
            <h4 class="fw-bold">Lupa Password?</h4>
            <p class="text-white-50 small">Masukkan username akunmu dan buat password baru.</p>
        </div>

        <?php if (!empty($pesan)) { ?>
            <div class="alert alert-<?= $tipe; ?> text-center py-2 fs-6 mb-3" role="alert">
                <?= $pesan; ?>
            </div>
        <?php } ?>

        <form action="" method="POST">
            <div class="mb-3 text-start">
                <label class="form-label small fw-medium">Username Akun</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan Username Kamu" required autocomplete="off">
            </div>

            <div class="mb-3 text-start">
                <label class="form-label small fw-medium">Password Baru</label>
                <input type="password" name="password_baru" class="form-control" placeholder="Masukkan Password Baru" required>
            </div>

            <div class="mb-4 text-start">
                <label class="form-label small fw-medium">Konfirmasi Password Baru</label>
                <input type="password" name="konfirmasi_password" class="form-control" placeholder="Ulangi Password Baru" required>
            </div>

            <button type="submit" name="reset" class="btn-reset mb-3">
                <i class="fa-solid fa-rotate me-1"></i> Simpan Password Baru
            </button>

            <div class="text-center">
                <a href="login.php" class="text-white-50 text-decoration-none small">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Login
                </a>
            </div>
        </form>
    </div>

</body>
</html>