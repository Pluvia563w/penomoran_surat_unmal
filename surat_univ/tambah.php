<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include('koneksi.php');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal      = $_POST['tanggal'];
    $id_divisi    = $_POST['id_divisi'];
    $kepada       = $_POST['kepada'];
    $prihal       = $_POST['prihal'];
    $id_sub_unit  = $_POST['id_sub_unit'];
    $id_user      = $_SESSION['id_user'];
    $is_susulan   = isset($_POST['is_susulan']) ? $_POST['is_susulan'] : 0; // Checkbox/pilihan susulan

    $tahun = date('Y', strtotime($tanggal));

    if ($is_susulan == 1) {
        // --- LOGIKA SURAT SUSULAN ---
        // 1. Cari no_urut terbesar di tanggal tersebut
        $q_max = mysqli_query($koneksi, "SELECT MAX(no_urut) as max_no FROM surat WHERE tanggal = '$tanggal' AND YEAR(tanggal) = '$tahun'");
        $d_max = mysqli_fetch_assoc($q_max);
        
        if ($d_max['max_no']) {
            // No urut baru adalah nomor setelah nomor terakhir di tanggal itu (misal 11 + 1 = 12)
            $no_urut_baru = $d_max['max_no'] + 1;
        } else {
            $no_urut_baru = 1;
        }

        // 2. GESER SEMUA SURAT YANG LEBIH BESAR ATAU SAMA DENGAN $no_urut_baru (+1)
        // Agar no 12 lama jadi 13, 13 jadi 14, dst.
        mysqli_query($koneksi, "UPDATE surat SET no_urut = no_urut + 1 WHERE no_urut >= '$no_urut_baru' AND YEAR(tanggal) = '$tahun'");

        // 3. Set sisipan menjadi 'A' (atau sisipan berikutnya)
        $no_sisipan = 'A';

    } else {
        // --- LOGIKA SURAT BIASA (NON-SUSULAN) ---
        $q_max = mysqli_query($koneksi, "SELECT MAX(no_urut) as max_no FROM surat WHERE YEAR(tanggal) = '$tahun'");
        $d_max = mysqli_fetch_assoc($q_max);
        $no_urut_baru = ($d_max['max_no']) ? $d_max['max_no'] + 1 : 1;
        $no_sisipan = '';
    }

    // Simpan ke database
    $query_insert = "INSERT INTO surat (no_urut, no_sisipan, tanggal, id_divisi, kepada, prihal, id_sub_unit, id_user) 
                     VALUES ('$no_urut_baru', '$no_sisipan', '$tanggal', '$id_divisi', '$kepada', '$prihal', '$id_sub_unit', '$id_user')";

    if (mysqli_query($koneksi, $query_insert)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Nomor Surat Baru</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #0f172a 100%);
            color: white;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            padding: 40px 0;
        }
        .card-glass {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(16px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 30px;
        }
        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.1) !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            color: white !important;
        }
        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.2) !important;
            color: white !important;
            box-shadow: none;
        }
        .form-select option {
            background: #0f172a;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container" style="max-width: 600px;">
        <div class="card-glass">
            <h4 class="fw-bold mb-4">Buat Nomor Surat Baru</h4>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Tanggal Surat</label>
                    <input type="date" name="tanggal" class="form-control" required value="<?= date('Y-m-d'); ?>">
                </div>

                <!-- CHECKBOX UNTUK SURAT SUSULAN -->
                <div class="mb-3 form-check bg-warning bg-opacity-10 p-3 rounded border border-warning border-opacity-25">
                    <input type="checkbox" name="is_susulan" value="1" class="form-check-input ms-0 me-2" id="checkSusulan">
                    <label class="form-check-label fw-bold text-warning" for="checkSusulan">
                        Centang jika ini Surat Susulan
                    </label>
                    <small class="d-block text-white-50 mt-1">
                        Sistem akan otomatis memberikan nomor lanjutan di tanggal tersebut (misal 12A) dan menggeser nomor surat setelahnya (+1).
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pengirim (Divisi/Dari)</label>
                    <select name="id_divisi" class="form-select" required>
                        <option value="">-- Pilih Divisi --</option>
                        <?php
                        $q_div = mysqli_query($koneksi, "SELECT * FROM divisi ORDER BY nama_divisi ASC");
                        while ($d = mysqli_fetch_array($q_div)) {
                            echo "<option value='".$d['id_divisi']."'>".$d['nama_divisi']."</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kepada</label>
                    <input type="text" name="kepada" class="form-control" required placeholder="Tujuan Surat">
                </div>

                <div class="mb-3">
                    <label class="form-label">Perihal</label>
                    <textarea name="prihal" class="form-control" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sub Bidang</label>
                    <select name="id_sub_unit" class="form-select" required>
                        <option value="">-- Pilih Sub Bidang --</option>
                        <?php
                        $q_sub = mysqli_query($koneksi, "SELECT * FROM sub_unit ORDER BY nama_sub_unit ASC");
                        while ($s = mysqli_fetch_array($q_sub)) {
                            echo "<option value='".$s['id_sub_unit']."'>".$s['nama_sub_unit']."</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Surat</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>