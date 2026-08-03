<?php
session_start();

// Proteksi Halaman: Wajib Login & Role Admin
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

include('koneksi.php');

$message = '';
$status  = '';

if (isset($_POST['import'])) {
    $fileName = $_FILES['file_excel']['tmp_name'];

    if ($_FILES['file_excel']['size'] > 0) {
        $file = fopen($fileName, "r");

        // Otomatis mendeteksi pembatas (titik koma ';' atau koma ',')
        $firstLine = fgets($file);
        $delimiter = (strpos($firstLine, ';') !== false) ? ';' : ',';
        rewind($file); // Kembalikan kursor ke awal file

        // Lewati Baris Pertama (Header / Judul Kolom)
        fgetcsv($file, 1000, $delimiter); 

        $total_sukses = 0;

        while (($column = fgetcsv($file, 1000, $delimiter)) !== FALSE) {
            // Abaikan jika baris kosong atau kolom kurang
            if (empty($column[0]) && empty($column[1])) continue;

            // Pemetaan Kolom CSV berdasarkan Excel kamu:
            // Kolom 0 = No
            // Kolom 1 = Tanggal
            // Kolom 2 = Dari (Nama Divisi)
            // Kolom 3 = Kepada
            // Kolom 4 = Prihal
            // Kolom 5 = Sub Bidang Surat (Nama Sub Unit)

            $tanggal_raw   = isset($column[1]) ? mysqli_real_escape_string($koneksi, trim($column[1])) : '';
            $nama_divisi   = isset($column[2]) ? mysqli_real_escape_string($koneksi, trim($column[2])) : '';
            $kepada        = isset($column[3]) ? mysqli_real_escape_string($koneksi, trim($column[3])) : '';
            $prihal        = isset($column[4]) ? mysqli_real_escape_string($koneksi, trim($column[4])) : '';
            $nama_sub_unit = isset($column[5]) ? mysqli_real_escape_string($koneksi, trim($column[5])) : '';

            if (empty($tanggal_raw)) continue;

            // Konversi Tanggal yang Pintar (Bisa Bahasa Indonesia & Berbagai Format)
$tanggal_raw = str_replace(
    ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
    ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
    $tanggal_raw
);

// Jika format di Excel memakai tanda titik (misal: 10.03.2026)
$tanggal_raw = str_replace('.', '-', $tanggal_raw);

$time = strtotime($tanggal_raw);
if ($time !== false) {
    $tanggal = date('Y-m-d', $time);
} else {
    // Jika gagal dibaca, pakai tanggal hari ini
    $tanggal = date('Y-m-d'); 
}
            // Cari ID Divisi berdasarkan nama divisi di database
            $q_div = mysqli_query($koneksi, "SELECT id_divisi, kode_divisi FROM divisi WHERE nama_divisi LIKE '%$nama_divisi%' LIMIT 1");
            $d_div = mysqli_fetch_array($q_div);
            $id_divisi   = $d_div['id_divisi'] ?? 1;
            $kode_divisi = $d_div['kode_divisi'] ?? 'DIV';

            // Cari ID Sub Unit berdasarkan nama sub unit di database
            $q_sub = mysqli_query($koneksi, "SELECT id_sub_unit, kode_sub_unit FROM sub_unit WHERE nama_sub_unit LIKE '%$nama_sub_unit%' LIMIT 1");
            $d_sub = mysqli_fetch_array($q_sub);
            $id_sub_unit   = $d_sub['id_sub_unit'] ?? 1;
            $kode_sub_unit = $d_sub['kode_sub_unit'] ?? 'SUB';

           // Ambil Nomor Urut dari Kolom A di Excel (atau increment otomatis)
$no_urut = !empty($column[0]) ? (int)$column[0] : ($total_sukses + 1);

            $bulan = date('m', strtotime($tanggal));
            $tahun = date('y', strtotime($tanggal));
            $nomor_surat = sprintf("%d.%s.%s.%s.%s", $no_urut, $kode_divisi, $kode_sub_unit, $bulan, $tahun);

            // Insert ke Database
            $insert = mysqli_query($koneksi, "INSERT INTO surat (no_urut, tanggal, id_divisi, kepada, prihal, id_sub_unit, nomor_surat) 
                                              VALUES ('$no_urut', '$tanggal', '$id_divisi', '$kepada', '$prihal', '$id_sub_unit', '$nomor_surat')");

            if ($insert) {
                $total_sukses++;
            }
        }

        fclose($file);
        $status  = 'success';
        $message = "Berhasil mengimpor $total_sukses data surat ke database!";
    } else {
        $status  = 'error';
        $message = "File tidak boleh kosong!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Import Data - Sistem Penomoran Surat</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body {
            min-height: 100vh; display: flex; justify-content: center; align-items: center;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #0f172a 100%);
            padding: 20px;
        }
        .glass-card {
            width: 100%; max-width: 480px; padding: 30px;
            background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(16px);
            border-radius: 20px; border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5); color: #ffffff; text-align: center;
        }
        .logo-icon {
            width: 55px; height: 55px; background: rgba(34, 197, 94, 0.2);
            border-radius: 16px; display: inline-flex; justify-content: center; align-items: center;
            font-size: 24px; color: #4ade80; margin-bottom: 12px; border: 1px solid rgba(74, 222, 128, 0.4);
        }
        .title { font-size: 18px; font-weight: 700; }
        .subtitle { font-size: 12px; color: rgba(255, 255, 255, 0.7); margin-bottom: 20px; }
        .form-group { text-align: left; margin-bottom: 16px; }
        .form-group label { display: block; font-size: 12px; margin-bottom: 6px; color: #f1f5f9; }
        .form-control {
            width: 100%; padding: 10px; background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 10px; color: #ffffff; font-size: 13px;
        }
        .btn-submit {
            width: 100%; padding: 11px; background: #22c55e; border: none;
            border-radius: 10px; color: #ffffff; font-size: 13.5px; font-weight: 600; cursor: pointer;
            box-shadow: 0 4px 15px rgba(34, 197, 94, 0.4); transition: all 0.3s;
        }
        .btn-submit:hover { background: #16a34a; transform: translateY(-2px); }
        .btn-back {
            display: inline-block; width: 100%; text-align: center; padding: 9px;
            background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 10px; color: #ffffff; font-size: 12.5px; text-decoration: none; margin-top: 8px;
        }
        .alert-msg { padding: 10px; border-radius: 8px; font-size: 12px; margin-bottom: 14px; text-align: left; }
        .alert-success { background: rgba(22, 163, 74, 0.85); border: 1px solid #4ade80; }
        .alert-error { background: rgba(220, 38, 38, 0.85); border: 1px solid #f87171; }
    </style>
</head>
<body>

<div class="glass-card">
    <div class="logo-icon">
        <i class="fa-solid fa-file-excel"></i>
    </div>
    <div class="title">Import Data Excel (CSV)</div>
    <div class="subtitle">Upload ribuan data sekaligus ke database</div>

    <?php if(!empty($message)) { ?>
        <div class="alert-msg <?= $status == 'success' ? 'alert-success' : 'alert-error'; ?>">
            <i class="fa-solid <?= $status == 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'; ?> me-1"></i> <?= $message; ?>
        </div>
    <?php } ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="file_excel">Pilih File CSV (*.csv)</label>
            <input type="file" id="file_excel" name="file_excel" class="form-control" accept=".csv" required>
        </div>

        <button type="submit" name="import" class="btn-submit"><i class="fa-solid fa-upload me-1"></i> Mulai Import Data</button>
        <a href="index.php" class="btn-back"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Dashboard</a>
    </form>
</div>

</body>
</html>