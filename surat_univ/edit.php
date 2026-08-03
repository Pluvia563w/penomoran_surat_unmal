<?php 
session_start();

// 1. Proteksi Login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include('koneksi.php'); 

$id      = $_GET['id'] ?? '';
$role    = $_SESSION['role'] ?? '';
$id_user = $_SESSION['id_user'] ?? '';

// 2. Ambil Data Surat Berdasarkan ID
$query_surat = mysqli_query($koneksi, "SELECT * FROM surat WHERE id = '$id'");
$data_surat  = mysqli_fetch_assoc($query_surat);

// Jika Data Surat Tidak Ditemukan
if (!$data_surat) {
    echo "<script>alert('Data surat tidak ditemukan!'); window.location.href='index.php';</script>";
    exit;
}

// 3. Keamanan Hak Akses Edit:
// Jika BUKAN admin DAN id_user surat berbeda dengan ID User yang login -> TOLAK!
if ($role !== 'admin' && $data_surat['id_user'] != $id_user) {
    echo "<script>
            alert('Akses Ditolak! Anda hanya diperbolehkan mengedit surat milik Anda sendiri.');
            window.location.href = 'index.php';
          </script>";
    exit;
}

// 4. Proses Update Data Saat Form Disubmit
if (isset($_POST['update'])) {
    $tanggal     = $_POST['tanggal'];
    $kepada      = $_POST['kepada'];
    $prihal      = $_POST['prihal'];
    $id_divisi   = $_POST['id_divisi'];
    $id_sub_unit = $_POST['id_sub_unit'];

    $update_query = mysqli_query($koneksi, "UPDATE surat SET 
                        tanggal = '$tanggal',
                        kepada = '$kepada',
                        prihal = '$prihal',
                        id_divisi = '$id_divisi',
                        id_sub_unit = '$id_sub_unit'
                        WHERE id = '$id'");

    if ($update_query) {
        echo "<script>alert('Data surat berhasil diperbarui!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Nomor Surat</title>
    <!-- Google Font & FontAwesome -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #0f172a 100%) !important;
            color: #ffffff;
            padding-bottom: 40px;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.08) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            padding: 30px;
            margin-top: 40px;
        }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.1) !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            color: #ffffff !important;
            border-radius: 10px;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.15) !important;
            border-color: #3b82f6 !important;
            box-shadow: 0 0 10px rgba(59, 130, 246, 0.5) !important;
            color: #ffffff !important;
        }

        .form-select option {
            background-color: #1e1b4b;
            color: #ffffff;
        }

        .btn-update {
            background: #f59e0b;
            color: #ffffff;
            font-weight: 600;
            border-radius: 10px;
            padding: 10px 20px;
            border: none;
            transition: all 0.3s;
        }

        .btn-update:hover {
            background: #d97706;
            color: #ffffff;
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            border-radius: 10px;
            padding: 10px 20px;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.25);
            color: #ffffff;
        }
    </style>
</head>
<body>

    <div class="container d-flex justify-content-center">
        <div class="glass-card col-md-8">
            <h4 class="fw-bold text-white mb-3"><i class="fa-solid fa-pen-to-square me-2 text-warning"></i>Edit Data Surat</h4>
            <p class="text-white-50 small mb-4">Ubah informasi surat di bawah ini dengan benar.</p>

            <form action="" method="POST">
                <!-- Nomor Surat (Readonly/Tidak Boleh Diubah) -->
                <div class="mb-3">
                    <label class="form-label fw-medium">Nomor Surat</label>
                    <input type="text" class="form-control" value="<?= $data_surat['nomor_surat']; ?>" readonly disabled style="opacity: 0.7;">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="<?= $data_surat['tanggal']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium">Divisi/Bidang (Dari)</label>
                    <select name="id_divisi" class="form-select" required>
                        <option value="">-- Pilih Divisi --</option>
                        <?php 
                        $divisi = mysqli_query($koneksi, "SELECT * FROM divisi");
                        while ($d = mysqli_fetch_array($divisi)) {
                            $selected = ($d['id_divisi'] == $data_surat['id_divisi']) ? 'selected' : '';
                            echo "<option value='".$d['id_divisi']."' $selected>".$d['nama_divisi']."</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium">Kepada</label>
                    <input type="text" name="kepada" class="form-control" value="<?= $data_surat['kepada']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium">Perihal</label>
                    <input type="text" name="prihal" class="form-control" value="<?= $data_surat['prihal']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium">Sub Bidang</label>
                    <select name="id_sub_unit" class="form-select" required>
                        <option value="">-- Pilih Sub Unit --</option>
                        <?php 
                        $sub = mysqli_query($koneksi, "SELECT * FROM sub_unit");
                        while ($s = mysqli_fetch_array($sub)) {
                            $selected = ($s['id_sub_unit'] == $data_surat['id_sub_unit']) ? 'selected' : '';
                            echo "<option value='".$s['id_sub_unit']."' $selected>".$s['nama_sub_unit']."</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <a href="index.php" class="btn-back"><i class="fa-solid fa-arrow-left me-1"></i> Batal</a>
                    <button type="submit" name="update" class="btn-update"><i class="fa-solid fa-floppy-disk me-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>