<?php 
session_start();
// Proteksi halaman
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include('koneksi.php'); 

// Ambil tahun yang dipilih dari filter URL (default tahun ini)
$tahun_pilih = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Penomoran Surat</title>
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

        .glass-nav {
            background: rgba(255, 255, 255, 0.08) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.08) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            padding: 30px;
            margin-top: 30px;
        }

        .table-glass-custom {
            width: 100%;
            margin-bottom: 0;
            color: #ffffff !important;
            border-collapse: collapse;
        }

        .table-glass-custom th {
            background-color: rgba(255, 255, 255, 0.15) !important;
            color: #ffffff !important;
            font-weight: 600;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2) !important;
            padding: 14px 16px;
            font-size: 14px;
        }

        .table-glass-custom td {
            background-color: rgba(0, 0, 0, 0.15) !important;
            color: #f1f5f9 !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
            padding: 14px 16px;
            vertical-align: middle;
            font-size: 13.5px;
        }

        .table-glass-custom tbody tr:hover td {
            background-color: rgba(255, 255, 255, 0.15) !important;
        }

        .badge-number {
            background: rgba(59, 130, 246, 0.4);
            border: 1px solid rgba(96, 165, 250, 0.6);
            color: #93c5fd;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 13px;
            display: inline-block;
        }

        .badge-sub {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #e2e8f0;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 12px;
            display: inline-block;
        }

        .badge-role {
            font-size: 11px;
            padding: 4px 8px;
            border-radius: 6px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .badge-admin {
            background: rgba(239, 68, 68, 0.3);
            border: 1px solid rgba(248, 113, 113, 0.5);
            color: #fca5a5;
        }

        .badge-user {
            background: rgba(34, 197, 94, 0.3);
            border: 1px solid rgba(74, 222, 128, 0.5);
            color: #86efac;
        }

        .btn-red-glass {
            background: #ef4444;
            color: #ffffff !important;
            font-weight: 600;
            border-radius: 10px;
            padding: 10px 20px;
            border: none;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-red-glass:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }

        .btn-nav-glass {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #ffffff !important;
            border-radius: 8px;
            font-size: 13px;
            padding: 6px 14px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-nav-glass:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        .btn-action-edit {
            background: rgba(245, 158, 11, 0.2);
            border: 1px solid rgba(252, 211, 77, 0.5);
            color: #fde047 !important;
            width: 36px;
            height: 36px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            text-decoration: none !important;
            transition: all 0.2s ease;
        }

        .btn-action-edit:hover {
            background: #d97706;
            color: #ffffff !important;
            transform: scale(1.05);
        }

        .select-filter {
            background: rgba(255, 255, 255, 0.15) !important;
            border: 1px solid rgba(255, 255, 255, 0.3) !important;
            color: white !important;
            border-radius: 10px;
            padding: 8px 14px;
            outline: none;
        }

        .select-filter option {
            background: #0f172a;
            color: white;
        }
    </style>
</head>
<body>

    <!-- Navbar Glassmorphism -->
    <nav class="navbar navbar-expand-lg glass-nav mb-4">
        <div class="container py-1">
            <a class="navbar-brand text-white fw-bold d-flex align-items-center" href="#">
                <i class="fa-solid fa-envelope-open-text fs-4 me-2 text-primary"></i>
                <span>E-Penomoran Surat</span>
            </a>
            
            <div class="d-flex align-items-center gap-3">
                <span class="text-white small">
                    Halo, <strong><?= $_SESSION['nama']; ?></strong> 
                    <span class="badge badge-role <?= $_SESSION['role'] == 'admin' ? 'badge-admin' : 'badge-user'; ?> ms-1">
                        <?= $_SESSION['role']; ?>
                    </span>
                </span>
                <a href="ganti-password.php" class="btn-nav-glass"><i class="fa-solid fa-key me-1"></i> Ganti Password</a>
                <a href="logout.php" class="btn-nav-glass text-danger-light" onclick="return confirm('Yakin ingin keluar?')"><i class="fa-solid fa-right-from-bracket me-1"></i> Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Content Container -->
    <div class="container">
        <div class="glass-card">
            <!-- Header Card -->
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom border-white border-opacity-25">
                <div>
                    <h4 class="fw-bold text-white mb-1"><i class="fa-solid fa-list-check me-2 text-info"></i>Daftar Penomoran Surat</h4>
                    <p class="text-white-50 small mb-0">Kelola dan pantau seluruh riwayat pembuatan nomor surat otomatis.</p>
                </div>
                <div>
                    <a href="tambah.php" class="btn-red-glass"><i class="fa-solid fa-plus me-2"></i>Buat Nomor Surat Baru</a>
                    
                    <?php if ($_SESSION['role'] == 'admin') { ?>
                        <a href="import.php" class="btn btn-success" style="background: #22c55e; border: none; margin-left: 5px;">
                            <i class="fa-solid fa-file-excel me-1"></i> Import Excel
                        </a>
                    <?php } ?>
                </div>
            </div>

            <!-- Baris Filter Tahun -->
            <div class="d-flex align-items-center mb-3">
                <form method="GET" action="" class="d-flex align-items-center gap-2">
                    <label class="small text-white-50"><i class="fa-solid fa-filter me-1"></i>Filter Tahun:</label>
                    <select name="tahun" class="select-filter form-select-sm" onchange="this.form.submit()">
                        <option value="semua" <?= $tahun_pilih == 'semua' ? 'selected' : ''; ?>>-- Semua Tahun --</option>
                        <?php
                        $q_tahun = mysqli_query($koneksi, "SELECT DISTINCT YEAR(tanggal) AS thn FROM surat ORDER BY thn DESC");
                        
                        while($t = mysqli_fetch_array($q_tahun)) {
                            if(!empty($t['thn'])) {
                                $selected = ($tahun_pilih == $t['thn']) ? 'selected' : '';
                                echo "<option value='".$t['thn']."' $selected>Tahun ".$t['thn']."</option>";
                            }
                        }
                        ?>
                    </select>
                </form>
            </div>

            <!-- Table Container -->
            <div class="table-responsive rounded-3 border border-white border-opacity-25">
                <table class="table-glass-custom align-middle">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Tanggal</th>
                            <th>Dari</th>
                            <th>Kepada</th>
                            <th>Perihal</th>
                            <th>Sub Bidang</th>
                            <th>Nomor Surat</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $role    = $_SESSION['role'] ?? '';
                        $id_user = $_SESSION['id_user'] ?? '';

                        $where_clause = "WHERE surat.no_urut > 0 ";
                        if ($tahun_pilih != 'semua') {
                            $where_clause .= " AND YEAR(surat.tanggal) = '$tahun_pilih' ";
                        }

                        if ($role != 'admin') {
                            $where_clause .= " AND surat.id_user = '$id_user' ";
                        }

                        // URUTAN DARI TANGGAL TERLAMA KE TERBARU, KEMUDIAN NO URUT
                        $query_str = "SELECT surat.*, divisi.nama_divisi, divisi.kode_divisi, sub_unit.nama_sub_unit, sub_unit.kode_sub_unit 
                                      FROM surat 
                                      LEFT JOIN divisi ON surat.id_divisi = divisi.id_divisi 
                                      LEFT JOIN sub_unit ON surat.id_sub_unit = sub_unit.id_sub_unit 
                                      $where_clause 
                                      ORDER BY surat.tanggal ASC, surat.no_urut ASC, surat.no_sisipan ASC";
                        
                        $query = mysqli_query($koneksi, $query_str);

                        if ($query && mysqli_num_rows($query) > 0) {
                            while ($data = mysqli_fetch_array($query)) {
                                
                                $sisipan = !empty($data['no_sisipan']) ? trim($data['no_sisipan']) : '';
                                $no_4d   = str_pad($data['no_urut'], 4, "0", STR_PAD_LEFT) . $sisipan;

                                $time_tgl = strtotime($data['tanggal']);
                                $kode_div = !empty($data['kode_divisi']) ? $data['kode_divisi'] : '10';
                                $kode_sub = !empty($data['kode_sub_unit']) ? $data['kode_sub_unit'] : '414';
                                $bln      = date('m', $time_tgl);
                                $thn      = date('y', $time_tgl);
                                
                                $display_nomor = $no_4d . "." . $kode_div . "." . $kode_sub . "." . $bln . "." . $thn;
                        ?>
                        <tr>
                            <td class="text-center fw-bold">
                                <?= $data['no_urut'] . $sisipan; ?>
                            </td>
                            
                            <td><?= date('d/m/Y', $time_tgl); ?></td>
                            <td class="fw-medium"><?= $data['nama_divisi']; ?></td>
                            <td><?= $data['kepada']; ?></td>
                            <td><?= $data['prihal']; ?></td>
                            <td><span class="badge-sub"><?= $data['nama_sub_unit']; ?></span></td>
                            <td><span class="badge-number"><?= $display_nomor; ?></span></td>
                            
                            <td class="text-center">
                                <a href="edit.php?id=<?= $data['id']; ?>" class="btn-action-edit" title="Edit Data">
                                    <i class="fa-solid fa-pen-to-square"></i>  
                                </a>
                            </td>
                        </tr>
                        <?php 
                            }
                        } else { 
                        ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-white-50">
                                <i class="fa-solid fa-folder-open fs-3 d-block mb-2"></i>
                                Tidak ada data nomor surat di tahun <?= $tahun_pilih; ?>.
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>